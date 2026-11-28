<?php

namespace app\modules\fees\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Table `fee_adjustments`.
 *
 * @property int $id
 * @property int $demand_id
 * @property string $adjustment_type
 * @property string|float $amount
 * @property string $reason
 * @property string $approval_status
 * @property int|null $approved_by
 * @property string|null $approved_at
 * @property int $created_by
 * @property string $created_at
 *
 * @property-read StudentFeeDemand $demand
 */
class FeeAdjustment extends ActiveRecord
{
    public const TYPE_DISCOUNT = 'DISCOUNT';
    public const TYPE_SCHOLARSHIP = 'SCHOLARSHIP';
    public const TYPE_WAIVER = 'WAIVER';
    public const TYPE_CORRECTION = 'CORRECTION';

    public const STATUS_PENDING = 'PENDING';
    public const STATUS_APPROVED = 'APPROVED';
    public const STATUS_REJECTED = 'REJECTED';

    public static function tableName()
    {
        return 'fee_adjustments';
    }

    public function init(): void
    {
        parent::init();
        if ($this->isNewRecord) {
            $this->approval_status = $this->approval_status ?? self::STATUS_PENDING;
        }
    }

    public static function typeOptions(): array
    {
        return [
            self::TYPE_DISCOUNT => 'Discount (-)',
            self::TYPE_SCHOLARSHIP => 'Scholarship (-)',
            self::TYPE_WAIVER => 'Fee Waiver (-)',
            self::TYPE_CORRECTION => 'Correction (+/-)',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_PENDING => 'Pending Approval',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }

    public function rules()
    {
        return [
            [['reason'], 'trim'],
            [['approval_status'], 'default', 'value' => self::STATUS_PENDING],
            [['demand_id', 'adjustment_type', 'amount', 'reason'], 'required'],
            [['demand_id'], 'integer', 'min' => 1],
            [['adjustment_type'], 'in', 'range' => array_keys(self::typeOptions())],
            [['approval_status'], 'in', 'range' => array_keys(self::statusOptions())],
            [['amount'], 'number'],
            [['amount'], 'validateDirection'],
            [['reason'], 'string', 'max' => 255],
            [['demand_id'], 'exist', 'targetClass' => StudentFeeDemand::class, 'targetAttribute' => ['demand_id' => 'id']],
        ];
    }

    public function validateDirection($attribute): void
    {
        $amt = (float) $this->amount;
        if (abs($amt) < 0.0001) {
            $this->addError($attribute, 'Adjustment amount cannot be zero.');
            return;
        }

        if (
            in_array($this->adjustment_type, [self::TYPE_DISCOUNT, self::TYPE_SCHOLARSHIP, self::TYPE_WAIVER], true)
            && $amt >= 0
        ) {
            $this->addError($attribute, $this->adjustment_type . ' must be a negative amount (reducing payable fees).');
        }
    }

    public function getDemand()
    {
        return $this->hasOne(StudentFeeDemand::class, ['id' => 'demand_id']);
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        $userId = (Yii::$app->has('user', true) && !Yii::$app->user->isGuest) ? (int) Yii::$app->user->id : 1;
        if ($insert) {
            $this->created_by = $this->created_by ?: $userId;
            if (empty($this->created_at)) {
                $this->created_at = date('Y-m-d H:i:s');
            }
        }
        return true;
    }
}
