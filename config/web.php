<?php

require_once __DIR__ . '/env.php';

$basePath = dirname(__DIR__);
cms_register_rbac_overrides($basePath);

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$allowActions = [
    'site/*',
    'login',
    'logout',
    'enquiry',
    'admission/enquiry/public',
    'admission/enquiry/success',
];
if (YII_ENV_DEV) {
    $allowActions[] = 'debug/*';
    $allowActions[] = 'gii/*';
}

$isHttps = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
    || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
    || (int) ($_SERVER['SERVER_PORT'] ?? 80) === 443;

$requestConfig = [
    'cookieValidationKey' => (string) (cms_env('COOKIE_VALIDATION_KEY', 'KKtK9WeSK8zpfFaIjln5cZXJBOzEHL2p') ?: 'KKtK9WeSK8zpfFaIjln5cZXJBOzEHL2p'),
    'csrfCookie' => [
        'httpOnly' => true,
        'secure' => $isHttps,
    ],
];

// Support explicit APP_BASE_URL override, or root .htaccess rewrite into /web/index.php on shared hosting
$explicitBaseUrl = cms_env('APP_BASE_URL', null);
if ($explicitBaseUrl !== null && $explicitBaseUrl !== '') {
    $requestConfig['baseUrl'] = rtrim((string) $explicitBaseUrl, '/');
} elseif (
    isset($_SERVER['SCRIPT_NAME'], $_SERVER['REQUEST_URI'])
    && str_ends_with(str_replace('\\', '/', (string) $_SERVER['SCRIPT_NAME']), '/web/index.php')
) {
    $scriptDir = rtrim(substr(str_replace('\\', '/', (string) $_SERVER['SCRIPT_NAME']), 0, -strlen('/index.php')), '/');
    if ($scriptDir !== '' && !str_starts_with((string) $_SERVER['REQUEST_URI'], $scriptDir . '/') && $_SERVER['REQUEST_URI'] !== $scriptDir) {
        $requestConfig['baseUrl'] = substr($scriptDir, 0, -strlen('/web'));
    }
}

$hasSmtpCredentials = !empty($params['smtpUser']) && !empty($params['smtpPass']);
$useFileTransport = filter_var(cms_env('MAILER_USE_FILE_TRANSPORT', !$hasSmtpCredentials), FILTER_VALIDATE_BOOLEAN);

$mailerConfig = [
    'class' => \yii\symfonymailer\Mailer::class,
    'viewPath' => '@app/mail',
    'useFileTransport' => $useFileTransport,
];
if (!$useFileTransport && $hasSmtpCredentials) {
    $scheme = ($params['smtpEncryption'] ?? 'tls') === 'ssl' ? 'smtps' : 'smtp';
    $mailerConfig['transport'] = [
        'dsn' => sprintf(
            '%s://%s:%s@%s:%d',
            $scheme,
            rawurlencode((string) $params['smtpUser']),
            rawurlencode((string) $params['smtpPass']),
            (string) $params['smtpHost'],
            (int) $params['smtpPort']
        ),
    ];
}

