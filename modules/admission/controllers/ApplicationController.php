<?php

namespace app\modules\admission\controllers;

use app\modules\admission\models\AdmissionApplication;
use app\modules\admission\models\AdmissionApplicationSearch;
use app\modules\admission\models\AdmissionEnquiry;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Manages formal Admission Applications and one-click enrollment into Student module.
 */
class ApplicationController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                    'set-status' => ['POST'],
                    'enroll' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new AdmissionApplicationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $this->module->pageSize);

        $counts = [
            'total' => (int) AdmissionApplication::find()->count(),
            'pending' => (int) AdmissionApplication::find()->where(['status' => AdmissionApplication::STATUS_PENDING])->count(),
            'approved' => (int) AdmissionApplication::find()->where(['status' => AdmissionApplication::STATUS_APPROVED])->count(),
            'enrolled' => (int) AdmissionApplication::find()->where(['status' => AdmissionApplication::STATUS_ENROLLED])->count(),
        ];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'lists' => $this->module->resolveAcademicLists(),
            'counts' => $counts,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate($enquiry_id = null)
    {
        $model = new AdmissionApplication();
        $model->status = AdmissionApplication::STATUS_PENDING;
        $model->admission_date = date('Y-m-d');

        if ($enquiry_id !== null && Yii::$app->request->isGet) {
            $enquiry = AdmissionEnquiry::findOne((int) $enquiry_id);
            if ($enquiry) {
                $model->populateFromEnquiry($enquiry);
            }
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            if ($model->enquiry_id) {
                AdmissionEnquiry::updateAll(
                    ['status' => AdmissionEnquiry::STATUS_CONVERTED],
                    ['id' => $model->enquiry_id]
                );
            }
            Yii::$app->session->setFlash('success', 'Admission application ' . $model->application_no . ' created.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'lists' => $this->module->resolveAcademicLists(),
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Application updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'lists' => $this->module->resolveAcademicLists(),
        ]);
    }

    public function actionSetStatus($id, $status)
    {
        $model = $this->findModel($id);
        if (!in_array($status, [AdmissionApplication::STATUS_PENDING, AdmissionApplication::STATUS_APPROVED, AdmissionApplication::STATUS_REJECTED], true)) {
            Yii::$app->session->setFlash('error', 'Invalid status.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
        if ($model->stu_master_id || $model->status === AdmissionApplication::STATUS_ENROLLED) {
            Yii::$app->session->setFlash('error', 'Enrolled applications cannot change status.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        $model->status = $status;
        $model->save(false);
        Yii::$app->session->setFlash('success', 'Application status updated to ' . AdmissionApplication::statusOptions()[$status] . '.');
        return $this->redirect(['view', 'id' => $model->id]);
    }

    /**
     * One-click approval & enrollment into the Student module (StuInfo + StuMaster + optional User).
     */
    public function actionEnroll($id)
    {
        $model = $this->findModel($id);
        try {
            $result = $model->enrollAsStudent();
            $msg = 'Student enrolled successfully! Registration No: ' . $result['info']->stu_unique_id . '.';
            if ($result['tempPassword'] !== null) {
                $msg .= ' Login ID & initial password: ' . $result['tempPassword'];
            }
            Yii::$app->session->setFlash('success', $msg);
        } catch (\Throwable $e) {
            Yii::error($e->getMessage(), __METHOD__);
            Yii::$app->session->setFlash('error', 'Enrollment failed: ' . $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $model->id]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        Yii::$app->session->setFlash('success', 'Admission application deleted.');
        return $this->redirect(['index']);
    }

    protected function findModel($id): AdmissionApplication
    {
        $model = AdmissionApplication::find()
            ->with(['course', 'batch', 'section', 'enquiry', 'student.info'])
            ->where(['id' => (int) $id])
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('The requested admission application does not exist.');
        }
        return $model;
    }
}
