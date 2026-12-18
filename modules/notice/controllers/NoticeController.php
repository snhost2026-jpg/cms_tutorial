<?php

namespace app\modules\notice\controllers;

use app\components\AccessHelper;
use app\modules\notice\models\Notice;
use app\modules\notice\models\NoticeSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Notice Board controller for viewing notices and posting notices (Admins + permitted Employees).
 */
class NoticeController extends Controller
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
                    'toggle-pin' => ['POST'],
                ],
            ],
        ];
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if (Yii::$app->user->isGuest) {
            return false;
        }

        $uid = (int) Yii::$app->user->id;

        if ($action->id === 'create') {
            if (!Notice::canAddNotice($uid)) {
                throw new ForbiddenHttpException('You do not have permission to post notices.');
            }
            return true;
        }

        if ($action->id === 'toggle-pin') {
            if (!Notice::isNoticeAdmin($uid)) {
                throw new ForbiddenHttpException('Only administrators can pin or unpin notices.');
            }
            return true;
        }

        if (in_array($action->id, ['update', 'delete'], true)) {
            if (!Notice::canAddNotice($uid)) {
                throw new ForbiddenHttpException('You do not have permission to modify notices.');
            }
            return true;
        }

        $canView = Notice::isNoticeAdmin($uid)
            || Notice::canAddNotice($uid)
            || Yii::$app->user->can('employee')
            || Yii::$app->user->can('Student')
            || AccessHelper::checkRoute('/notice/notice/index')
            || AccessHelper::checkRoute('/notice/notice/list')
            || AccessHelper::checkRoute('/notice/*');

        if (!$canView) {
            throw new ForbiddenHttpException('You are not allowed to access notices.');
        }

        return true;
    }

    public function actionIndex(): string
    {
        $uid = (int) Yii::$app->user->id;
        $isAdmin = Notice::isNoticeAdmin($uid);
        $canAdd = Notice::canAddNotice($uid);

        $searchModel = new NoticeSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $uid, 15);

        $baseVis = Notice::visibleQueryForUser($uid);
        $totalVisible = (int) (clone $baseVis)->count();
        $urgentCount = (int) (clone $baseVis)->andWhere(['priority' => Notice::PRIORITY_URGENT])->count();
        $pinnedCount = (int) (clone $baseVis)->andWhere(['is_pinned' => 1])->count();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'isAdmin' => $isAdmin,
            'canAdd' => $canAdd,
            'userId' => $uid,
            'stats' => [
                'totalVisible' => $totalVisible,
                'urgentCount' => $urgentCount,
                'pinnedCount' => $pinnedCount,
            ],
        ]);
    }

    public function actionView(int $id): string
    {
        $uid = (int) Yii::$app->user->id;
        $model = Notice::visibleQueryForUser($uid)
            ->with(['creator', 'creatorEmployee.info'])
            ->andWhere(['notices.id' => $id])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException('Notice not found.');
        }

        return $this->render('view', [
            'model' => $model,
            'isAdmin' => Notice::isNoticeAdmin($uid),
            'canEdit' => Notice::canEditNotice($model, $uid),
            'canDelete' => Notice::canDeleteNotice($model, $uid),
        ]);
    }

    public function actionCreate()
    {
        $uid = (int) Yii::$app->user->id;
        $isAdmin = Notice::isNoticeAdmin($uid);

        $model = new Notice();
        $model->audience = Notice::AUDIENCE_ALL;
        $model->priority = Notice::PRIORITY_NORMAL;
        $model->status = Notice::STATUS_PUBLISHED;
        $model->is_pinned = 0;

        if ($model->load(Yii::$app->request->post())) {
            if (!$isAdmin) {
                $model->is_pinned = 0;
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Notice posted successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'isAdmin' => $isAdmin,
        ]);
    }

    public function actionUpdate(int $id)
    {
        $uid = (int) Yii::$app->user->id;
        $model = $this->findModel($id);

        if (!Notice::canEditNotice($model, $uid)) {
            throw new ForbiddenHttpException('You can only edit notices that you created.');
        }

        $isAdmin = Notice::isNoticeAdmin($uid);
        $wasPinned = (int) $model->is_pinned;

        if ($model->load(Yii::$app->request->post())) {
            if (!$isAdmin) {
                $model->is_pinned = $wasPinned;
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Notice updated successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'isAdmin' => $isAdmin,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $uid = (int) Yii::$app->user->id;
        $model = $this->findModel($id);

        if (!Notice::canDeleteNotice($model, $uid)) {
            throw new ForbiddenHttpException('You can only delete notices that you created.');
        }

        $model->delete();
        Yii::$app->session->setFlash('success', 'Notice deleted.');
        return $this->redirect(['index']);
    }

    public function actionTogglePin(int $id): Response
    {
        $model = $this->findModel($id);
        $model->is_pinned = ((int) $model->is_pinned === 1) ? 0 : 1;
        $model->save(false, ['is_pinned', 'updated_by', 'updated_at']);

        Yii::$app->session->setFlash('success', (int) $model->is_pinned === 1 ? 'Notice pinned to top.' : 'Notice unpinned.');
        return $this->redirect(['index']);
    }

    public function actionList(?int $limit = 10): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $uid = (int) Yii::$app->user->id;
        $items = Notice::fetchLatestForUser($uid, min(50, max(1, (int) $limit)));

        $out = [];
        foreach ($items as $n) {
            $out[] = [
                'id' => (int) $n->id,
                'title' => $n->title,
                'body' => $n->body,
                'audience' => $n->audience,
                'audience_label' => $n->audienceLabel(),
                'priority' => $n->priority,
                'priority_label' => $n->priorityLabel(),
                'status' => $n->status,
                'is_pinned' => (int) $n->is_pinned === 1,
                'published_at' => $n->published_at,
                'expires_at' => $n->expires_at,
                'sender_name' => $n->getSenderName(),
                'sender_role' => $n->getSenderRoleLabel(),
            ];
        }

        return [
            'ok' => true,
            'count' => count($out),
            'notices' => $out,
        ];
    }

    private function findModel(int $id): Notice
    {
        $model = Notice::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Notice not found.');
        }
        return $model;
    }
}
