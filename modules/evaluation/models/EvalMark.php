<?php

declare(strict_types=1);

namespace app\modules\evaluation\models;

use app\models\User;
use app\modules\course\models\Section;
use app\modules\evaluation\enums\MarkStatus;
use app\modules\student\models\StuMaster;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Student mark row (`eval_marks`).
 *
 * @property int $id
 * @property int $paper_id
 * @property int $student_id
 * @property int|null $section_id
 * @property int $mark_status
 * @property string|float|null $marks_obtained
 * @property string|float $grace_marks
 * @property int|null $is_pass
 * @property string|null $remarks
 * @property int|null $entered_by
 * @property string|null $entered_at
 * @property int|null $updated_by
 * @property string|null $updated_at
 * @property string $created_at
 *
 * @property EvalExamPaper|null $paper
 * @property StuMaster|null $student
 * @property Section|null $section
 * @property User|null $enteredByUser
 * @property User|null $updatedByUser
 */
class EvalMark extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'eval_marks';
    }

    public function rules(): array
    {
        return [
            [['remarks'], 'trim'],
            [['remarks', 'marks_obtained', 'section_id', 'is_pass'], 'default', 'value' => null],
            [['grace_marks'], 'default', 'value' => 0],
            [['mark_status'], 'default', 'value' => MarkStatus::PENDING->value],
            [['paper_id', 'student_id', 'mark_status'], 'required'],
            [['paper_id', 'student_id', 'section_id', 'mark_status', 'is_pass', 'entered_by', 'updated_by'], 'integer'],
            [['mark_status'], 'in', 'range' => MarkStatus::values()],
            [['marks_obtained'], 'number', 'min' => 0, 'max' => 9999.99],
            [['grace_marks'], 'number', 'min' => 0, 'max' => 999.99],
            [['remarks'], 'string', 'max' => 255],
            [['marks_obtained', 'grace_marks'], 'validateAgainstPaper', 'skipOnEmpty' => false],
        ];
    }

    public function validateAgainstPaper(): void
    {
        $paper = $this->paper;
        if (!$paper) {
            return;
        }

        $status = (int) $this->mark_status;
        if ($status !== MarkStatus::PRESENT->value) {
            $this->marks_obtained = null;
            $this->grace_marks = 0;
            $this->is_pass = null;
            return;
        }

        if ($this->marks_obtained === null || $this->marks_obtained === '') {
            $this->addError('marks_obtained', 'Enter marks when student is marked Present.');
            return;
        }

        $max = (float) $paper->max_marks;
        $raw = (float) $this->marks_obtained;
        $grace = (float) $this->grace_marks;

        if ($raw < 0) {
            $this->addError('marks_obtained', 'Marks cannot be less than 0.');
            return;
        }
        if ($raw > $max) {
            $maxStr = rtrim(rtrim(number_format($max, 2), '0'), '.');
            $this->addError('marks_obtained', "Marks cannot exceed the maximum of {$maxStr}.");
            return;
        }
        if ($grace < 0) {
            $this->addError('grace_marks', 'Grace marks cannot be negative.');
            return;
        }
        if (($raw + $grace) > $max) {
            $maxStr = rtrim(rtrim(number_format($max, 2), '0'), '.');
            $this->addError('grace_marks', "Total of marks and grace marks cannot exceed {$maxStr}.");
        }
    }

    public function computeIsPass(?EvalExamPaper $paper = null): ?int
    {
        $paper = $paper ?? $this->paper;
        if (!$paper || (int) $this->mark_status !== MarkStatus::PRESENT->value) {
            return null;
        }
        if ($this->marks_obtained === null || $this->marks_obtained === '') {
            return null;
        }
        if ($paper->pass_marks === null || $paper->pass_marks === '') {
            return null;
        }
        $effective = (float) $this->marks_obtained + (float) $this->grace_marks;
        return $effective >= (float) $paper->pass_marks ? 1 : 0;
    }

    public function getMarkStatusEnum(): MarkStatus
    {
        return MarkStatus::tryFrom((int) $this->mark_status) ?? MarkStatus::PENDING;
    }

    public function getPaper(): ActiveQuery
    {
        return $this->hasOne(EvalExamPaper::class, ['id' => 'paper_id']);
    }

    public function getStudent(): ActiveQuery
    {
        return $this->hasOne(StuMaster::class, ['stu_master_id' => 'student_id']);
    }

    public function getSection(): ActiveQuery
    {
        return $this->hasOne(Section::class, ['id' => 'section_id']);
    }

    public function getEnteredByUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'entered_by']);
    }

    public function getUpdatedByUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        $this->is_pass = $this->computeIsPass();
        if ($insert && empty($this->created_at)) {
            $this->created_at = date('Y-m-d H:i:s');
        }
        return true;
    }
}
