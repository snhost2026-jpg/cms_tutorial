<?php

namespace app\modules\users\controllers;

use Yii;
use app\models\User;
use app\modules\users\models\UserCreateForm;
use app\modules\users\models\UserUpdateForm;
use app\modules\users\models\AdminResetPasswordForm;
use app\modules\users\models\UserLoginHistory;
use app\modules\users\models\UserLoginHistorySearch;
use app\modules\users\models\UserSearch;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\Response;
use PHPMailer\PHPMailer\PHPMailer;

class UserController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['index', 'create', 'create-temp', 'purge-expired', 'update', 'check-username', 'reset-password', 'toggle-status', 'login-history'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'purge-expired' => ['post'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        if (Yii::$app->user->isGuest) {
            return parent::beforeAction($action);
        }

        $hasRouteAccess = \app\components\AccessHelper::checkRoute('/' . $action->getUniqueId())
            || \app\components\AccessHelper::checkRoute('/users/user/*')
            || \app\components\AccessHelper::checkRoute('/users/*')
            || \app\components\AccessHelper::checkRoute('/user/*');

        if (!Yii::$app->user->can('manageRbac') && !Yii::$app->user->can('manageEmployee') && !$hasRouteAccess) {
            throw new ForbiddenHttpException('You are not allowed to access user management.');
        }

        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        User::purgeExpiredTemporaryUsers();

        $searchModel = new UserSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, 25);
        $roles = Yii::$app->authManager->getRoles();

        $quickTempModel = new UserCreateForm();
        $quickTempModel->is_temporary = true;
        $quickTempModel->expiry_hours = User::DEFAULT_TEMP_HOURS;
        $quickTempModel->username = User::generateTemporaryUsername();
        $quickTempModel->password = User::generateTemporaryPassword();
        if (isset($roles['employee'])) {
            $quickTempModel->role = 'employee';
        } elseif (!empty($roles)) {
            $firstRole = reset($roles);
            $quickTempModel->role = $firstRole->name;
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'users' => $dataProvider->getModels(),
            'roles' => $roles,
            'quickTempModel' => $quickTempModel,
        ]);
    }

    public function actionCreate($temp = 0)
    {
        User::purgeExpiredTemporaryUsers();

        $model = new UserCreateForm();
        if ((int) $temp === 1) {
            $model->is_temporary = true;
            $model->expiry_hours = User::DEFAULT_TEMP_HOURS;
            $model->username = User::generateTemporaryUsername();
            $model->password = User::generateTemporaryPassword();
        }

        if ($model->load(Yii::$app->request->post())) {
            $plainPassword = (string) $model->password;

            if ($user = $model->createUser()) {
                $this->finalizeCreatedUser($user, $plainPassword, (string) $model->role);
                return $this->redirect(['index']);
            }
        }

        $roles = Yii::$app->authManager->getRoles();
        return $this->render('create', [
            'model' => $model,
            'roles' => $roles,
        ]);
    }

    public function actionCreateTemp()
    {
        User::purgeExpiredTemporaryUsers();

        if (!Yii::$app->request->isPost) {
            return $this->redirect(['create', 'temp' => 1]);
        }

        $model = new UserCreateForm();
        $model->load(Yii::$app->request->post());
        $model->is_temporary = true;
        if (empty($model->expiry_hours)) {
            $model->expiry_hours = User::DEFAULT_TEMP_HOURS;
        }
        if (trim((string) $model->username) === '') {
            $model->username = User::generateTemporaryUsername();
        }
        if (trim((string) $model->password) === '') {
            $model->password = User::generateTemporaryPassword();
        }

        $plainPassword = (string) $model->password;
        if ($user = $model->createUser()) {
            $this->finalizeCreatedUser($user, $plainPassword, (string) $model->role);
            return $this->redirect(['index']);
        }

        $roles = Yii::$app->authManager->getRoles();
        return $this->render('create', [
            'model' => $model,
            'roles' => $roles,
        ]);
    }

    public function actionPurgeExpired()
    {
        $removed = User::purgeExpiredTemporaryUsers();
        Yii::$app->session->setFlash(
            'success',
            $removed > 0
                ? "Removed {$removed} expired temporary user account(s)."
                : 'No expired temporary users found.'
        );
        return $this->redirect(['index']);
    }

    protected function finalizeCreatedUser(User $user, string $plainPassword, string $roleName): void
    {
        if ($user->isTemporary()) {
            Yii::$app->session->set('temp_user_created_banner', [
                'username' => $user->username,
                'password' => $plainPassword,
                'role' => $roleName,
                'expires_at' => $user->expires_at ? Yii::$app->formatter->asDatetime((int) $user->expires_at) : 'In 24 hours',
                'remaining' => $user->getFormattedRemainingTime() ?: '24h left',
            ]);
        }

        $email = trim((string) $user->email);
        $shouldEmail = $email !== ''
            && !str_ends_with(strtolower($email), '@temp.local')
            && !empty(Yii::$app->params['smtpUser'])
            && !empty(Yii::$app->params['smtpPass']);

        if (!$shouldEmail) {
            Yii::$app->session->setFlash(
                'success',
                $user->isTemporary()
                    ? 'Temporary user created. It will automatically disappear after ' . ($user->getFormattedRemainingTime() ?: '24 hours') . '.'
                    : 'User created successfully.'
            );
            return;
        }

        $siteLink = Yii::$app->request->hostInfo;
        $smtpHost = (string) (Yii::$app->params['smtpHost'] ?? 'smtp.gmail.com');
        $smtpUser = (string) (Yii::$app->params['smtpUser'] ?? '');
        $smtpPass = (string) (Yii::$app->params['smtpPass'] ?? '');
        $smtpPort = (int) (Yii::$app->params['smtpPort'] ?? 587);
        $smtpEncryption = strtolower((string) (Yii::$app->params['smtpEncryption'] ?? ($smtpPort === 465 ? 'ssl' : 'tls')));
        $senderEmail = (string) (Yii::$app->params['senderEmail'] ?? '');
        $fromAddress = filter_var($senderEmail, FILTER_VALIDATE_EMAIL) ? $senderEmail : $smtpUser;
        $fromName = (string) ((Yii::$app->params['senderName'] ?? '') ?: (Yii::$app->name ?? 'SARGNEXUS CMS'));

        $expiryNotice = $user->isTemporary() && $user->expires_at
            ? '<div style="background:#eef2ff;border:1px solid #c7d2fe;padding:12px;border-radius:6px;font-size:13px;margin-bottom:14px;"><strong>Temporary Access:</strong> This account automatically expires on <strong>' . htmlspecialchars(date('M d, Y h:i A', (int) $user->expires_at)) . '</strong>.</div>'
            : '';

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host = $smtpHost;
            $mail->SMTPAuth = true;
            $mail->Username = $smtpUser;
            $mail->Password = $smtpPass;
            if ($smtpEncryption === 'ssl' || $smtpEncryption === 'smtps') {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } elseif ($smtpEncryption === 'none' || $smtpEncryption === '') {
                $mail->SMTPSecure = '';
                $mail->SMTPAutoTLS = false;
            } else {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }
            $mail->Port = $smtpPort;

            $mail->setFrom($fromAddress, $fromName);
            $mail->addAddress($email, $user->username);
            $mail->isHTML(true);
            $mail->Subject = 'Your CMS Login Details';
            $mail->Body = '
<div style="font-family:Segoe UI,Arial,sans-serif; background:#f4f6f9; padding:30px;">
    <div style="max-width:600px; margin:auto; background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 20px rgba(0,0,0,0.08);">
        <div style="background:#0d6efd; color:#ffffff; padding:20px 25px;">
            <h2 style="margin:0; font-size:20px;">SARGNEXUS CRM</h2>
            <div style="font-size:13px; opacity:0.9;">Enterprise Workspace Access</div>
        </div>
        <div style="padding:25px; color:#333333;">
            <p style="margin-bottom:15px;">Dear <strong>' . htmlspecialchars($user->username) . '</strong>,</p>
            <p style="margin-bottom:20px;">Your account has been successfully created in the SARGNEXUS CRM system. Please find your login credentials below.</p>
            ' . $expiryNotice . '
            <div style="background:#f8f9fa; border:1px solid #e3e6ea; border-radius:8px; padding:18px; margin-bottom:20px;">
                <div style="margin-bottom:10px;"><strong>Website:</strong><br><a href="' . htmlspecialchars($siteLink) . '" style="color:#0d6efd; text-decoration:none;">' . htmlspecialchars($siteLink) . '</a></div>
                <div style="margin-bottom:10px;"><strong>Username:</strong><br>' . htmlspecialchars($user->username) . '</div>
                <div><strong>Password:</strong><br>' . htmlspecialchars($plainPassword) . '</div>
            </div>
            <div style="background:#fff3cd; border:1px solid #ffeeba; padding:12px; border-radius:6px; font-size:13px;">For security reasons, please change your password after your first login.</div>
            <p style="margin-top:25px;">Regards,<br><strong>SARGNEXUS Team</strong></p>
        </div>
    </div>
</div>';
            $mail->send();
            Yii::$app->session->setFlash('success', 'User created successfully and email sent.');
        } catch (\Throwable $e) {
            Yii::error('Failed to send welcome email to user #' . $user->id . ': ' . $e->getMessage(), __METHOD__);
            Yii::$app->session->setFlash('warning', 'User created successfully, but mail send failed.');
        }
    }

    public function actionUpdate($id)
    {
        $user = $this->findUser($id);
        $model = new UserUpdateForm($user);

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                if (Yii::$app->request->isAjax) {
                    return $this->asJson([
                        'success' => true,
                        'message' => 'Username updated successfully.',
                        'user' => [
                            'id' => $user->id,
                            'username' => $user->username,
                            'email' => $user->email,
                        ],
                    ]);
                }
                Yii::$app->session->setFlash('success', 'Username updated successfully.');
                return $this->redirect(['index']);
            }

            if (Yii::$app->request->isAjax) {
                return $this->asJson([
                    'success' => false,
                    'errors' => $model->getErrors(),
                    'message' => $model->getFirstError('username') ?: 'Failed to update username.',
                ]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'user' => $user,
        ]);
    }

    public function actionCheckUsername($username, $id = null)
    {
        User::purgeExpiredTemporaryUsers();

        Yii::$app->response->format = Response::FORMAT_JSON;
        $username = trim((string) $username);

        if ($username === '') {
            return [
                'available' => false,
                'message' => 'Username cannot be blank.',
            ];
        }

        $query = User::find()->where(['username' => $username]);
        if ($id) {
            $query->andWhere(['!=', 'id', (int) $id]);
        }

        if ($query->exists()) {
            return [
                'available' => false,
                'message' => 'Username is already taken.',
            ];
        }

        return [
            'available' => true,
            'message' => 'Username is available.',
        ];
    }

    public function actionResetPassword($id)
    {
        $user = $this->findUser($id);
        $model = new AdminResetPasswordForm();

        if ($model->load(Yii::$app->request->post()) && $model->resetForUser($user)) {
            Yii::$app->session->setFlash('success', 'Password reset successfully.');
            return $this->redirect(['index']);
        }

        return $this->render('reset-password', [
            'model' => $model,
            'user' => $user,
        ]);
    }

    public function actionToggleStatus($id)
    {
        $user = $this->findUser($id);
        $user->status = ((int) $user->status === 10) ? 0 : 10;
        $user->updated_at = time();
        $user->save(false, ['status', 'updated_at']);

        Yii::$app->session->setFlash('success', 'User status updated successfully.');
        return $this->redirect(['index']);
    }

    protected function findUser($id)
    {
        $user = User::findOne($id);
        if (!$user || $user->isExpired()) {
            throw new NotFoundHttpException('User not found.');
        }
        return $user;
    }

    public function actionLoginHistory()
    {
        $hasRouteAccess = \app\components\AccessHelper::checkRoute('/users/user/login-history')
            || \app\components\AccessHelper::checkRoute('/user/login-history')
            || \app\components\AccessHelper::checkRoute('/users/*');

        if (!Yii::$app->user->can('manageRbac') && !Yii::$app->user->can('manageEmployee') && !$hasRouteAccess) {
            throw new ForbiddenHttpException('You are not allowed to access login history.');
        }

        $searchModel = new UserLoginHistorySearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, 30);

        return $this->render('login-history', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'history' => $dataProvider->getModels(),
        ]);
    }

    public static function getUserRole($userId)
    {
        $roles = Yii::$app->authManager->getRolesByUser($userId);
        return !empty($roles) ? implode(', ', array_keys($roles)) : 'Not Assigned';
    }
}
