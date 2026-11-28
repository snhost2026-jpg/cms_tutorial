<?php

namespace app\modules\fees\models;

use yii\db\ActiveRecord;

/**
 * Table `fee_refund_allocations`.
 *
 * @property int $id
 * @property int $refund_id
 * @property int $payment_allocation_id
 * @property string|float $amount
 * @property string $created_at
 *
 * @property-read FeeRefund $refund
 * @property-read FeePaymentAllocation $paymentAllocation
 */
class FeeRefundAllocation extends ActiveRecord
{
    public static function tableName()
    {
        return 'fee_refund_allocations';
    }

    public function rules()
    {
        return [
            [['refund_id', 'payment_allocation_id', 'amount'], 'required'],
            [['refund_id', 'payment_allocation_id'], 'integer', 'min' => 1],
            [['amount'], 'number', 'min' => 0.01],
            [
                ['refund_id', 'payment_allocation_id'],
                'unique',
                'targetAttribute' => ['refund_id', 'payment_allocation_id'],
                'message' => 'Duplicate refund allocation for this payment allocation.',
            ],
        ];
    }

    public function getRefund()
    {
        return $this->hasOne(FeeRefund::class, ['id' => 'refund_id']);
    }

    public function getPaymentAllocation()
    {
        return $this->hasOne(FeePaymentAllocation::class, ['id' => 'payment_allocation_id']);
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if ($insert && empty($this->created_at)) {
            $this->created_at = date('Y-m-d H:i:s');
        }
        return true;
    }
}
