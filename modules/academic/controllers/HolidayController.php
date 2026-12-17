<?php

namespace app\modules\academic\controllers;

use app\components\AccessHelper;
use app\modules\academic\models\Holiday;
use app\modules\academic\models\HolidaySearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Stores, manages, and serves academic holidays (`holidays`).
 */
class HolidayController extends Controller
{
    public function behaviors(): array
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
                ],
            ],
        ];
    }

    public function canManage(): bool
    {
        if (Yii::$app->user->isGuest) {
            return false;
        }
        return Yii::$app->user->can('SuperAdmin')
            || Yii::$app->user->can('admin')
            || Yii::$app->user->can('manageAcademic')
            || Yii::$app->user->can('manageRbac')
            || AccessHelper::checkRoute('/academic/holiday/*')
            || AccessHelper::checkRoute('/academic/*');
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (Yii::$app->user->isGuest) {
            return false;
        }

        $isManager = $this->canManage();
        if (in_array($action->id, ['create', 'update', 'delete'], true)) {
            if (!$isManager) {
                throw new ForbiddenHttpException('You are not allowed to manage academic holidays.');
            }
            return true;
        }

        $canView = $isManager
            || Yii::$app->user->can('employee')
            || Yii::$app->user->can('Student')
            || AccessHelper::checkRoute('/academic/holiday/index')
            || AccessHelper::checkRoute('/academic/holiday/list');

        if (!$canView) {
            throw new ForbiddenHttpException('You are not allowed to view academic holidays.');
        }

        return true;
    }

    public function actionIndex(): string
    {
        $canManage = $this->canManage();
        $searchModel = new HolidaySearch();
        $params = Yii::$app->request->queryParams;
        $dataProvider = $searchModel->search($params, 25, !$canManage);

        $curYear = (int) date('Y');
        $today = date('Y-m-d');
        $yearRecords = Holiday::fetchRange("{$curYear}-01-01", "{$curYear}-12-31", true, false);
        $upcoming = Holiday::fetchUpcoming(5, $today);

        $rawYears = Holiday::find()
            ->select(['y' => 'YEAR(holiday_date)'])
            ->distinct()
            ->orderBy(['y' => SORT_DESC])
            ->column();
        $years = [$curYear => (string) $curYear, ($curYear + 1) => (string) ($curYear + 1)];
        foreach ($rawYears as $y) {
            $yi = (int) $y;
            if ($yi > 0) {
                $years[$yi] = (string) $yi;
            }
        }
        krsort($years);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'canManage' => $canManage,
            'stats' => [
                'totalYear' => count($yearRecords),
                'upcomingCount' => count(Holiday::fetchRange($today, "{$curYear}-12-31", true, false)),
                'nextHoliday' => $upcoming[0] ?? null,
                'availableYears' => $years,
            ],
        ]);
    }

    public function actionCreate()
    {
        $model = new Holiday();
        $model->holiday_type = Holiday::TYPE_PUBLIC;
        $model->is_active = 1;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Holiday added successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Holiday updated successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $this->findModel($id)->delete();
        Yii::$app->session->setFlash('success', 'Holiday removed.');
        return $this->redirect(['index']);
    }

    /**
     * JSON endpoint for fetching holidays cleanly by year, date range, or upcoming count.
     */
    public function actionList(?int $year = null, ?string $from = null, ?string $to = null, ?int $upcoming = null): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        if ($upcoming !== null && $upcoming > 0) {
            $models = Holiday::fetchUpcoming(min(50, $upcoming));
            $rows = array_map(static fn(Holiday $h) => [
                'id' => (int) $h->id,
                'date' => $h->holiday_date,
                'end_date' => $h->end_date,
                'name' => $h->title,
                'title' => $h->title,
                'holiday_type' => $h->holiday_type,
                'type_label' => $h->typeLabel(),
                'description' => $h->description,
            ], $models);
        } elseif ($from !== null && $to !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $rows = Holiday::fetchRange($from, $to, true, true);
        } else {
            $rows = Holiday::fetchForYear($year ?? (int) date('Y'), true, true);
        }

        return [
            'ok' => true,
            'count' => count($rows),
            'holidays' => $rows,
        ];
    }

    private function findModel(int $id): Holiday
    {
        $model = Holiday::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Holiday record not found.');
        }
        return $model;
    }
}