$config = [
    'id' => 'cms-tutorial',
    'name' => $params['companyName'],
    'basePath' => $basePath,
    'homeUrl' => ['/site/index'],
    'bootstrap' => ['log'],
    'timeZone' => 'Asia/Kolkata',

    'as sessionTimeout' => [
        'class' => 'app\components\SessionTimeout',
        'timeout' => 3600,
    ],

    'as access' => [
        'class' => 'mdm\admin\components\AccessControl',
        'allowActions' => $allowActions,
    ],

    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
        '@mdm/admin' => '@vendor/mdmsoft/yii2-admin',
    ],
    'modules' => [
        'rights' => [
            'class' => 'mdm\admin\Module',
            'viewPath' => '@app/views/rights',
            'controllerMap' => [
                'assignment' => [
                    'class' => 'mdm\admin\controllers\AssignmentController',
                    'userClassName' => 'app\models\User',
                    'idField' => 'id',
                    'usernameField' => 'username',
                ],
            ],
        ],
        'users' => [
            'class' => 'app\modules\users\Module',
        ],
        'academic' => [
            'class' => 'app\modules\academic\Module',
        ],
        'timetable' => [
            'class' => 'app\modules\timetable\Module',
        ],
        'course' => [
            'class' => 'app\modules\course\Module',
        ],
        'employee' => [
            'class' => 'app\modules\employee\Module',
        ],
        'exam' => [
            'class' => 'app\modules\exam\Module',
        ],
        'evaluation' => [
            'class' => 'app\modules\evaluation\Module',
        ],
        'notice' => [
            'class' => 'app\modules\notice\Module',
        ],
        'fees' => [
            'class' => 'app\modules\fees\Module',
        ],
        'admission' => [
            'class' => 'app\modules\admission\Module',
        ],
        'student' => [
            'class' => 'app\modules\student\StudentModule',
            'createLogin' => true,
            'classLists' => [
                'course' => function () {
                    if (class_exists(\app\modules\course\models\Course::class)) {
                        try {
                            return \yii\helpers\ArrayHelper::map(\app\modules\course\models\Course::find()->all(), 'id', 'name');
                        } catch (\Throwable $e) {}
                    }
                    return [];
                },
                'batch' => function () {
                    if (class_exists(\app\modules\course\models\Batch::class)) {
                        try {
                            return \yii\helpers\ArrayHelper::map(\app\modules\course\models\Batch::find()->all(), 'id', 'name');
                        } catch (\Throwable $e) {}
                    }
                    return [];
                },
                'section' => function () {
                    if (class_exists(\app\modules\course\models\Section::class)) {
                        try {
                            return \yii\helpers\ArrayHelper::map(\app\modules\course\models\Section::find()->all(), 'id', 'name');
                        } catch (\Throwable $e) {}
                    }
                    return [];
                },
            ],
        ],
    ],
    'components' => [
        'request' => $requestConfig,

        'session' => [
            'class' => \yii\web\Session::class,
            'cookieParams' => [
                'httponly' => true,
                'secure' => $isHttps,
                'sameSite' => \yii\web\Cookie::SAME_SITE_LAX,
            ],
        ],

        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],

        'user' => [
            'identityClass' => 'app\models\User',
            'enableAutoLogin' => false,
            'loginUrl' => ['site/login'],
            'identityCookie' => [
                'name' => '_cms_identity',
                'httpOnly' => true,
                'secure' => $isHttps,
            ],
        ],

        'authManager' => [
            'class' => 'yii\rbac\DbManager',
        ],

        'errorHandler' => [
            'errorAction' => 'site/error',
        ],

        'mailer' => $mailerConfig,

        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                    'maskVars' => [
                        '_SERVER.HTTP_AUTHORIZATION',
                        '_SERVER.PHP_AUTH_USER',
                        '_SERVER.PHP_AUTH_PW',
                        '_SERVER.DB_PASSWORD',
                        '_SERVER.SMTP_PASS',
                        '_SERVER.COOKIE_VALIDATION_KEY',
                        '_ENV.DB_PASSWORD',
                        '_ENV.SMTP_PASS',
                        '_ENV.COOKIE_VALIDATION_KEY',
                        '_POST.LoginForm.password',
                        '_POST.ChangePasswordForm.currentPassword',
                        '_POST.ChangePasswordForm.newPassword',
                    ],
                ],
            ],
        ],

        'db' => $db,

        'formatter' => [
            'class' => 'yii\i18n\Formatter',
            'timeZone' => 'Asia/Kolkata',
            'defaultTimeZone' => 'Asia/Kolkata',
            'dateFormat' => 'php:M d, Y',
            'datetimeFormat' => 'php:M d, Y h:i:s A',
        ],

        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                'rights/<controller:[\w\-]+>/<action:[\w\-]+>' => 'rights/<controller>/<action>',
                'rights/<controller:[\w\-]+>' => 'rights/<controller>/index',
                'rights' => 'rights/assignment/index',
                'academic/directory/<action:[\w\-]+>' => 'course/directory/<action>',
                'academic/directory' => 'course/directory/index',
                'academic/subject-assign/<action:[\w\-]+>' => 'academic/subject-assign/<action>',
                'academic/subject-assign' => 'academic/subject-assign/index',
                'academic/holiday/<action:[\w\-]+>' => 'academic/holiday/<action>',
                'academic/holiday' => 'academic/holiday/index',
                'timetable/<action:[\w\-]+>' => 'timetable/timetable/<action>',
                'timetable' => 'timetable/timetable/index',
                'course' => 'course/directory/index',
                'employee/<action:[\w\-]+>' => 'employee/employee/<action>',
                'employee' => 'employee/employee/index',
                'attendance' => 'academic/attendance/index',
                'user/<action:[\w\-]+>' => 'users/user/<action>',
                'user' => 'users/user/index',
                'student/<action:[\w\-]+>' => 'student/stu-master/<action>',
                'student' => 'student/stu-master/index',
                'enquiry' => 'admission/enquiry/public',
                'admission/enquiry/<action:[\w\-]+>' => 'admission/enquiry/<action>',
                'admission/enquiry' => 'admission/enquiry/index',
                'admission/application/<action:[\w\-]+>' => 'admission/application/<action>',
                'admission/application' => 'admission/application/index',
                'admission' => 'admission/application/index',
                'exam/question/<action:[\w\-]+>' => 'exam/question/<action>',
                'exam/question' => 'exam/question/index',
                'exam/take/<action:[\w\-]+>' => 'exam/take/<action>',
                'exam/take' => 'exam/take/index',
                'exam/<action:[\w\-]+>' => 'exam/exam/<action>',
                'exam' => 'exam/exam/index',
                'evaluation/paper/<action:[\w\-]+>' => 'evaluation/paper/<action>',
                'evaluation/paper' => 'evaluation/paper/index',
                'evaluation/marks/<action:[\w\-]+>' => 'evaluation/marks/<action>',
                'evaluation/marks' => 'evaluation/marks/entry',
                'evaluation/exam/<action:[\w\-]+>' => 'evaluation/exam/<action>',
                'evaluation/exam' => 'evaluation/exam/index',
                'evaluation' => 'evaluation/paper/index',
                'notice/<action:[\w\-]+>' => 'notice/notice/<action>',
                'notice' => 'notice/notice/index',
                'fees/<controller:[\w\-]+>/<action:[\w\-]+>' => 'fees/<controller>/<action>',
                'fees/<controller:[\w\-]+>' => 'fees/<controller>/index',
                'fees' => 'fees/default/index',
                'student-dashboard' => 'site/student-dashboard',
                'student-profile' => 'site/student-profile',
                'employee-dashboard' => 'site/employee-dashboard',
                'employee-profile' => 'site/employee-profile',
                'auth-assignment/<action:[\w\-]+>' => 'users/auth-assignment/<action>',
                'auth-assignment' => 'users/auth-assignment/index',
                '' => 'site/index',
                'login' => 'site/login',
                'logout' => 'site/logout',
            ],
        ],
    ],

    'params' => $params,
];

if (YII_ENV_DEV) {
    if (class_exists('yii\debug\Module')) {
        $config['bootstrap'][] = 'debug';
        $config['modules']['debug'] = [
            'class' => 'yii\debug\Module',
        ];
    }
    if (class_exists('yii\gii\Module')) {
        $config['bootstrap'][] = 'gii';
        $config['modules']['gii'] = [
            'class' => 'yii\gii\Module',
        ];
    }
}

return $config;
