<?php

namespace app\modules\notice\models;

use app\components\AccessHelper;
use app\models\User;
use app\modules\employee\models\Employee;
use app\modules\student\models\StuMaster;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Institutional Notice stored in `notices`.
 *
 * @property int $id
 * @property string $title
 * @property string $body
 * @property string $audience
 * @property string $priority
 * @property int $is_pinned
 * @property string $status
 * @property string|null $published_at
 * @property string|null $expires_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property User|null $creator
 * @property User|null $updater
 * @property Employee|null $creatorEmployee
 */
class Notice extends ActiveRecord
{
    public const AUDIENCE_ALL = 'all';
    public const AUDIENCE_STUDENTS = 'students';
    public const AUDIENCE_EMPLOYEES = 'employees';

    public const PRIORITY_NORMAL = 'normal';
    public const PRIORITY_IMPORTANT = 'important';
    public const PRIORITY_URGENT = 'urgent';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    public static function tableName(): string
    {
        return '{{%notices}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['title', 'body', 'audience', 'priority', 'status'], 'trim'],
            [['published_at', 'expires_at'], 'default', 'value' => null],
            [['audience'], 'default', 'value' => self::AUDIENCE_ALL],
            [['priority'], 'default', 'value' => self::PRIORITY_NORMAL],
            [['status'], 'default', 'value' => self::STATUS_PUBLISHED],
            [['is_pinned'], 'default', 'value' => 0],
            [['title', 'body'], 'required'],
            [['title'], 'string', 'max' => 180],
            [['body'], 'string'],
            [['audience'], 'in', 'range' => array_keys(self::audienceOptions())],
            [['priority'], 'in', 'range' => array_keys(self::priorityOptions())],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
            [['is_pinned'], 'in', 'range' => [0, 1]],
            [['expires_at'], 'date', 'format' => 'php:Y-m-d'],
            [['created_by', 'updated_by'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Notice Title',
            'body' => 'Message',
            'audience' => 'Target Audience',
            'priority' => 'Priority',
            'is_pinned' => 'Pin to Top',
            'status' => 'Status',
            'published_at' => 'Published At',
            'expires_at' => 'Expires On (Optional)',
            'created_by' => 'Sent By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if (Yii::$app->has('user') && !Yii::$app->user->isGuest) {
            $uid = (int) Yii::$app->user->id;
            if ($insert && $this->created_by === null) {
                $this->created_by = $uid;
            }
            $this->updated_by = $uid;
        }
        if ($this->status === self::STATUS_PUBLISHED && empty($this->published_at)) {
            $this->published_at = date('Y-m-d H:i:s');
        }
        return true;
    }

    /**
     * @return array<string, string>
     */
    public static function audienceOptions(): array
    {
        return [
            self::AUDIENCE_ALL => 'Everyone (All)',
            self::AUDIENCE_STUDENTS => 'Students Only',
            self::AUDIENCE_EMPLOYEES => 'Employees Only',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function priorityOptions(): array
    {
        return [
            self::PRIORITY_NORMAL => 'Normal',
            self::PRIORITY_IMPORTANT => 'Important',
            self::PRIORITY_URGENT => 'Urgent',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            self::STATUS_PUBLISHED => 'Published',
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_ARCHIVED => 'Archived',
        ];
    }

    public function audienceLabel(): string
    {
        return self::audienceOptions()[$this->audience] ?? ucfirst((string) $this->audience);
    }

    public function priorityLabel(): string
    {
        return self::priorityOptions()[$this->priority] ?? ucfirst((string) $this->priority);
    }

    public function priorityTone(): string
    {
        return match ($this->priority) {
            self::PRIORITY_URGENT => 'bad',
            self::PRIORITY_IMPORTANT => 'warn',
            default => 'info',
        };
    }

    public function priorityIcon(): string
    {
        return match ($this->priority) {
            self::PRIORITY_URGENT => 'fa-triangle-exclamation',
            self::PRIORITY_IMPORTANT => 'fa-bell',
            default => 'fa-bullhorn',
        };
    }

    public function statusLabel(): string
    {
        return self::statusOptions()[$this->status] ?? ucfirst((string) $this->status);
    }

    public function statusTone(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => 'ok',
            self::STATUS_DRAFT => 'neutral',
            default => 'warn',
        };
    }

    public function statusIcon(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => 'fa-circle-check',
            self::STATUS_DRAFT => 'fa-pen-ruler',
            default => 'fa-box-archive',
        };
    }

    public function isExpired(?string $today = null): bool
    {
        $today = $today ?: date('Y-m-d');
        return !empty($this->expires_at) && $this->expires_at < $today;
    }

    public function getCreator(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getUpdater(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    public function getCreatorEmployee(): ActiveQuery
    {
        return $this->hasOne(Employee::class, ['emp_master_user_id' => 'created_by']);
    }

    public function getSenderName(): string
    {
        $emp = $this->creatorEmployee;
        if ($emp && $emp->info) {
            $full = trim((string) $emp->info->fullName);
            if ($full !== '') {
                return $full;
            }
        }
        if ($this->creator && !empty($this->creator->username)) {
            return (string) $this->creator->username;
        }
        return 'Administrator';
    }

    public function getSenderRoleLabel(): string
    {
        if ($this->created_by !== null && self::isNoticeAdmin((int) $this->created_by)) {
            return 'Admin';
        }
        $emp = $this->creatorEmployee;
        if ($emp && $emp->info && !empty($emp->info->designation)) {
            return (string) $emp->info->designation;
        }
        return 'Staff';
    }

    /**
     * Checks whether a user ID has full admin authority over notices.
     */
    public static function isNoticeAdmin(int $userId): bool
    {
        if ($userId <= 0) {
            return false;
        }

        if (Yii::$app->has('authManager') && Yii::$app->authManager !== null) {
            $auth = Yii::$app->authManager;
            foreach (['SuperAdmin', 'admin', 'manageNotice', 'manageRbac', '/*'] as $item) {
                if ($auth->checkAccess($userId, $item)) {
                    return true;
                }
            }
            if (AccessHelper::checkRoute('/notice/*', $userId)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Checks whether a user ID belongs to an active employee record.
     */
    public static function isActiveEmployee(int $userId): bool
    {
        if ($userId <= 0) {
            return false;
        }
        return Employee::find()
            ->where(['emp_master_user_id' => $userId, 'is_status' => Employee::STATUS_ACTIVE])
            ->exists();
    }

    /**
     * Canonical permission check: can this user post/add notices?
     * Granted to admins or active employees assigned `createNotice` (or `/notice/notice/create`).
     */
    public static function canAddNotice(int $userId): bool
    {
        if ($userId <= 0) {
            return false;
        }
        if (self::isNoticeAdmin($userId)) {
            return true;
        }
        if (!self::isActiveEmployee($userId)) {
            return false;
        }

        if (Yii::$app->has('authManager') && Yii::$app->authManager !== null) {
            $auth = Yii::$app->authManager;
            if ($auth->checkAccess($userId, 'createNotice')) {
                return true;
            }
            if (AccessHelper::checkRoute('/notice/notice/create', $userId)) {
                return true;
            }
        }

        return false;
    }

    public static function canEditNotice(self $notice, int $userId): bool
    {
        if ($userId <= 0) {
            return false;
        }
        if (self::isNoticeAdmin($userId)) {
            return true;
        }
        return self::canAddNotice($userId) && (int) $notice->created_by === $userId;
    }

    public static function canDeleteNotice(self $notice, int $userId): bool
    {
        return self::canEditNotice($notice, $userId);
    }

    /**
     * Builds an ActiveQuery scoped strictly to notices the given user may view.
     */
    public static function visibleQueryForUser(int $userId, ?string $today = null): ActiveQuery
    {
        $query = self::find();
        if (self::isNoticeAdmin($userId)) {
            return $query;
        }

        $today = $today ?: date('Y-m-d');
        $audiences = [self::AUDIENCE_ALL];

        $isEmp = self::isActiveEmployee($userId)
            || (Yii::$app->has('authManager') && Yii::$app->authManager !== null && Yii::$app->authManager->checkAccess($userId, 'employee'));
        if ($isEmp) {
            $audiences[] = self::AUDIENCE_EMPLOYEES;
        }

        $isStudent = StuMaster::find()->where(['stu_master_user_id' => $userId, 'is_status' => StuMaster::STATUS_ACTIVE])->exists()
            || (Yii::$app->has('authManager') && Yii::$app->authManager !== null && Yii::$app->authManager->checkAccess($userId, 'Student'));
        if ($isStudent) {
            $audiences[] = self::AUDIENCE_STUDENTS;
        }

        $publicCond = [
            'and',
            ['notices.status' => self::STATUS_PUBLISHED],
            ['notices.audience' => array_values(array_unique($audiences))],
            [
                'or',
                ['notices.expires_at' => null],
                ['>=', 'notices.expires_at', $today],
            ],
        ];

        if (self::canAddNotice($userId)) {
            $query->andWhere(['or', $publicCond, ['notices.created_by' => $userId]]);
        } else {
            $query->andWhere($publicCond);
        }

        return $query;
    }

    /**
     * Fetches latest visible notices for a user ordered by pinned and publish time.
     *
     * @return self[]
     */
    public static function fetchLatestForUser(int $userId, int $limit = 10): array
    {
        return self::visibleQueryForUser($userId)
            ->with(['creator', 'creatorEmployee.info'])
            ->orderBy(['is_pinned' => SORT_DESC, 'published_at' => SORT_DESC, 'id' => SORT_DESC])
            ->limit(max(1, $limit))
            ->all();
    }

    /**
     * Fetches latest published, non-expired notices matching the given audience list
     * (fallback when a student/employee record has no linked user ID yet).
     *
     * @param string[] $audiences
     * @return self[]
     */
    public static function fetchForAudiences(array $audiences, int $limit = 5): array
    {
        $today = date('Y-m-d');
        return self::find()
            ->with(['creator', 'creatorEmployee.info'])
            ->where(['status' => self::STATUS_PUBLISHED])
            ->andWhere(['audience' => array_values(array_unique($audiences))])
            ->andWhere(['or', ['expires_at' => null], ['>=', 'expires_at', $today]])
            ->orderBy(['is_pinned' => SORT_DESC, 'published_at' => SORT_DESC, 'id' => SORT_DESC])
            ->limit(max(1, $limit))
            ->all();
    }
}
