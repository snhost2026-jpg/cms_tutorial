<?php

namespace app\modules\fees\models;

use Yii;
use app\modules\course\models\Batch;
use app\modules\course\models\Course;
use app\modules\student\models\StuMaster;
use yii\db\ActiveRecord;

/**
 * Table `student_fee_accounts`.
 *
 * @property int $id
 * @property int $student_id
 * @property int $fee_structure_id
 * @property int|null $branch_id
 * @property int $course_id
 * @property int|null $batch_id
 * @property int $academic_session_id
 * @property string $enrollment_date
 * @property string $installment_mode
 * @property int|null $billing_day
 * @property string $status
 * @property string|null $remarks
 * @property int|null $created_by
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read StuMaster|null $student
 * @property-read FeeStructure $structure
 * @property-read Course|null $course
 * @property-read Batch|null $batch
 * @property-read StudentFeeDemand[] $demands
 * @property-read FeePayment[] $payments
 * @property-read FeeNotification[] $notifications
 */
class StudentFeeAccount extends ActiveRecord
{
    public const MODE_PREDEFINED = 'PREDEFINED';
    public const MODE_CUSTOM = 'CUSTOM';

    public const STATUS_ACTIVE = 'ACTIVE';
    public const STATUS_COMPLETED = 'COMPLETED';
    public const STATUS_CANCELLED = 'CANCELLED';

    public static function tableName()
    {
        return 'student_fee_accounts';
    }

    public function init(): void
    {
        parent::init();
        if ($this->isNewRecord) {
            $this->installment_mode = $this->installment_mode ?? self::MODE_PREDEFINED;
            $this->status = $this->status ?? self::STATUS_ACTIVE;
            $this->enrollment_date = $this->enrollment_date ?? date('Y-m-d');
            $this->billing_day = $this->billing_day ?? 5;
        }
    }

    public static function modeOptions(): array
    {
        return [
            self::MODE_PREDEFINED => 'Predefined Structure Schedule',
            self::MODE_CUSTOM => 'Custom Student Installments',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }

    public function rules()
    {
        return [
            [['remarks', 'branch_id', 'batch_id', 'billing_day'], 'trim'],
            [['remarks', 'branch_id', 'batch_id', 'billing_day'], 'default', 'value' => null],
            [['installment_mode'], 'default', 'value' => self::MODE_PREDEFINED],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],

            [['student_id', 'fee_structure_id', 'course_id', 'academic_session_id', 'enrollment_date'], 'required'],
            [['student_id', 'fee_structure_id', 'branch_id', 'course_id', 'batch_id', 'academic_session_id'], 'integer', 'min' => 1],
            [['billing_day'], 'integer', 'min' => 1, 'max' => 31],
            [['enrollment_date'], 'date', 'format' => 'php:Y-m-d'],
            [['installment_mode'], 'in', 'range' => array_keys(self::modeOptions())],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
            [['remarks'], 'string', 'max' => 255],
            [['fee_structure_id'], 'exist', 'targetClass' => FeeStructure::class, 'targetAttribute' => ['fee_structure_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'Account ID',
            'student_id' => 'Student',
            'fee_structure_id' => 'Fee Structure',
            'branch_id' => 'Branch',
            'course_id' => 'Course',
            'batch_id' => 'Batch',
            'academic_session_id' => 'Academic Session',
            'enrollment_date' => 'Enrollment Date',
            'installment_mode' => 'Installment Mode',
            'billing_day' => 'Monthly Billing Day (1–31)',
            'status' => 'Account Status',
            'remarks' => 'Remarks',
        ];
    }

    public function getStudent()
    {
        return $this->hasOne(StuMaster::class, ['stu_master_id' => 'student_id']);
    }

    public function getStructure()
    {
        return $this->hasOne(FeeStructure::class, ['id' => 'fee_structure_id']);
    }

    public function getCourse()
    {
        return $this->hasOne(Course::class, ['id' => 'course_id']);
    }

    public function getBatch()
    {
        return $this->hasOne(Batch::class, ['id' => 'batch_id']);
    }

    public function getDemands()
    {
        return $this->hasMany(StudentFeeDemand::class, ['student_fee_account_id' => 'id'])
            ->orderBy(['due_date' => SORT_ASC, 'id' => SORT_ASC]);
    }

    public function getPayments()
    {
        return $this->hasMany(FeePayment::class, ['student_fee_account_id' => 'id'])
            ->orderBy(['payment_date' => SORT_DESC, 'id' => SORT_DESC]);
    }

    public function getNotifications()
    {
        return $this->hasMany(FeeNotification::class, ['student_fee_account_id' => 'id'])
            ->orderBy(['id' => SORT_DESC]);
    }

    public function getStudentDisplayName(): string
    {
        if ($this->student && $this->student->info) {
            $reg = $this->student->info->stu_unique_id;
            return $this->student->info->fullName . ($reg ? " ({$reg})" : '');
        }
        return 'Student #' . $this->student_id;
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        $userId = (Yii::$app->has('user', true) && !Yii::$app->user->isGuest) ? (int) Yii::$app->user->id : null;
        $now = date('Y-m-d H:i:s');
        if ($insert) {
            $this->created_by = $this->created_by ?? $userId;
            if (empty($this->created_at)) {
                $this->created_at = $now;
            }
        }
        $this->updated_at = $now;
        return true;
    }
}
