<?php

namespace app\modules\fees\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Table `fee_refunds`.
 *
 * @property int $id
 * @property int $payment_id
 * @property string $refund_reference
 * @property string|float $refund_amount
 * @property string $refund_mode
 * @property string $refund_status
 * @property string $reason
 * @property int|null $approved_by
 * @property string|null $approved_at
 * @property string|null $refunded_at
 * @property int $created_by
 * @property string $created_at
 *
 * @property-read FeePayment $payment
 * @property-read FeeRefundAllocation[] $refundAllocations
 */
class FeeRefund extends ActiveRecord
{
    public const MODE_CASH = 'CASH';
    public const MODE_UPI = 'UPI';
    public const MODE_BANK_TRANSFER = 'BANK_TRANSFER';
    public const MODE_ORIGINAL_METHOD = 'ORIGINAL_METHOD';

    public const STATUS_PENDING = 'PENDING';
    public const STATUS_APPROVED = 'APPROVED';
    public const STATUS_COMPLETED = 'COMPLETED';
    public const STATUS_REJECTED = 'REJECTED';

    public static function tableName()
    {
        return 'fee_refunds';
    }

    public function init(): void
    {
        parent::init();
        if ($this->isNewRecord) {
            $this->refund_status = $this->refund_status ?? self::STATUS_PENDING;
            $this->refund_mode = $this->refund_mode ?? self::MODE_ORIGINAL_METHOD;
        }
    }

    public static function modeOptions(): array
    {
        return [
            self::MODE_ORIGINAL_METHOD => 'Original Payment Method',
            self::MODE_BANK_TRANSFER => 'Bank Transfer',
            self::MODE_UPI => 'UPI',
            self::MODE_CASH => 'Cash',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_PENDING => 'Pending Approval',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_COMPLETED => 'Completed (Refunded)',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }

    public function rules()
    {
        return [
            [['refund_reference', 'reason'], 'trim'],
            [['refund_status'], 'default', 'value' => self::STATUS_PENDING],
            [['payment_id', 'refund_reference', 'refund_amount', 'refund_mode', 'reason'], 'required'],
            [['payment_id'], 'integer', 'min' => 1],
            [['refund_amount'], 'number', 'min' => 0.01],
            [['refund_reference'], 'string', 'max' => 100],
            [['refund_reference'], 'unique'],
            [['refund_mode'], 'in', 'range' => array_keys(self::modeOptions())],
            [['refund_status'], 'in', 'range' => array_keys(self::statusOptions())],
            [['reason'], 'string', 'max' => 255],
            [['payment_id'], 'exist', 'targetClass' => FeePayment::class, 'targetAttribute' => ['payment_id' => 'id']],
        ];
    }

    public function getPayment()
    {
        return $this->hasOne(FeePayment::class, ['id' => 'payment_id']);
    }

    public function getRefundAllocations()
    {
        return $this->hasMany(FeeRefundAllocation::class, ['refund_id' => 'id']);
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
