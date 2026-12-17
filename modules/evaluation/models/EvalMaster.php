<?php

declare(strict_types=1);

namespace app\modules\evaluation\models;

use app\models\User;
use app\modules\course\models\Batch;
use app\modules\course\models\Course;
use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\ExamType;
use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use Yii;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * Exam event (`eval_master`).
 *
 * @property int $id
 * @property string $title
 * @property int $exam_type
 * @property int $course_id
 * @property int $batch_id
 * @property string|null $start_date
 * @property string|null $end_date
 * @property int $status
 * @property string|null $published_at
 * @property int|null $published_by
 * @property string|null $remarks
 * @property string|null $unlock_reason
 * @property int|null $created_by
 * @property string $created_at
 * @property int|null $updated_by
 * @property string|null $updated_at
 *
 * @property Course|null $course
 * @property Batch|null $batch
 * @property EvalExamPaper[] $papers
 * @property EvalResult[] $results
 * @property User|null $creator
 * @property User|null $updater
 * @property User|null $publisher
 */
class EvalMaster extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'eval_master';
    }

    public function rules(): array
    {
        return [
            [['title', 'remarks', 'unlock_reason', 'start_date', 'end_date'], 'trim'],
            [['remarks', 'unlock_reason', 'start_date', 'end_date', 'published_at', 'published_by'], 'default', 'value' => null],
            [['title', 'exam_type', 'course_id', 'batch_id'], 'required'],
            [['exam_type', 'course_id', 'batch_id', 'status', 'published_by', 'created_by', 'updated_by'], 'integer'],
            [['title'], 'string', 'max' => 150],
            [['remarks', 'unlock_reason'], 'string', 'max' => 255],
            [['start_date', 'end_date'], 'date', 'format' => 'php:Y-m-d'],
            [['end_date'], 'validateDateRange'],
            [['exam_type'], 'in', 'range' => ExamType::values()],
            [['exam_type'], 'default', 'value' => ExamType::TERM->value],
            [['status'], 'in', 'range' => ExamStatus::values()],
            [['status'], 'default', 'value' => ExamStatus::DRAFT->value],
            [['course_id'], 'exist', 'targetClass' => Course::class, 'targetAttribute' => ['course_id' => 'id']],
            [['batch_id'], 'exist', 'targetClass' => Batch::class, 'targetAttribute' => ['batch_id' => 'id']],
            [['batch_id'], 'validateBatchCourse'],
        ];
    }

    public function validateDateRange(): void
    {
        if (!empty($this->start_date) && !empty($this->end_date) && $this->end_date < $this->start_date) {
            $this->addError('end_date', 'End date must be on or after the start date.');
        }
    }

    public function validateBatchCourse(): void
    {
        if ($this->course_id && $this->batch_id) {
            $batch = Batch::findOne((int) $this->batch_id);
            if ($batch === null || (int) $batch->course_id !== (int) $this->course_id) {
                $this->addError('batch_id', 'The selected batch does not belong to the chosen course.');
            }
        }
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Exam Title',
            'exam_type' => 'Exam Type',
            'course_id' => 'Course',
            'batch_id' => 'Batch',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'status' => 'Lifecycle Status',
            'published_at' => 'Published At',
            'published_by' => 'Published By',
            'remarks' => 'Remarks',
            'unlock_reason' => 'Unlock Reason',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_by' => 'Updated By',
            'updated_at' => 'Updated At',
        ];
    }

    public function getStatusEnum(): ExamStatus
    {
        return ExamStatus::tryFrom((int) $this->status) ?? ExamStatus::DRAFT;
    }

    public function getExamTypeEnum(): ExamType
    {
        return ExamType::tryFrom((int) $this->exam_type) ?? ExamType::TERM;
    }

    public function isDraft(): bool
    {
        return (int) $this->status === ExamStatus::DRAFT->value;
    }

    public function isMarksEntry(): bool
    {
        return (int) $this->status === ExamStatus::MARKS_ENTRY->value;
    }

    public function isVerified(): bool
    {
        return (int) $this->status === ExamStatus::VERIFIED->value;
    }

    public function isPublished(): bool
    {
        return (int) $this->status === ExamStatus::PUBLISHED->value;
    }

    public function isLocked(): bool
    {
        return (int) $this->status === ExamStatus::LOCKED->value;
    }

    public function getCourse(): ActiveQuery
    {
        return $this->hasOne(Course::class, ['id' => 'course_id']);
    }

    public function getBatch(): ActiveQuery
    {
        return $this->hasOne(Batch::class, ['id' => 'batch_id']);
    }

    public function getPapers(): ActiveQuery
    {
        return $this->hasMany(EvalExamPaper::class, ['exam_id' => 'id'])
            ->orderBy(['exam_date' => SORT_ASC, 'start_time' => SORT_ASC, 'id' => SORT_ASC]);
    }

    public function getResults(): ActiveQuery
    {
        return $this->hasMany(EvalResult::class, ['exam_id' => 'id']);
    }

    public function getCreator(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    public function getUpdater(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'updated_by']);
    }

    public function getPublisher(): ActiveQuery
    {
        return $this->hasOne(User::class, ['id' => 'published_by']);
    }

    /**
     * Computes paper & mark-entry progress summary for this exam.
     *
     * @return array{
     *   total_papers:int, verified_papers:int, entered_papers:int, pending_papers:int,
     *   all_verified:bool, total_marks:int, entered_marks:int, pending_marks:int
     * }
     */
    public function getProgressSummary(): array
    {
        $papers = EvalExamPaper::find()
            ->select(['id', 'entry_status'])
            ->where(['exam_id' => $this->id])
            ->asArray()
            ->all();

        $totalPapers = count($papers);
        $verified = 0;
        $entered = 0;
        $pending = 0;
        $paperIds = [];
        foreach ($papers as $p) {
            $paperIds[] = (int) $p['id'];
            $st = (int) $p['entry_status'];
            if ($st === PaperEntryStatus::VERIFIED->value) {
                $verified++;
            } elseif ($st === PaperEntryStatus::ENTERED->value) {
                $entered++;
            } else {
                $pending++;
            }
        }

        $totalMarks = 0;
        $enteredMarks = 0;
        if (!empty($paperIds)) {
            $counts = EvalMark::find()
                ->select([
                    'total_cnt' => 'COUNT(*)',
                    'entered_cnt' => 'SUM(CASE WHEN mark_status <> ' . MarkStatus::PENDING->value . ' THEN 1 ELSE 0 END)',
                ])
                ->where(['paper_id' => $paperIds])
                ->asArray()
                ->one();
            $totalMarks = (int) ($counts['total_cnt'] ?? 0);
            $enteredMarks = (int) ($counts['entered_cnt'] ?? 0);
        }

        return [
            'total_papers' => $totalPapers,
            'verified_papers' => $verified,
            'entered_papers' => $entered,
            'pending_papers' => $pending,
            'all_verified' => $totalPapers > 0 && $verified === $totalPapers,
            'total_marks' => $totalMarks,
            'entered_marks' => $enteredMarks,
            'pending_marks' => max(0, $totalMarks - $enteredMarks),
        ];
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        $now = date('Y-m-d H:i:s');
        $uid = (Yii::$app->has('user', true) && !Yii::$app->user->isGuest) ? (int) Yii::$app->user->id : null;
        if ($insert) {
            if (empty($this->created_at)) {
                $this->created_at = $now;
            }
            if ($this->created_by === null) {
                $this->created_by = $uid;
            }
        } else {
            $this->updated_at = $now;
            if ($this->updated_by === null && $uid !== null) {
                $this->updated_by = $uid;
            }
        }
        return true;
    }
}
