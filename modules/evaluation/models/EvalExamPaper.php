<?php

declare(strict_types=1);

namespace app\modules\evaluation\models;

use app\models\User;
use app\modules\course\models\Subject;
use app\modules\employee\models\Employee;
use app\modules\employee\models\EmployeeInfo;
use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Exam subject paper (`eval_exam_papers`).
 *
 * @property int $id
 * @property int $exam_id
 * @property int $subject_id
 * @property string|null $exam_date
 * @property string|null $start_time
 * @property string|null $end_time
 * @property string|float $max_marks
 * @property string|float|null $pass_marks
 * @property int $counts_in_total
 * @property int $entry_status
 * @property int|null $assigned_teacher_id
 * @property int|null $assigned_by
 * @property string|null $assigned_at
 * @property string|null $remark
 * @property int|null $verified_by
 * @property string|null $verified_at
 * @property int|null $created_by
 * @property string $created_at
 * @property string|null $updated_at
 *
 * @property EvalMaster|null $exam
 * @property Subject|null $subject
 * @property EvalMark[] $marks
 * @property User|null $assignedTeacher
 * @property User|null $verifiedByUser
 * @property Employee|null $assignedEmployee
 */
class EvalExamPaper extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'eval_exam_papers';
    }

    public function rules(): array
    {
        return [
            [['exam_date', 'start_time', 'end_time', 'pass_marks', 'assigned_teacher_id', 'remark'], 'trim'],
            [['exam_date', 'start_time', 'end_time', 'pass_marks', 'assigned_teacher_id', 'remark'], 'default', 'value' => null],
            [['counts_in_total'], 'default', 'value' => 1],
            [['entry_status'], 'default', 'value' => PaperEntryStatus::PENDING->value],
            [['exam_id', 'subject_id', 'max_marks'], 'required'],
            [['exam_id', 'subject_id', 'counts_in_total', 'entry_status', 'assigned_teacher_id', 'assigned_by', 'verified_by', 'created_by'], 'integer'],
            [['max_marks'], 'number', 'min' => 0.01, 'max' => 9999.99],
            [['pass_marks'], 'number', 'min' => 0, 'max' => 9999.99],
            [['pass_marks'], 'validatePassMarks'],
            [['max_marks'], 'validateMaxMarksDecrease'],
            [['counts_in_total'], 'in', 'range' => [0, 1]],
            [['entry_status'], 'in', 'range' => PaperEntryStatus::values()],
            [['exam_date'], 'date', 'format' => 'php:Y-m-d'],
            [['start_time', 'end_time'], 'match', 'pattern' => '/^\d{2}:\d{2}(:\d{2})?$/', 'message' => 'Enter time in HH:MM format.'],
            [['end_time'], 'validateTimeRange'],
            [['remark'], 'string', 'max' => 255],
            [['exam_id'], 'exist', 'targetClass' => EvalMaster::class, 'targetAttribute' => ['exam_id' => 'id']],
            [['subject_id'], 'exist', 'targetClass' => Subject::class, 'targetAttribute' => ['subject_id' => 'id']],
            [['subject_id'], 'validateSubjectBelongsToExamCourse'],
            [
                ['subject_id'],
                'unique',
                'targetAttribute' => ['exam_id', 'subject_id'],
                'message' => 'This subject has already been added to the exam.',
            ],
            [['assigned_teacher_id'], 'validateAssignedTeacherIsTeachingStaff'],
        ];
    }

    public function validatePassMarks(): void
    {
        if ($this->pass_marks !== null && $this->pass_marks !== '' && (float) $this->pass_marks > (float) $this->max_marks) {
            $this->addError('pass_marks', 'Pass marks cannot be higher than maximum marks.');
        }
    }

    /**
     * Block lowering max_marks if any entered present mark (or mark + grace) already exceeds the new maximum.
     */
    public function validateMaxMarksDecrease(): void
    {
        if ($this->isNewRecord || !$this->id || !$this->hasErrors() === false) {
            // Even if other fields have errors, check existing marks when max_marks is set
        }
        if ($this->isNewRecord || !$this->id || !is_numeric($this->max_marks)) {
            return;
        }

        $row = EvalMark::find()
            ->select([
                'max_raw' => 'MAX(marks_obtained)',
                'max_eff' => 'MAX(COALESCE(marks_obtained, 0) + grace_marks)',
            ])
            ->where(['paper_id' => (int) $this->id, 'mark_status' => MarkStatus::PRESENT->value])
            ->andWhere(['not', ['marks_obtained' => null]])
            ->asArray()
            ->one();

        $highest = max((float) ($row['max_raw'] ?? 0), (float) ($row['max_eff'] ?? 0));
        if ($highest > 0 && (float) $this->max_marks < $highest) {
            $formatted = rtrim(rtrim(number_format($highest, 2), '0'), '.');
            $this->addError(
                'max_marks',
                "Cannot reduce maximum marks below {$formatted} because marks up to {$formatted} have already been entered."
            );
        }
    }

    public function validateTimeRange(): void
    {
        if (!empty($this->start_time) && !empty($this->end_time) && $this->end_time <= $this->start_time) {
            $this->addError('end_time', 'End time must be after start time.');
        }
    }

    public function validateSubjectBelongsToExamCourse(): void
    {
        if (!$this->exam_id || !$this->subject_id) {
            return;
        }
        $exam = EvalMaster::findOne((int) $this->exam_id);
        $subject = Subject::findOne((int) $this->subject_id);
        if ($exam && $subject && $subject->course_id !== null && (int) $subject->course_id !== (int) $exam->course_id) {
            $this->addError('subject_id', 'The selected subject does not belong to the exam course.');
        }
    }

    public function validateAssignedTeacherIsTeachingStaff(): void
    {
        if ($this->assigned_teacher_id === null || $this->assigned_teacher_id === '') {
            return;
        }
        $uid = (int) $this->assigned_teacher_id;
        $exists = Employee::find()
            ->alias('e')
            ->innerJoinWith('info i')
            ->where([
                'e.emp_master_user_id' => $uid,
                'e.is_status' => Employee::STATUS_ACTIVE,
                'i.employee_type' => EmployeeInfo::TYPE_TEACHING,
            ])
            ->exists();
        if (!$exists) {
            $this->addError('assigned_teacher_id', 'Assigned teacher must be an active teaching staff user.');
        }
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'exam_id' => 'Exam',
            'subject_id' => 'Subject',
            'exam_date' => 'Exam Date',
            'start_time' => 'Start Time',
            'end_time' => 'End Time',
            'max_marks' => 'Maximum Marks',
            'pass_marks' => 'Pass Marks (Optional)',
            'counts_in_total' => 'Counts in Total',
            'entry_status' => 'Entry Status',
            'assigned_teacher_id' => 'Assigned Teacher Override',
            'remark' => 'Admin Remark',
        ];
    }

    public function getEntryStatusEnum(): PaperEntryStatus
    {
        return PaperEntryStatus::tryFrom((int) $this->entry_status) ?? PaperEntryStatus::PENDING;
    }

    public function getExam(): ActiveQuery
    {
        return $this->hasOne(EvalMaster::class, ['id' => 'exam_id']);
    }

    public function getSubject(): ActiveQuery
    {
        return $this->hasOne(Subject::class, ['id' => 'subject_id']);
    }

    public function getMarks(): ActiveQuery
    {
        return $this->hasMany(EvalMark::class, ['paper_id' => 'id']);
    }

    public function getAssignedTeacher(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'assigned_teacher_id']);
    }

    public function getAssignedEmployee(): ActiveQuery
    {
        return $this->hasOne(Employee::class, ['emp_master_user_id' => 'assigned_teacher_id']);
    }

    public function getVerifiedByUser(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'verified_by']);
    }

    /**
     * @return array{entered:int, pending:int, total:int}
     */
    public function getMarkProgressCounts(?array $allowedSectionIds = null): array
    {
        $query = EvalMark::find()->where(['paper_id' => (int) $this->id]);
        if (is_array($allowedSectionIds)) {
            if (empty($allowedSectionIds)) {
                return ['entered' => 0, 'pending' => 0, 'total' => 0];
            }
            $query->andWhere(['section_id' => $allowedSectionIds]);
        }

        $row = $query->select([
            'total_cnt' => 'COUNT(*)',
            'entered_cnt' => 'SUM(CASE WHEN mark_status <> ' . MarkStatus::PENDING->value . ' THEN 1 ELSE 0 END)',
        ])->asArray()->one();

        $total = (int) ($row['total_cnt'] ?? 0);
        $entered = (int) ($row['entered_cnt'] ?? 0);

        return [
            'entered' => $entered,
            'pending' => max(0, $total - $entered),
            'total' => $total,
        ];
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        $now = date('Y-m-d H:i:s');
        if ($insert) {
            if (empty($this->created_at)) {
                $this->created_at = $now;
            }
            if ($this->created_by === null && \Yii::$app->has('user', true) && !\Yii::$app->user->isGuest) {
                $this->created_by = (int) \Yii::$app->user->id;
            }
        } else {
            $this->updated_at = $now;
        }
        return true;
    }
}
