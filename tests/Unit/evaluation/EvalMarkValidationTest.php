<?php

declare(strict_types=1);

namespace tests\unit\evaluation;

use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\ExamType;
use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use app\modules\evaluation\models\EvalExamPaper;
use app\modules\evaluation\models\EvalMark;
use app\modules\evaluation\models\EvalMaster;
use Codeception\Test\Unit;
use Yii;

class EvalMarkValidationTest extends Unit
{
    private int $courseId = 0;
    private int $batchId = 0;
    private int $subjectId = 0;
    private int $studentId = 0;
    private int $examId = 0;
    private int $paperId = 0;

    protected function _before(): void
    {
        $this->cleanTables();
        $db = Yii::$app->db;
        $now = time();

        $db->createCommand()->insert('courses', [
            'name' => 'Val Test Course',
            'code' => 'VAL-C',
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
        $this->courseId = (int) $db->getLastInsertID();

        $db->createCommand()->insert('batches', [
            'course_id' => $this->courseId,
            'name' => 'Val Batch',
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
        $this->batchId = (int) $db->getLastInsertID();

        $db->createCommand()->insert('subjects', [
            'course_id' => $this->courseId,
            'name' => 'Mathematics',
            'code' => 'VAL-MATH',
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
        $this->subjectId = (int) $db->getLastInsertID();

        $db->createCommand()->insert('stu_master', [
            'stu_master_course_id' => $this->courseId,
            'stu_master_batch_id' => $this->batchId,
            'is_status' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
        $this->studentId = (int) $db->getLastInsertID();

        $exam = new EvalMaster([
            'title' => 'Validation Test Exam',
            'exam_type' => ExamType::UNIT_TEST->value,
            'course_id' => $this->courseId,
            'batch_id' => $this->batchId,
            'status' => ExamStatus::MARKS_ENTRY->value,
        ]);
        $exam->save(false);
        $this->examId = (int) $exam->id;

        $paper = new EvalExamPaper([
            'exam_id' => $this->examId,
            'subject_id' => $this->subjectId,
            'max_marks' => 100.00,
            'pass_marks' => 40.00,
            'counts_in_total' => 1,
            'entry_status' => PaperEntryStatus::PENDING->value,
        ]);
        $paper->save(false);
        $this->paperId = (int) $paper->id;
    }

    protected function _after(): void
    {
        $this->cleanTables();
    }

    private function cleanTables(): void
    {
        $db = Yii::$app->db;
        $db->createCommand()->delete('eval_results')->execute();
        $db->createCommand()->delete('eval_marks')->execute();
        $db->createCommand()->delete('eval_exam_papers')->execute();
        $db->createCommand()->delete('eval_master')->execute();
        $db->createCommand()->delete('stu_master')->execute();
        $db->createCommand()->delete('subjects')->execute();
        $db->createCommand()->delete('batches')->execute();
        $db->createCommand()->delete('courses')->execute();
    }

    public function testMarkValidationBoundariesAndStatusBehavior(): void
    {
        $paper = EvalExamPaper::findOne($this->paperId);

        // Above max rejected
        $mark = new EvalMark([
            'paper_id' => $this->paperId,
            'student_id' => $this->studentId,
            'mark_status' => MarkStatus::PRESENT->value,
            'marks_obtained' => 101,
        ]);
        $mark->populateRelation('paper', $paper);
        verify($mark->validate())->false();
        verify($mark->hasErrors('marks_obtained'))->true();

        // Negative rejected
        $mark->marks_obtained = -5;
        verify($mark->validate())->false();
        verify($mark->hasErrors('marks_obtained'))->true();

        // Present with null mark rejected (skipOnEmpty => false)
        $mark->marks_obtained = null;
        verify($mark->validate())->false();
        verify($mark->hasErrors('marks_obtained'))->true();

        // marks + grace > max rejected
        $mark->marks_obtained = 96;
        $mark->grace_marks = 5;
        verify($mark->validate())->false();
        verify($mark->hasErrors('grace_marks'))->true();

        // Valid failing mark
        $mark->marks_obtained = 39;
        $mark->grace_marks = 0;
        verify($mark->validate())->true();
        verify($mark->computeIsPass($paper))->equals(0);

        // Grace pushes to pass
        $mark->grace_marks = 1;
        verify($mark->validate())->true();
        verify($mark->computeIsPass($paper))->equals(1);

        // Non-present status clears marks & grace
        $mark->mark_status = MarkStatus::ABSENT->value;
        verify($mark->validate())->true();
        verify($mark->marks_obtained)->null();
        verify((float) $mark->grace_marks)->equals(0.0);
        verify($mark->computeIsPass($paper))->null();
    }

    public function testMaxMarksCannotBeReducedBelowExistingEnteredMarks(): void
    {
        $paper = EvalExamPaper::findOne($this->paperId);
        $mark = new EvalMark([
            'paper_id' => $this->paperId,
            'student_id' => $this->studentId,
            'mark_status' => MarkStatus::PRESENT->value,
            'marks_obtained' => 72.5,
            'grace_marks' => 0,
        ]);
        $mark->save(false);

        $paper->max_marks = 70;
        verify($paper->validate())->false();
        verify($paper->hasErrors('max_marks'))->true();

        $paper->max_marks = 75;
        verify($paper->validate())->true();
    }
}
