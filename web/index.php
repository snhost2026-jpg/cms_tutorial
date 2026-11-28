<?php

declare(strict_types=1);

require __DIR__ . '/../config/env.php';

$appEnv = strtolower((string) cms_env('APP_ENV', 'prod'));
if (!in_array($appEnv, ['prod', 'dev', 'test'], true)) {
    $appEnv = 'prod';
}
$appDebug = filter_var(cms_env('APP_DEBUG', $appEnv === 'dev'), FILTER_VALIDATE_BOOLEAN);

defined('YII_ENV') or define('YII_ENV', $appEnv);
defined('YII_DEBUG') or define('YII_DEBUG', $appDebug);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

cms_register_rbac_overrides(dirname(__DIR__));

$config = require __DIR__ . '/../config/web.php';

(new yii\web\Application($config))->run();
