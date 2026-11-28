<?php

declare(strict_types=1);

/**
 * Production-safe environment loader & RBAC classMap registrar.
 * Works even when `putenv()` / `getenv()` are disabled in php.ini (`disable_functions`).
 */
if (!defined('CMS_ENV_LOADED')) {
    define('CMS_ENV_LOADED', true);

    $envFile = dirname(__DIR__) . '/.env';
    if (is_file($envFile) && is_readable($envFile)) {
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (is_array($lines)) {
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#')) {
                    continue;
                }
                if (str_starts_with($line, 'export ')) {
                    $line = trim(substr($line, 7));
                }
                $eqPos = strpos($line, '=');
                if ($eqPos === false) {
                    continue;
                }

                $key = trim(substr($line, 0, $eqPos));
                $val = trim(substr($line, $eqPos + 1));
                if ($key === '') {
                    continue;
                }

                // Strip matching surrounding quotes or unquoted inline comments
                if (
                    (str_starts_with($val, '"') && str_ends_with($val, '"'))
                    || (str_starts_with($val, "'") && str_ends_with($val, "'"))
                ) {
                    $val = substr($val, 1, -1);
                } elseif (($hashPos = strpos($val, ' #')) !== false) {
                    $val = rtrim(substr($val, 0, $hashPos));
                }

                $_ENV[$key] = $val;
                $_SERVER[$key] = $val;
                if (function_exists('putenv')) {
                    @putenv("{$key}={$val}");
                }
            }
        }
    }
}

if (!function_exists('cms_env')) {
    /**
     * Reads an environment variable safely without relying solely on `getenv()`.
     */
    function cms_env(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, $_ENV) && $_ENV[$key] !== '') {
            return $_ENV[$key];
        }
        if (array_key_exists($key, $_SERVER) && $_SERVER[$key] !== '' && !is_array($_SERVER[$key])) {
            return $_SERVER[$key];
        }
        if (function_exists('getenv')) {
            $val = getenv($key);
            if ($val !== false && $val !== '') {
                return $val;
            }
        }
        // Allow explicitly empty values (such as empty DB_PASSWORD) when key is defined
        if (array_key_exists($key, $_ENV)) {
            return $_ENV[$key];
        }
        if (array_key_exists($key, $_SERVER) && !is_array($_SERVER[$key])) {
            return $_SERVER[$key];
        }
        if (function_exists('getenv')) {
            $val = getenv($key);
            if ($val !== false) {
                return $val;
            }
        }

        return $default;
    }
}

if (!function_exists('cms_register_rbac_overrides')) {
    /**
     * Ensures `@mdm/admin` alias and custom RBAC overrides in `components/rbac_overrides/`
     * are registered in `Yii::$classMap` instead of falling back to raw `vendor/` files.
     */
    function cms_register_rbac_overrides(string $basePath): void
    {
        if (!class_exists('Yii', false)) {
            return;
        }

        Yii::setAlias('@mdm/admin', $basePath . '/vendor/mdmsoft/yii2-admin');

        $helperOverride = $basePath . '/components/rbac_overrides/Helper.php';
        if (is_file($helperOverride)) {
            Yii::$classMap['mdm\admin\components\Helper'] = $helperOverride;
        }

        $assignmentOverride = $basePath . '/components/rbac_overrides/Assignment.php';
        if (is_file($assignmentOverride)) {
            Yii::$classMap['mdm\admin\models\Assignment'] = $assignmentOverride;
        }
    }
}
