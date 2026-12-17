<?php

declare(strict_types=1);

namespace app\modules\evaluation\controllers;

use app\modules\evaluation\services\EvaluationPermissionService;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

/**
 * Screen A: Teacher "My Papers" home screen for offline mark entry.
 */
class PaperController extends Controller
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
        ];
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        $uid = Yii::$app->user->isGuest ? 0 : (int) Yii::$app->user->id;
        if (!EvaluationPermissionService::isTeachingStaffOrAdmin($uid)) {
            throw new ForbiddenHttpException('Only teaching staff or administrators can access evaluation papers.');
        }
        return true;
    }

    public function actionIndex(): string
    {
        $uid = (int) Yii::$app->user->id;
        $papers = EvaluationPermissionService::findVisiblePapersForTeacher($uid);

        return $this->render('index', [
            'papers' => $papers,
            'isAdmin' => EvaluationPermissionService::isAdmin($uid),
        ]);
    }
}
