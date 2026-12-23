<?php

namespace app\commands;

use app\models\User;
use yii\console\Controller;
use yii\console\ExitCode;

/**
 * Cleans up expired temporary user accounts.
 *
 * Example cron entry (runs every 15 minutes):
 *   0,15,30,45 * * * * cd /home/cmsforyou.sargnexus.com/public_html && php yii user-cleanup
 */
class UserCleanupController extends Controller
{
    public $defaultAction = 'purge';

    /**
     * Deletes all temporary user accounts past their 24-hour (or configured) expiration timestamp.
     */
    public function actionPurge(): int
    {
        $removed = User::purgeExpiredTemporaryUsers();
        $this->stdout("Removed {$removed} expired temporary user account(s).\n");
        return ExitCode::OK;
    }
}
