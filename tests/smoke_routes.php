<?php
/**
 * Read-only route smoke test across all inventoried GET routes per role.
 * Usage: php tests/smoke_routes.php
 */

declare(strict_types=1);

define('YII_DEBUG', true);
define('YII_ENV', 'test');

$basePath = dirname(__DIR__);
require $basePath . '/vendor/autoload.php';
require $basePath . '/vendor/yiisoft/yii2/Yii.php';

$config = require $basePath . '/config/web.php';
$config['components']['request']['cookieValidationKey'] = 'smoke-test-key';
$config['components']['request']['enableCsrfValidation'] = false;

// Ensure session/headers don't fail in CLI
$_SERVER['SCRIPT_FILENAME'] = $basePath . '/web/index.php';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['SERVER_PORT'] = '80';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = '/site/index';

// Buffer stdout so Yii's session_set_cookie_params() never hits "headers already sent" in CLI
ob_start();
$app = new yii\web\Application($config);
$app->session->open();

$routes = [
    'site/index',
    'site/login',
    'site/change-password',
    'site/employee-dashboard',
    'site/student-dashboard',
    'admission/application/index',
    'admission/application/create',
    'admission/enquiry/index',
    'admission/enquiry/create',
    'admission/enquiry/public',
    'admission/enquiry/success',
    'student/stu-master/index',
    'student/stu-master/create',
    'student/stu-master/trash',
    'course/directory/index',
    'course/directory/records?entity=courses',
    'course/directory/records?entity=subjects',
    'course/directory/records?entity=batches',
    'course/directory/records?entity=sections',
    'academic/attendance/index',
    'academic/attendance/history',
    'academic/subject-assign/index',
    'academic/holiday/index',
    'academic/holiday/create',
    'academic/holiday/list',
    'timetable/timetable/index',
    'timetable/timetable/builder',
    'timetable/timetable/create',
    'timetable/timetable/list',
    'employee/employee/index',
    'employee/employee/create',
    'exam/exam/index',
    'exam/exam/create',
    'exam/question/index',
    'exam/question/create',
    'exam/take/index',
    'notice/notice/index',
    'notice/notice/create',
    'notice/notice/list',
    'evaluation/paper/index',
    'evaluation/exam/index',
    'evaluation/exam/create',
    'fees/default/index',
    'fees/default/collections',
    'fees/default/defaulters',
    'fees/default/notifications',
    'fees/account/index',
    'fees/account/create',
    'fees/account/generate-monthly',
    'fees/payment/index',
    'fees/payment/collect',
    'fees/payment/adjustments',
    'fees/payment/refunds',
    'fees/setup/structures',
    'fees/setup/heads',
    'users/user/index',
    'users/user/create',
    'users/user/login-history',
    'users/auth-assignment/index',
    'users/auth-assignment/roles',
    'users/auth-assignment/create',
    'rights/assignment/index',
    'rights/role/index',
    'rights/permission/index',
    'rights/route/index',
];

$roleUsers = [
    'guest' => null,
    'SuperAdmin' => 1,
    'employee' => 2,
    'Student' => 3,
];

$failures = 0;
$total = 0;

foreach ($roleUsers as $roleLabel => $userId) {
    echo "=== Role: {$roleLabel} ===" . PHP_EOL;
    if ($userId === null) {
        $app->user->setIdentity(null);
    } else {
        $identity = \app\models\User::findIdentity($userId);
        if (!$identity) {
            echo "  [SKIP] User ID {$userId} not found" . PHP_EOL;
            continue;
        }
        $app->user->setIdentity($identity);
    }

    foreach ($routes as $routeSpec) {
        $total++;
        $parts = explode('?', $routeSpec, 2);
        $route = $parts[0];
        $query = [];
        if (isset($parts[1])) {
            parse_str($parts[1], $query);
        }
        $_GET = $query;
        $_SERVER['REQUEST_URI'] = '/' . $routeSpec;
        $app->request->setUrl('/' . $routeSpec);
        $app->request->setQueryParams($query);
        $app->requestedRoute = $route;

        try {
            ob_start();
            $res = $app->runAction($route, $query);
            $out = ob_get_clean();
            if ($res instanceof \yii\web\Response) {
                $status = $res->statusCode ?: 302;
            } else {
                $status = 200;
            }
            if (is_string($res) && (stripos($res, 'Fatal error') !== false || stripos($res, 'Parse error') !== false)) {
                echo "  [FAIL] {$routeSpec} -> PHP error in output" . PHP_EOL;
                $failures++;
            } else {
                echo "  [OK {$status}] {$routeSpec}" . PHP_EOL;
            }
        } catch (\yii\web\ForbiddenHttpException $e) {
            if (ob_get_level() > 0) ob_end_clean();
            echo "  [OK 403] {$routeSpec}" . PHP_EOL;
        } catch (\yii\web\UnauthorizedHttpException $e) {
            if (ob_get_level() > 0) ob_end_clean();
            echo "  [OK 401] {$routeSpec}" . PHP_EOL;
        } catch (\Throwable $e) {
            if (ob_get_level() > 0) ob_end_clean();
            echo "  [FAIL] {$routeSpec} -> " . get_class($e) . ': ' . $e->getMessage() . PHP_EOL;
            $failures++;
        }
    }
}

echo PHP_EOL . "Summary: {$total} checks, {$failures} failures." . PHP_EOL;
exit($failures > 0 ? 1 : 0);
