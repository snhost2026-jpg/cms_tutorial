<?php

namespace app\modules\fees\models;

use yii\db\ActiveRecord;

/**
 * Table `fee_installment_templates`.
 *
 * @property int $id
 * @property int $fee_structure_id
 * @property int $installment_no
 * @property string $installment_name
 * @property string|float $amount
 * @property int $due_offset_days
 * @property int $status
 * @property string $created_at
 *
 * @property-read FeeStructure $structure
 */
class FeeInstallmentTemplate extends ActiveRecord
{
    public static function tableName()
    {
        return 'fee_installment_templates';
    }

    public function init(): void
    {
        parent::init();
        if ($this->isNewRecord) {
            $this->due_offset_days = $this->due_offset_days ?? 0;
            $this->status = $this->status ?? 1;
        }
    }

    public function rules()
    {
        return [
            [['installment_name'], 'trim'],
            [['due_offset_days'], 'default', 'value' => 0],
            [['status'], 'default', 'value' => 1],
            [['fee_structure_id', 'installment_no', 'installment_name', 'amount'], 'required'],
            [['fee_structure_id', 'installment_no'], 'integer', 'min' => 1],
            [['due_offset_days'], 'integer', 'min' => 0],
            [['amount'], 'number', 'min' => 0],
            [['installment_name'], 'string', 'max' => 100],
            [['status'], 'in', 'range' => [0, 1, '0', '1']],
            [
                ['fee_structure_id', 'installment_no'],
                'unique',
                'targetAttribute' => ['fee_structure_id', 'installment_no'],
                'message' => 'Installment number already exists for this structure.',
            ],
        ];
    }

    public function getStructure()
    {
        return $this->hasOne(FeeStructure::class, ['id' => 'fee_structure_id']);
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
