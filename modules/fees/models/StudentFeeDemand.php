<?php

namespace app\modules\fees\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Table `student_fee_demands`.
 *
 * @property int $id
 * @property int $student_fee_account_id
 * @property int $fee_head_id
 * @property int|null $installment_template_id
 * @property string $demand_reference
 * @property string $demand_name
 * @property string|float $demand_amount
 * @property string $due_date
 * @property string|null $billing_period_start
 * @property string|null $billing_period_end
 * @property string $status
 * @property string|null $remarks
 * @property int|null $created_by
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read StudentFeeAccount $account
 * @property-read FeeHead $feeHead
 * @property-read FeeInstallmentTemplate|null $installmentTemplate
 * @property-read FeeAdjustment[] $adjustments
 * @property-read FeePaymentAllocation[] $allocations
 */
class StudentFeeDemand extends ActiveRecord
{
    public const STATUS_ACTIVE = 'ACTIVE';
    public const STATUS_CANCELLED = 'CANCELLED';

    public static function tableName()
    {
        return 'student_fee_demands';
    }

    public function init(): void
    {
        parent::init();
        if ($this->isNewRecord) {
            $this->status = $this->status ?? self::STATUS_ACTIVE;
        }
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_CANCELLED => 'Cancelled',
        ];
    }

    public function rules()
    {
        return [
            [['demand_reference', 'demand_name', 'remarks', 'billing_period_start', 'billing_period_end'], 'trim'],
            [['installment_template_id', 'billing_period_start', 'billing_period_end', 'remarks'], 'default', 'value' => null],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],

            [['student_fee_account_id', 'fee_head_id', 'demand_reference', 'demand_name', 'demand_amount', 'due_date'], 'required'],
            [['student_fee_account_id', 'fee_head_id', 'installment_template_id'], 'integer', 'min' => 1],
            [['demand_amount'], 'number', 'min' => 0],
            [['demand_reference'], 'string', 'max' => 60],
            [['demand_name'], 'string', 'max' => 150],
            [['remarks'], 'string', 'max' => 255],
            [['due_date', 'billing_period_start', 'billing_period_end'], 'date', 'format' => 'php:Y-m-d'],
            [['billing_period_end'], 'validateBillingPeriod'],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
            [
                ['student_fee_account_id', 'demand_reference'],
                'unique',
                'targetAttribute' => ['student_fee_account_id', 'demand_reference'],
                'message' => 'Duplicate demand reference for this student fee account.',
            ],
        ];
    }

    public function validateBillingPeriod($attribute): void
    {
        if (
            !empty($this->billing_period_start)
            && !empty($this->billing_period_end)
            && $this->billing_period_end < $this->billing_period_start
        ) {
            $this->addError($attribute, 'Billing period end must be on or after billing period start.');
        }
    }

    public function getAccount()
    {
        return $this->hasOne(StudentFeeAccount::class, ['id' => 'student_fee_account_id']);
    }

    public function getFeeHead()
    {
        return $this->hasOne(FeeHead::class, ['id' => 'fee_head_id']);
    }

    public function getInstallmentTemplate()
    {
        return $this->hasOne(FeeInstallmentTemplate::class, ['id' => 'installment_template_id']);
    }

    public function getAdjustments()
    {
        return $this->hasMany(FeeAdjustment::class, ['demand_id' => 'id'])->orderBy(['id' => SORT_ASC]);
    }

    public function getAllocations()
    {
        return $this->hasMany(FeePaymentAllocation::class, ['demand_id' => 'id'])->orderBy(['id' => SORT_ASC]);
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
