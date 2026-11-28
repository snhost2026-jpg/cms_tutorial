<?php

namespace app\modules\fees\models;

use yii\db\ActiveRecord;

/**
 * Table `fee_payment_allocations`.
 *
 * @property int $id
 * @property int $payment_id
 * @property int $demand_id
 * @property string|float $allocated_amount
 * @property string $created_at
 *
 * @property-read FeePayment $payment
 * @property-read StudentFeeDemand $demand
 * @property-read FeeRefundAllocation[] $refundAllocations
 */
class FeePaymentAllocation extends ActiveRecord
{
    public static function tableName()
    {
        return 'fee_payment_allocations';
    }

    public function rules()
    {
        return [
            [['payment_id', 'demand_id', 'allocated_amount'], 'required'],
            [['payment_id', 'demand_id'], 'integer', 'min' => 1],
            [['allocated_amount'], 'number', 'min' => 0.01],
            [
                ['payment_id', 'demand_id'],
                'unique',
                'targetAttribute' => ['payment_id', 'demand_id'],
                'message' => 'This payment already has an allocation against the selected demand.',
            ],
        ];
    }

    public function getPayment()
    {
        return $this->hasOne(FeePayment::class, ['id' => 'payment_id']);
    }

    public function getDemand()
    {
        return $this->hasOne(StudentFeeDemand::class, ['id' => 'demand_id']);
    }

    public function getRefundAllocations()
    {
        return $this->hasMany(FeeRefundAllocation::class, ['payment_allocation_id' => 'id']);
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
