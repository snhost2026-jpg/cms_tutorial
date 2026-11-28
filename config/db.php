<?php

require_once __DIR__ . '/env.php';

$dbHost = (string) (cms_env('DB_HOST', 'localhost') ?: 'localhost');
$dbPort = (string) (cms_env('DB_PORT', '3306') ?: '3306');
$dbName = (string) (cms_env('DB_NAME', 'cms_tutorial') ?: 'cms_tutorial');
$dbUser = (string) (cms_env('DB_USER', cms_env('DB_USERNAME', 'root')) ?: 'root');
$dbPassword = (string) (cms_env('DB_PASSWORD', '') ?? '');
$dbCharset = (string) (cms_env('DB_CHARSET', 'utf8mb4') ?: 'utf8mb4');

$dsn = (string) (cms_env('DB_DSN', '') ?: "mysql:host={$dbHost};port={$dbPort};dbname={$dbName}");

return [
    'class' => \yii\db\Connection::class,
    'dsn' => $dsn,
    'username' => $dbUser,
    'password' => $dbPassword,
    'charset' => $dbCharset,
    'enableSchemaCache' => !YII_DEBUG,
    'schemaCacheDuration' => 3600,
    'schemaCache' => 'cache',
];
