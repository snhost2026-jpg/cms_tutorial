<?php

namespace app\modules\fees\models;

use yii\db\ActiveRecord;

/**
 * Table `fee_structure_items`.
 *
 * @property int $id
 * @property int $fee_structure_id
 * @property int $fee_head_id
 * @property string|float $amount
 * @property string $charge_frequency
 * @property string|null $description
 * @property int $status
 * @property string $created_at
 *
 * @property-read FeeStructure $structure
 * @property-read FeeHead $feeHead
 */
class FeeStructureItem extends ActiveRecord
{
    public const FREQ_ONE_TIME = 'ONE_TIME';
    public const FREQ_MONTHLY = 'MONTHLY';

    public static function tableName()
    {
        return 'fee_structure_items';
    }

    public function init(): void
    {
        parent::init();
        if ($this->isNewRecord) {
            $this->charge_frequency = $this->charge_frequency ?? self::FREQ_ONE_TIME;
            $this->status = $this->status ?? 1;
        }
    }

    public static function frequencyOptions(): array
    {
        return [
            self::FREQ_ONE_TIME => 'One-Time Charge',
            self::FREQ_MONTHLY => 'Monthly Recurring',
        ];
    }

    public function rules()
    {
        return [
            [['description'], 'trim'],
            [['description'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 1],
            [['fee_structure_id', 'fee_head_id', 'amount', 'charge_frequency'], 'required'],
            [['fee_structure_id', 'fee_head_id'], 'integer', 'min' => 1],
            [['amount'], 'number', 'min' => 0],
            [['charge_frequency'], 'in', 'range' => array_keys(self::frequencyOptions())],
            [['description'], 'string', 'max' => 255],
            [['status'], 'in', 'range' => [0, 1, '0', '1']],
            [
                ['fee_structure_id', 'fee_head_id', 'charge_frequency'],
                'unique',
                'targetAttribute' => ['fee_structure_id', 'fee_head_id', 'charge_frequency'],
                'message' => 'This fee head and frequency combination already exists in this structure.',
            ],
        ];
    }

    public function getStructure()
    {
        return $this->hasOne(FeeStructure::class, ['id' => 'fee_structure_id']);
    }

    public function getFeeHead()
    {
        return $this->hasOne(FeeHead::class, ['id' => 'fee_head_id']);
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
