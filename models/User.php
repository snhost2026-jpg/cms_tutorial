<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * Application User identity model.
 *
 * @property int $id
 * @property string $username
 * @property string $auth_key
 * @property string $password_hash
 * @property string|null $password_reset_token
 * @property string $email
 * @property int $status
 * @property int $is_temporary
 * @property int|null $expires_at
 * @property int $created_at
 * @property int $updated_at
 * @property string|null $otp_code
 * @property string|null $otp_expiry
 * @property int|null $otp_verified
 */
class User extends ActiveRecord implements IdentityInterface
{
    public const STATUS_DELETED = 0;
    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE = 10;

    public const DEFAULT_TEMP_HOURS = 24;
    public const DEFAULT_TEMP_TTL = 86400; // 24 hours in seconds

    public static function tableName()
    {
        return 'user';
    }

    /**
     * Checks whether the temporary-user columns have been migrated in the active DB.
     */
    public static function hasTemporaryColumns(): bool
    {
        try {
            $schema = static::getTableSchema();
            return $schema !== null
                && $schema->getColumn('is_temporary') !== null
                && $schema->getColumn('expires_at') !== null;
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function findIdentity($id)
    {
        $user = static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
        if ($user !== null && $user->isExpired()) {
            return null;
        }

        return $user;
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

    public static function findByUsername($username)
    {
        $user = static::findOne(['username' => $username, 'status' => self::STATUS_ACTIVE]);
        if ($user !== null && $user->isExpired()) {
            return null;
        }

        return $user;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->getAuthKey() === $authKey;
    }

    public function validatePassword($password)
    {
        if ($this->isExpired()) {
            return false;
        }

        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function isTemporary(): bool
    {
        return static::hasTemporaryColumns() && (int) ($this->getAttribute('is_temporary') ?? 0) === 1;
    }

    public function isExpired(?int $now = null): bool
    {
        if (!static::hasTemporaryColumns()) {
            return false;
        }

        if ((int) ($this->getAttribute('is_temporary') ?? 0) !== 1) {
            return false;
        }

        $expiresAt = $this->getAttribute('expires_at');
        if ($expiresAt === null || $expiresAt === '') {
            return false;
        }

        return (int) $expiresAt <= ($now ?? time());
    }

    public function getRemainingSeconds(?int $now = null): ?int
    {
        if (!$this->isTemporary()) {
            return null;
        }

        $expiresAt = $this->getAttribute('expires_at');
        if ($expiresAt === null || $expiresAt === '') {
            return null;
        }

        return max(0, (int) $expiresAt - ($now ?? time()));
    }

    public function getFormattedRemainingTime(?int $now = null): ?string
    {
        $remaining = $this->getRemainingSeconds($now);
        if ($remaining === null) {
            return null;
        }
        if ($remaining <= 0) {
            return 'Expired';
        }

        $hours = intdiv($remaining, 3600);
        $minutes = intdiv($remaining % 3600, 60);
        if ($hours > 0) {
            return "{$hours}h {$minutes}m left";
        }
        $minutes = max(1, $minutes);
        return "{$minutes}m left";
    }

    /**
     * Deletes all expired temporary users along with their RBAC assignments and login history.
     *
     * @return int Number of expired temporary users removed or deactivated.
     */
    public static function purgeExpiredTemporaryUsers(?int $now = null): int
    {
        if (!static::hasTemporaryColumns()) {
            return 0;
        }

        $cutoff = $now ?? time();
        $expiredUsers = static::find()
            ->where(['is_temporary' => 1])
            ->andWhere(['not', ['expires_at' => null]])
            ->andWhere(['<=', 'expires_at', $cutoff])
            ->all();

        if (empty($expiredUsers)) {
            return 0;
        }

        $auth = Yii::$app->has('authManager', true) || Yii::$app->getAuthManager() !== null
            ? Yii::$app->authManager
            : null;
        $db = static::getDb();
        $removed = 0;

        foreach ($expiredUsers as $user) {
            $tx = $db->beginTransaction();
            try {
                if ($auth !== null) {
                    $auth->revokeAll((string) $user->id);
                }

                if ($db->schema->getTableSchema('{{%user_login_history}}', true) !== null) {
                    $db->createCommand()
                        ->delete('{{%user_login_history}}', ['user_id' => $user->id])
                        ->execute();
                }

                $deleted = $user->delete();
                if ($deleted === false) {
                    throw new \RuntimeException('Failed deleting expired temporary user.');
                }

                $tx->commit();
                $removed++;
            } catch (\Throwable $e) {
                if ($tx->isActive) {
                    $tx->rollBack();
                }

                // Fallback if external foreign keys prevent physical deletion
                try {
                    if ($auth !== null) {
                        $auth->revokeAll((string) $user->id);
                    }
                    $user->status = self::STATUS_DELETED;
                    $user->updated_at = $cutoff;
                    $user->save(false, ['status', 'updated_at']);
                    $removed++;
                } catch (\Throwable $inner) {
                    Yii::error('Failed purging expired temporary user #' . $user->id . ': ' . $inner->getMessage(), __METHOD__);
                }
            }
        }

        return $removed;
    }

    /**
     * Generates a unique temporary username (e.g. `temp_a8f31c`).
     */
    public static function generateTemporaryUsername(string $prefix = 'temp_'): string
    {
        for ($i = 0; $i < 15; $i++) {
            $candidate = $prefix . bin2hex(random_bytes(3));
            if (!static::find()->where(['username' => $candidate])->exists()) {
                return $candidate;
            }
        }

        return $prefix . time() . '_' . random_int(100, 999);
    }

    /**
     * Generates a readable strong temporary password.
     */
    public static function generateTemporaryPassword(int $length = 10): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789@#';
        $maxIndex = strlen($alphabet) - 1;
        $password = '';
        for ($i = 0; $i < $length; $i++) {
            $password .= $alphabet[random_int(0, $maxIndex)];
        }

        return $password;
    }

    public function setOtp($otp)
    {
        $this->otp_code = $otp;
        $this->otp_expiry = date('Y-m-d H:i:s', strtotime('+5 minutes'));
        $this->otp_verified = 0;
    }

    public function validateOtp($otp)
    {
        if (empty($this->otp_code) || empty($this->otp_expiry)) {
            return false;
        }

        if ((string) $this->otp_code !== (string) $otp) {
            return false;
        }

        if (strtotime($this->otp_expiry) < time()) {
            return false;
        }

        return true;
    }

    public function clearOtp()
    {
        $this->otp_code = null;
        $this->otp_expiry = null;
        $this->otp_verified = 1;
    }
}
