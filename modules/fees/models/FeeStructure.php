<?php

namespace app\modules\fees\models;

use Yii;
use app\modules\course\models\Batch;
use app\modules\course\models\Course;
use yii\db\ActiveRecord;

/**
 * Table `fee_structures`.
 *
 * @property int $id
 * @property string $structure_name
 * @property int|null $branch_id
 * @property int $course_id
 * @property int|null $batch_id
 * @property int $academic_session_id
 * @property string $fee_model
 * @property string $currency_code
 * @property string $effective_from
 * @property string|null $effective_to
 * @property int $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read Course|null $course
 * @property-read Batch|null $batch
 * @property-read FeeStructureItem[] $items
 * @property-read FeeStructureItem[] $activeItems
 * @property-read FeeInstallmentTemplate[] $templates
 * @property-read FeeInstallmentTemplate[] $activeTemplates
 */
class FeeStructure extends ActiveRecord
{
    public const MODEL_FIXED = 'FIXED';
    public const MODEL_MONTHLY = 'MONTHLY';
    public const MODEL_BOTH = 'BOTH';

    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 0;

    public static function tableName()
    {
        return 'fee_structures';
    }

    public function init(): void
    {
        parent::init();
        if ($this->isNewRecord) {
            $this->fee_model = $this->fee_model ?? self::MODEL_FIXED;
            $this->currency_code = $this->currency_code ?? 'INR';
            $this->status = $this->status ?? self::STATUS_ACTIVE;
            $this->effective_from = $this->effective_from ?? date('Y-m-d');
        }
    }

    public static function feeModelOptions(): array
    {
        return [
            self::MODEL_FIXED => 'Fixed Course Fee',
            self::MODEL_MONTHLY => 'Monthly Tuition Only',
            self::MODEL_BOTH => 'Fixed + Monthly Tuition',
        ];
    }

    public function rules()
    {
        return [
            [['structure_name', 'currency_code', 'effective_from', 'effective_to', 'branch_id', 'batch_id'], 'trim'],
            [['branch_id', 'batch_id', 'effective_to'], 'default', 'value' => null],
            [['currency_code'], 'default', 'value' => 'INR'],
            [['fee_model'], 'default', 'value' => self::MODEL_FIXED],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],

            [['structure_name', 'course_id', 'academic_session_id', 'fee_model', 'effective_from'], 'required'],
            [['structure_name'], 'string', 'max' => 150],
            [['currency_code'], 'string', 'min' => 3, 'max' => 3],
            [['branch_id', 'course_id', 'batch_id', 'academic_session_id'], 'integer', 'min' => 1],
            [['fee_model'], 'in', 'range' => array_keys(self::feeModelOptions())],
            [['status'], 'in', 'range' => [0, 1, '0', '1']],
            [['effective_from', 'effective_to'], 'date', 'format' => 'php:Y-m-d'],
            [['effective_to'], 'validateDates'],
        ];
    }

    public function validateDates($attribute): void
    {
        if (!$this->hasErrors('effective_from') && !empty($this->effective_to) && $this->effective_to < $this->effective_from) {
            $this->addError($attribute, 'Effective To date must be on or after Effective From date.');
        }
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'structure_name' => 'Pricing Plan Name',
            'branch_id' => 'Branch',
            'course_id' => 'Course',
            'batch_id' => 'Batch',
            'academic_session_id' => 'Academic Session',
            'fee_model' => 'Fee Model',
            'currency_code' => 'Currency',
            'effective_from' => 'Effective From',
            'effective_to' => 'Effective To',
            'status' => 'Status',
        ];
    }

    public function getCourse()
    {
        return $this->hasOne(Course::class, ['id' => 'course_id']);
    }

    public function getBatch()
    {
        return $this->hasOne(Batch::class, ['id' => 'batch_id']);
    }

    public function getItems()
    {
        return $this->hasMany(FeeStructureItem::class, ['fee_structure_id' => 'id'])->orderBy(['id' => SORT_ASC]);
    }

    public function getActiveItems()
    {
        return $this->hasMany(FeeStructureItem::class, ['fee_structure_id' => 'id'])
            ->andWhere(['status' => 1])
            ->orderBy(['id' => SORT_ASC]);
    }

    public function getTemplates()
    {
        return $this->hasMany(FeeInstallmentTemplate::class, ['fee_structure_id' => 'id'])
            ->orderBy(['installment_no' => SORT_ASC]);
    }

    public function getActiveTemplates()
    {
        return $this->hasMany(FeeInstallmentTemplate::class, ['fee_structure_id' => 'id'])
            ->andWhere(['status' => 1])
            ->orderBy(['installment_no' => SORT_ASC]);
    }

    public function getOneTimeTotal(): float
    {
        $sum = 0.0;
        foreach ($this->activeItems as $item) {
            if ($item->charge_frequency === FeeStructureItem::FREQ_ONE_TIME) {
                $sum += (float) $item->amount;
            }
        }
        return round($sum, 2);
    }

    public function getMonthlyTotal(): float
    {
        $sum = 0.0;
        foreach ($this->activeItems as $item) {
            if ($item->charge_frequency === FeeStructureItem::FREQ_MONTHLY) {
                $sum += (float) $item->amount;
            }
        }
        return round($sum, 2);
    }

    public function getTemplateTotal(): float
    {
        $sum = 0.0;
        foreach ($this->activeTemplates as $tpl) {
            $sum += (float) $tpl->amount;
        }
        return round($sum, 2);
    }

    public function isInstallmentScheduleBalanced(): bool
    {
        if (empty($this->activeTemplates)) {
            return true;
        }
        return abs($this->getTemplateTotal() - $this->getOneTimeTotal()) < 0.01;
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
        $this->updated_by = $userId ?? $this->updated_by;
        $this->updated_at = $now;
        return true;
    }
}
