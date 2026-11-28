<?php

namespace app\modules\fees\controllers;

use Yii;
use app\components\AccessHelper;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

/**
 * Base controller providing shared RBAC checks across the Fees module.
 *
 * @property-read \app\modules\fees\Module $module
 */
abstract class BaseFeeController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        if (!Yii::$app->user->isGuest) {
            $allowed = $this->canManageFees()
                || AccessHelper::checkRoute('/' . $action->getUniqueId());

            if (!$allowed) {
                throw new ForbiddenHttpException('You do not have permission to access Fee Management.');
            }
        }

        return parent::beforeAction($action);
    }

    protected function canManageFees(): bool
    {
        if (Yii::$app->user->isGuest) {
            return false;
        }

        return Yii::$app->user->can('SuperAdmin')
            || Yii::$app->user->can('admin')
            || Yii::$app->user->can('manageFees')
            || Yii::$app->user->can('manageFinancialRecords')
            || Yii::$app->user->can('manageRbac')
            || AccessHelper::checkRoute('/fees/*');
    }

    protected function canApproveConcession(): bool
    {
        if (Yii::$app->user->isGuest) {
            return false;
        }

        return Yii::$app->user->can('SuperAdmin')
            || Yii::$app->user->can('admin')
            || Yii::$app->user->can('approveFeeConcession')
            || Yii::$app->user->can('manageRbac');
    }

    protected function canApproveRefund(): bool
    {
        if (Yii::$app->user->isGuest) {
            return false;
        }

        return Yii::$app->user->can('SuperAdmin')
            || Yii::$app->user->can('admin')
            || Yii::$app->user->can('approveFeeRefund')
            || Yii::$app->user->can('manageRbac');
    }

    protected function cleanInt($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (is_scalar($value) && ctype_digit((string) $value) && (int) $value > 0) {
            return (int) $value;
        }
        return null;
    }
}
