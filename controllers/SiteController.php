<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Response;
use app\models\LoginForm;
use app\models\ChangePasswordForm;
use app\components\AccessHelper;
use app\components\DashboardDataService;
use app\modules\employee\models\Employee;
use app\modules\fees\models\FeePayment;
use app\modules\fees\services\FeeLedgerService;
use app\modules\student\models\StuMaster;
use app\modules\users\models\UserLoginHistory;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'change-password'],
                'rules' => [
                    [
                        'actions' => ['logout', 'change-password'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post', 'get'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays role-aware homepage (Student Dashboard for students,
     * Employee Dashboard for staff/faculty, Executive Portal for admins/managers).
     */
    public function actionIndex()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        if (!$this->isAdminStaff()) {
            $userId = (int) Yii::$app->user->id;
            if (DashboardDataService::resolveStudentForUser($userId) !== null || Yii::$app->user->can('Student')) {
                return $this->actionStudentDashboard();
            }
            if (DashboardDataService::resolveEmployeeForUser($userId) !== null || Yii::$app->user->can('employee')) {
                return $this->actionEmployeeDashboard();
            }
        }

        return $this->render('index', [
            'dashboard' => DashboardDataService::buildAdminDashboard(),
        ]);
    }

    /**
     * Dedicated Student Dashboard.
     */
    public function actionStudentDashboard()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $isStaffViewer = $this->isAdminStaff()
            || Yii::$app->user->can('manageStudent')
            || Yii::$app->user->can('manageAcademic')
            || AccessHelper::checkRoute('/student/*');

        $student = DashboardDataService::resolveStudentForUser((int) Yii::$app->user->id);

        if ($student === null && $isStaffViewer) {
            try {
                $student = StuMaster::find()
                    ->with('info')
                    ->where(['is_status' => StuMaster::STATUS_ACTIVE])
                    ->orderBy(['stu_master_id' => SORT_ASC])
                    ->one();
            } catch (\Throwable $e) {
                $student = null;
            }
        } elseif ($student === null && !Yii::$app->user->can('Student')) {
            throw new ForbiddenHttpException('No student profile is linked to your account.');
        }

        $dashboard = $student ? DashboardDataService::buildStudentDashboard($student) : null;

        return $this->render('student-dashboard', [
            'dashboard' => $dashboard,
            'student' => $student,
            'isStaffViewer' => $isStaffViewer,
        ]);
    }

    /**
     * Tabbed Student Profile page opened from "More Info" on the Student Dashboard.
     */
    public function actionStudentProfile($id = null)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $canManage = $this->isAdminStaff()
            || Yii::$app->user->can('manageStudent')
            || AccessHelper::checkRoute('/student/*');

        $student = null;
        if ($canManage && $id !== null && ctype_digit((string) $id)) {
            $student = StuMaster::find()->with('info')->where(['stu_master_id' => (int) $id])->one();
        }
        if ($student === null) {
            $student = DashboardDataService::resolveStudentForUser((int) Yii::$app->user->id);
        }
        if ($student === null && $canManage) {
            $student = StuMaster::find()->with('info')->where(['is_status' => StuMaster::STATUS_ACTIVE])->orderBy(['stu_master_id' => SORT_ASC])->one();
        }
        if ($student === null) {
            throw new NotFoundHttpException('Student profile not found.');
        }

        $dashboard = DashboardDataService::buildStudentDashboard($student);

        return $this->render('student-profile', [
            'master' => $student,
            'dashboard' => $dashboard,
            'canManage' => $canManage,
        ]);
    }

    /**
     * Dedicated Employee / Faculty Dashboard.
     */
    public function actionEmployeeDashboard()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $isStaffViewer = $this->isAdminStaff()
            || Yii::$app->user->can('hr')
            || Yii::$app->user->can('manageEmployee')
            || Yii::$app->user->can('manageAcademic')
            || AccessHelper::checkRoute('/employee/*');

        $employee = DashboardDataService::resolveEmployeeForUser((int) Yii::$app->user->id);

        if ($employee === null && $isStaffViewer) {
            try {
                $employee = Employee::find()
                    ->with('info')
                    ->where(['is_status' => Employee::STATUS_ACTIVE])
                    ->orderBy(['emp_master_id' => SORT_ASC])
                    ->one();
            } catch (\Throwable $e) {
                $employee = null;
            }
        } elseif ($employee === null && !Yii::$app->user->can('employee')) {
            throw new ForbiddenHttpException('No employee profile is linked to your account.');
        }

        $dashboard = $employee ? DashboardDataService::buildEmployeeDashboard($employee) : null;

        return $this->render('employee-dashboard', [
            'dashboard' => $dashboard,
            'employee' => $employee,
            'isStaffViewer' => $isStaffViewer,
        ]);
    }

    /**
     * Tabbed Employee Profile page opened from "More Info" on the Employee Dashboard.
     */
    public function actionEmployeeProfile($id = null)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $canManage = $this->isAdminStaff()
            || Yii::$app->user->can('hr')
            || Yii::$app->user->can('manageEmployee')
            || AccessHelper::checkRoute('/employee/*');

        $employee = null;
        if ($canManage && $id !== null && ctype_digit((string) $id)) {
            $employee = Employee::find()->with('info')->where(['emp_master_id' => (int) $id])->one();
        }
        if ($employee === null) {
            $employee = DashboardDataService::resolveEmployeeForUser((int) Yii::$app->user->id);
        }
        if ($employee === null && $canManage) {
            $employee = Employee::find()->with('info')->where(['is_status' => Employee::STATUS_ACTIVE])->orderBy(['emp_master_id' => SORT_ASC])->one();
        }
        if ($employee === null) {
            throw new NotFoundHttpException('Employee profile not found.');
        }

        $dashboard = DashboardDataService::buildEmployeeDashboard($employee);

        return $this->render('employee-profile', [
            'model' => $employee,
            'assignedClasses' => $dashboard['assignedClasses'] ?? [],
            'canManage' => $canManage,
        ]);
    }

    /**
     * Student-safe printable fee receipt verified by student ownership (or admin staff).
     */
    public function actionMyReceipt($id)
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $payment = FeePayment::find()
            ->with([
                'account.student.info',
                'account.course',
                'account.batch',
                'account.structure',
                'allocations.demand.feeHead',
                'refunds',
            ])
            ->where(['id' => (int) $id])
            ->one();

        if ($payment === null || $payment->account === null) {
            throw new NotFoundHttpException('Receipt not found.');
        }

        if (!$this->isAdminStaff() && !Yii::$app->user->can('manageFees')) {
            $ownStudent = DashboardDataService::resolveStudentForUser((int) Yii::$app->user->id);
            if ($ownStudent === null || (int) $payment->account->student_id !== (int) $ownStudent->stu_master_id) {
                throw new ForbiddenHttpException('You may only view your own fee receipts.');
            }
        }

        $ledger = FeeLedgerService::computeAccountLedger($payment->account);

        return $this->render('my-receipt', [
            'payment' => $payment,
            'paymentInfo' => $ledger['payments'][(int) $payment->id] ?? null,
            'ledgerTotals' => $ledger['totals'],
        ]);
    }

    private function isAdminStaff(): bool
    {
        if (Yii::$app->user->isGuest) {
            return false;
        }

        return Yii::$app->user->can('SuperAdmin')
            || Yii::$app->user->can('admin')
            || Yii::$app->user->can('manager')
            || Yii::$app->user->can('manageRbac');
    }

    /**
     * Change password for logged in user.
     */
    public function actionChangePassword()
    {
        if (Yii::$app->user->isGuest) {
            return $this->redirect(['site/login']);
        }

        $model = new ChangePasswordForm();

        if ($model->load(Yii::$app->request->post()) && $model->changePassword()) {
            Yii::$app->session->setFlash('success', 'Password changed successfully.');
            return $this->refresh();
        }

        return $this->render('change-password', [
            'model' => $model,
        ]);
    }

    /**
     * Login action with 2-step credentials and OTP verification.
     */
    public function actionLogin()
    {
        $this->layout = 'login';

        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['/site/index']);
        }

        $model = new LoginForm();
        $showOtpField = false;

        // Step 1: Username + password submit
        if (Yii::$app->request->isPost && Yii::$app->request->post('login_step') === 'credentials') {
            \app\models\User::purgeExpiredTemporaryUsers();
            $model->scenario = 'login';

            if ($model->load(Yii::$app->request->post()) && $model->validate()) {
                $user = $model->getUser();

                $requireOtp = Yii::$app->params['enableLoginOtp'] ?? false;

                // If OTP is required and user has email configured
                if ($requireOtp && $user && !empty($user->email)) {
                    $otp = (string) random_int(100000, 999999);
                    $user->setOtp($otp);

                    if ($user->save(false, ['otp_code', 'otp_expiry', 'otp_verified'])) {
                        Yii::$app->session->set('otp_user_id', $user->id);
                        Yii::$app->session->set('otp_username', $model->username);
                        Yii::$app->session->set('otp_rememberMe', $model->rememberMe);

                        // Attempt to send OTP via PHPMailer
                        try {
                            $smtpHost = (string) (Yii::$app->params['smtpHost'] ?? 'smtp.gmail.com');
                            $smtpUser = (string) (Yii::$app->params['smtpUser'] ?? '');
                            $smtpPass = (string) (Yii::$app->params['smtpPass'] ?? '');
                            $smtpPort = (int) (Yii::$app->params['smtpPort'] ?? 587);
                            $smtpEncryption = strtolower((string) (Yii::$app->params['smtpEncryption'] ?? ($smtpPort === 465 ? 'ssl' : 'tls')));
                            $senderEmail = (string) (Yii::$app->params['senderEmail'] ?? '');
                            $fromAddress = filter_var($senderEmail, FILTER_VALIDATE_EMAIL) ? $senderEmail : $smtpUser;
                            $fromName = (string) ((Yii::$app->params['senderName'] ?? '') ?: ((Yii::$app->name ?? 'CMS') . ' Auth'));

                            if (!empty($smtpUser) && !empty($smtpPass)) {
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
                                $mail->addAddress($user->email);
                                $mail->isHTML(true);
                                $mail->Subject = 'Your Login OTP - ' . (Yii::$app->name ?? 'CMS');
                                $mail->Body = "<div style='font-family:Arial,sans-serif;padding:20px;'><p>Hello <b>" . htmlspecialchars($user->username) . "</b>,</p><p>Your verification code is: <h2>{$otp}</h2></p><p>Valid for 5 minutes.</p></div>";
                                $mail->send();
                            } elseif (YII_ENV_DEV) {
                                // Only show fallback OTP in local development mode
                                Yii::$app->session->setFlash('info', 'Development mode: Your OTP is <strong>' . $otp . '</strong>');
                            } else {
                                Yii::error('ENABLE_LOGIN_OTP is active in production, but SMTP_USER / SMTP_PASS are missing.', __METHOD__);
                                Yii::$app->session->remove('otp_user_id');
                                Yii::$app->session->remove('otp_username');
                                Yii::$app->session->remove('otp_rememberMe');
                                Yii::$app->session->setFlash('error', 'OTP email service is not configured. Please contact the administrator.');

                                return $this->render('login', [
                                    'model' => $model,
                                    'showOtpField' => false,
                                ]);
                            }

                            $otpModel = new LoginForm();
                            $otpModel->username = $model->username;
                            $otpModel->rememberMe = $model->rememberMe;
                            $otpModel->otp_stage = 1;

                            return $this->render('login', [
                                'model' => $otpModel,
                                'showOtpField' => true,
                            ]);
                        } catch (\Throwable $e) {
                            Yii::error('Login OTP SMTP failure: ' . $e->getMessage(), __METHOD__);
                            $errMsg = YII_ENV_DEV
                                ? ('OTP email could not be sent: ' . $e->getMessage())
                                : 'Unable to send verification code email right now. Please try again or contact support.';
                            Yii::$app->session->setFlash('error', $errMsg);
                        }
                    } else {
                        Yii::$app->session->setFlash('error', 'Unable to generate OTP.');
                    }
                } else {
                    // Direct login (when OTP disabled or no email)
                    return $this->completeLogin($user, $model->rememberMe);
                }
            }

            return $this->render('login', [
                'model' => $model,
                'showOtpField' => false,
            ]);
        }

        // Step 2: OTP verify
        if (Yii::$app->request->isPost && Yii::$app->request->post('login_step') === 'otp') {
            $model->scenario = 'otp';
            $model->load(Yii::$app->request->post());

            $userId = Yii::$app->session->get('otp_user_id');
            $username = Yii::$app->session->get('otp_username');
            $rememberMe = Yii::$app->session->get('otp_rememberMe', false);

            if ($userId) {
                $user = \app\models\User::findOne($userId);

                if ($user) {
                    $model->username = $username;
                    $model->rememberMe = $rememberMe;

                    if ($user->validateOtp($model->otp)) {
                        $user->clearOtp();
                        $user->save(false, ['otp_code', 'otp_expiry', 'otp_verified']);

                        // clear temp session
                        Yii::$app->session->remove('otp_user_id');
                        Yii::$app->session->remove('otp_username');
                        Yii::$app->session->remove('otp_rememberMe');

                        return $this->completeLogin($user, $rememberMe);
                    } else {
                        $model->addError('otp', 'Invalid or expired OTP.');
                    }
                }
            }

            return $this->render('login', [
                'model' => $model,
                'showOtpField' => true,
            ]);
        }

        return $this->render('login', [
            'model' => $model,
            'showOtpField' => false,
        ]);
    }

    /**
     * Completes user login and records login history.
     */
    protected function completeLogin($user, $rememberMe = false)
    {
        Yii::$app->user->login($user, $rememberMe ? 3600 * 24 * 30 : 0);

        // Record login history
        try {
            $history = new UserLoginHistory();
            $history->user_id = $user->id;
            $history->login_at = date('Y-m-d H:i:s');
            $history->ip_address = Yii::$app->request->userIP;
            $history->location = 'Unknown';
            $history->user_agent = Yii::$app->request->userAgent;
            $history->is_active = 1;
            $history->session_id = Yii::$app->session->id;
            $history->created_at = date('Y-m-d H:i:s');
            $history->updated_at = date('Y-m-d H:i:s');
            $history->save(false);

            Yii::$app->session->set('login_history_id', $history->id);
            Yii::$app->session->set('last_activity_time', time());
        } catch (\Throwable $e) {
            // Table might not be migrated yet
        }

        if (Yii::$app->user->can('manageRbac') || Yii::$app->user->can('admin') || Yii::$app->user->can('SuperAdmin')) {
            return $this->redirect(['/rights/assignment']);
        }

        return $this->redirect(['/site/index']);
    }

    /**
     * Logout action.
     */
    public function actionLogout()
    {
        $historyId = Yii::$app->session->get('login_history_id');

        if (!empty($historyId)) {
            try {
                $history = UserLoginHistory::findOne($historyId);
                if ($history && (int)$history->is_active === 1) {
                    $history->logout_at = date('Y-m-d H:i:s');
                    $history->is_active = 0;
                    $history->logout_reason = 'manual_logout';
                    $history->updated_at = date('Y-m-d H:i:s');
                    $history->save(false, ['logout_at', 'is_active', 'logout_reason', 'updated_at']);
                }
            } catch (\Throwable $e) {
                // Ignore if table issue
            }
        }

        Yii::$app->user->logout();
        return $this->redirect(['site/login']);
    }
}
