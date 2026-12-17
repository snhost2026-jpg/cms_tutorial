<?php

declare(strict_types=1);

namespace app\modules\evaluation\models;

use app\models\User;
use app\modules\course\models\Section;
use app\modules\evaluation\enums\ResultStatus;
use app\modules\student\models\StuMaster;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Published student exam summary (`eval_results`).
 *
 * @property int $id
 * @property int $exam_id
 * @property int $student_id
 * @property int|null $section_id
 * @property string|float|null $total_obtained
 * @property string|float|null $total_max
 * @property string|float|null $percentage
 * @property int $result_status
 * @property int|null $rank_in_section
 * @property int|null $rank_in_batch
 * @property int|null $computed_by
 * @property string|null $computed_at
 *
 * @property EvalMaster|null $exam
 * @property StuMaster|null $student
 * @property Section|null $section
 * @property User|null $computedByUser
 */
class EvalResult extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'eval_results';
    }

    public function rules(): array
    {
        return [
            [['exam_id', 'student_id', 'result_status'], 'required'],
            [['exam_id', 'student_id', 'section_id', 'result_status', 'rank_in_section', 'rank_in_batch', 'computed_by'], 'integer'],
            [['result_status'], 'in', 'range' => ResultStatus::values()],
            [['total_obtained', 'total_max', 'percentage'], 'number'],
        ];
    }

    public function getResultStatusEnum(): ResultStatus
    {
        return ResultStatus::tryFrom((int) $this->result_status) ?? ResultStatus::PENDING;
    }

    public function getExam(): ActiveQuery
    {
        return $this->hasOne(EvalMaster::class, ['id' => 'exam_id']);
    }

    public function getStudent(): ActiveQuery
    {
        return $this->hasOne(StuMaster::class, ['stu_master_id' => 'student_id']);
    }

    public function getSection(): ActiveQuery
    {
        return $this->hasOne(Section::class, ['id' => 'section_id']);
    }

    public function getComputedByUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'computed_by']);
    }
}
