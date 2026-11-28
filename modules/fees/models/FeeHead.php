<?php

namespace app\modules\fees\models;

use yii\db\ActiveRecord;

/**
 * Table `fee_heads`.
 *
 * @property int $id
 * @property string $fee_head_code
 * @property string $fee_head_name
 * @property string|null $description
 * @property int $is_recurring
 * @property int $is_refundable
 * @property int $status
 * @property string $created_at
 * @property string $updated_at
 */
class FeeHead extends ActiveRecord
{
    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 0;

    public static function tableName()
    {
        return 'fee_heads';
    }

    public function init(): void
    {
        parent::init();
        if ($this->isNewRecord) {
            $this->is_recurring = $this->is_recurring ?? 0;
            $this->is_refundable = $this->is_refundable ?? 1;
            $this->status = $this->status ?? self::STATUS_ACTIVE;
        }
    }

    public function rules()
    {
        return [
            [['fee_head_code', 'fee_head_name', 'description'], 'trim'],
            [['description'], 'default', 'value' => null],
            [['fee_head_code'], 'filter', 'filter' => static function ($v) {
                return is_string($v) ? strtoupper(trim($v)) : $v;
            }],
            [['fee_head_code', 'fee_head_name'], 'required'],
            [['fee_head_code'], 'string', 'max' => 30],
            [['fee_head_code'], 'match', 'pattern' => '/^[A-Z0-9_\-]+$/', 'message' => 'Code may only contain uppercase letters, numbers, hyphens, or underscores.'],
            [['fee_head_code'], 'unique'],
            [['fee_head_name'], 'string', 'max' => 100],
            [['description'], 'string', 'max' => 255],
            [['is_recurring', 'is_refundable', 'status'], 'in', 'range' => [0, 1, '0', '1']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'fee_head_code' => 'Head Code',
            'fee_head_name' => 'Fee Head Name',
            'description' => 'Description',
            'is_recurring' => 'Recurring (Monthly)',
            'is_refundable' => 'Refundable',
            'status' => 'Status',
        ];
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        $now = date('Y-m-d H:i:s');
        if ($insert && empty($this->created_at)) {
            $this->created_at = $now;
        }
        $this->updated_at = $now;
        return true;
    }
}
