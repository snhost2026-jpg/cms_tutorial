<?php

namespace app\modules\users\models;

use Yii;
use yii\base\Model;
use app\models\User;

class UserCreateForm extends Model
{
    public $username;
    public $email;
    public $password;
    public $role;
    public $is_temporary = false;
    public $expiry_hours = User::DEFAULT_TEMP_HOURS;

    public function rules()
    {
        return [
            [['username', 'password', 'role'], 'required'],
            [['username', 'email', 'role'], 'trim'],
            [['username', 'email', 'role'], 'string', 'max' => 150],
            ['username', 'string', 'min' => 3],
            ['password', 'string', 'min' => 6],
            ['email', 'email'],
            ['is_temporary', 'boolean'],
            ['expiry_hours', 'default', 'value' => User::DEFAULT_TEMP_HOURS],
            ['expiry_hours', 'integer', 'min' => 1, 'max' => 720],
            ['username', 'validateUsernameUnique'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Username / User ID',
            'email' => 'Email (optional for temporary users)',
            'password' => 'Password',
            'role' => 'Role',
            'is_temporary' => 'Temporary Account (Auto-disappears after expiry)',
            'expiry_hours' => 'Expires After (Hours)',
        ];
    }

    public function validateUsernameUnique($attribute, $params)
    {
        User::purgeExpiredTemporaryUsers();

        if (User::find()->where(['username' => $this->username])->exists()) {
            $this->addError($attribute, 'This username is already taken.');
        }
    }

    public function createUser()
    {
        if (!$this->validate()) {
            return false;
        }

        $isTemp = filter_var($this->is_temporary, FILTER_VALIDATE_BOOLEAN);
        if ($isTemp && !User::hasTemporaryColumns()) {
            $this->addError('is_temporary', 'Database migration for temporary users has not been run yet.');
            return false;
        }

        $hours = max(1, (int) ($this->expiry_hours ?: User::DEFAULT_TEMP_HOURS));
        $now = time();
        $email = trim((string) $this->email);
        if ($email === '') {
            $safeLocal = preg_replace('/[^a-zA-Z0-9._-]/', '', (string) $this->username) ?: ('user' . $now);
            $email = $safeLocal . '@temp.local';
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $user = new User();
            $user->username = $this->username;
            $user->email = $email;
            $user->auth_key = Yii::$app->security->generateRandomString();
            $user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
            $user->status = User::STATUS_ACTIVE;
            $user->created_at = $now;
            $user->updated_at = $now;

            if (User::hasTemporaryColumns()) {
                $user->is_temporary = $isTemp ? 1 : 0;
                $user->expires_at = $isTemp ? ($now + ($hours * 3600)) : null;
            }

            if (!$user->save(false)) {
                throw new \Exception('User not saved.');
            }

            $auth = Yii::$app->authManager;
            $role = $auth->getRole($this->role);

            if (!$role) {
                throw new \Exception('Selected role does not exist.');
            }

            $auth->assign($role, $user->id);

            $transaction->commit();
            return $user;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }
}
