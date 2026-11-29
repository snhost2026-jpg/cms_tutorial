<?php

namespace app\modules\admission\controllers;

use app\modules\admission\models\AdmissionEnquiry;
use app\modules\admission\models\AdmissionEnquirySearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Manages public Admission Enquiries and staff enquiry follow-ups.
 */
class EnquiryController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['public', 'success'],
                        'allow' => true,
                        'roles' => ['?', '@'],
                    ],
                    [
                        'actions' => ['index', 'view', 'create', 'delete'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    /**
     * Public Admission Enquiry form (accessible without login).
     */
    public function actionPublic()
    {
        $model = new AdmissionEnquiry();
        $model->status = AdmissionEnquiry::STATUS_NEW;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['success', 'no' => $model->enquiry_no]);
        }

        return $this->render('public', [
            'model' => $model,
            'lists' => $this->module->resolveAcademicLists(),
        ]);
    }

    /**
     * Public confirmation page after submitting an enquiry.
     */
    public function actionSuccess($no = null)
    {
        return $this->render('success', [
            'enquiryNo' => $no,
        ]);
    }

    /**
     * Staff list of enquiries with search & filters.
     */
    public function actionIndex()
    {
        $searchModel = new AdmissionEnquirySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $this->module->pageSize);

        $counts = [
            'total' => (int) AdmissionEnquiry::find()->count(),
            'new' => (int) AdmissionEnquiry::find()->where(['status' => AdmissionEnquiry::STATUS_NEW])->count(),
            'contacted' => (int) AdmissionEnquiry::find()->where(['status' => AdmissionEnquiry::STATUS_CONTACTED])->count(),
            'converted' => (int) AdmissionEnquiry::find()->where(['status' => AdmissionEnquiry::STATUS_CONVERTED])->count(),
        ];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'lists' => $this->module->resolveAcademicLists(),
            'counts' => $counts,
        ]);
    }

    /**
     * Staff quick-add walk-in/phone enquiry.
     */
    public function actionCreate()
    {
        $model = new AdmissionEnquiry();
        $model->status = AdmissionEnquiry::STATUS_NEW;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Enquiry ' . $model->enquiry_no . ' created.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'lists' => $this->module->resolveAcademicLists(),
        ]);
    }

    /**
     * Staff detail view + follow-up status/notes update.
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Enquiry follow-up updated.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Enquiry deleted.');
        return $this->redirect(['index']);
    }

    protected function findModel($id): AdmissionEnquiry
    {
        $model = AdmissionEnquiry::find()->with(['course', 'applications'])->where(['id' => (int) $id])->one();
        if (!$model) {
            throw new NotFoundHttpException('The requested enquiry does not exist.');
        }
        return $model;
    }
}
