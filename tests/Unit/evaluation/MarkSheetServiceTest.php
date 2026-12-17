<?php

declare(strict_types=1);

namespace tests\unit\evaluation;

use app\modules\employee\models\Employee;
use app\modules\employee\models\EmployeeInfo;
use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\ExamType;
use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use app\modules\evaluation\enums\ResultStatus;
use app\modules\evaluation\models\EvalExamPaper;
use app\modules\evaluation\models\EvalMark;
use app\modules\evaluation\models\EvalMaster;
use app\modules\evaluation\models\EvalResult;
use app\modules\evaluation\services\MarkSheetService;
use app\modules\evaluation\services\ResultCalculationService;
use app\modules\student\models\StuMaster;
use Codeception\Test\Unit;
use DomainException;
use Yii;

class MarkSheetServiceTest extends Unit
{
    private int $adminUserId = 0;
    private int $teacherUserId = 0;
    private int $courseId = 0;
    private int $batchId = 0;
    private int $sec1Id = 0;
    private int $sec2Id = 0;
    private int $subId = 0;
    private int $stu1Id = 0;
    private int $stu2Id = 0;

    protected function _before(): void
    {
        if (!Yii::$app->has('authManager')) {
            Yii::$app->set('authManager', new \yii\rbac\DbManager());
        }
        $this->cleanTables();
        $db = Yii::$app->db;
        $now = time();

        $db->createCommand()->insert('user', [
            'username' => 'ms_admin',
            'auth_key' => 'k1',
            'password_hash' => '$2y$10$abcdefghijklmnopqrstuv',
            'email' => 'ms_admin@test.local',
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
        $this->adminUserId = (int) $db->getLastInsertID();
        $db->createCommand()->insert('auth_assignment', ['item_name' => 'SuperAdmin', 'user_id' => (string) $this->adminUserId, 'created_at' => $now])->execute();

        $db->createCommand()->insert('user', [
            'username' => 'ms_teacher',
            'auth_key' => 'k2',
            'password_hash' => '$2y$10$abcdefghijklmnopqrstuv',
            'email' => 'ms_teacher@test.local',
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
        $this->teacherUserId = (int) $db->getLastInsertID();
        $db->createCommand()->insert('auth_assignment', ['item_name' => 'employee', 'user_id' => (string) $this->teacherUserId, 'created_at' => $now])->execute();

        $db->createCommand()->insert('emp_info', ['employee_code' => 'MS-T1', 'employee_type' => EmployeeInfo::TYPE_TEACHING, 'emp_first_name' => 'Teacher'])->execute();
        $infoId = (int) $db->getLastInsertID();
        $db->createCommand()->insert('emp_master', ['emp_master_emp_info_id' => $infoId, 'emp_master_user_id' => $this->teacherUserId, 'is_status' => Employee::STATUS_ACTIVE, 'created_at' => $now, 'updated_at' => $now])->execute();
        $empId = (int) $db->getLastInsertID();

        $db->createCommand()->insert('courses', ['name' => 'MS Course', 'code' => 'MSC', 'created_at' => $now, 'updated_at' => $now])->execute();
        $this->courseId = (int) $db->getLastInsertID();
        $db->createCommand()->insert('batches', ['course_id' => $this->courseId, 'name' => 'MS Batch', 'created_at' => $now, 'updated_at' => $now])->execute();
        $this->batchId = (int) $db->getLastInsertID();

        $db->createCommand()->insert('sections', ['course_id' => $this->courseId, 'batch_id' => $this->batchId, 'name' => 'A', 'created_at' => $now, 'updated_at' => $now])->execute();
        $this->sec1Id = (int) $db->getLastInsertID();
        $db->createCommand()->insert('sections', ['course_id' => $this->courseId, 'batch_id' => $this->batchId, 'name' => 'B', 'created_at' => $now, 'updated_at' => $now])->execute();
        $this->sec2Id = (int) $db->getLastInsertID();

        $db->createCommand()->insert('subjects', ['course_id' => $this->courseId, 'name' => 'Chem', 'code' => 'CHM', 'created_at' => $now, 'updated_at' => $now])->execute();
        $this->subId = (int) $db->getLastInsertID();

        foreach ([$this->sec1Id, $this->sec2Id] as $sid) {
            $db->createCommand()->insert('subject_assign', [
                'subject_code' => 'CHM',
                'course_id' => $this->courseId,
                'Batch_id' => $this->batchId,
                'section_id' => $sid,
                'employ_master_id' => $empId,
                'created_at' => $now,
                'updated_at' => $now,
            ])->execute();
        }

        $db->createCommand()->insert('stu_master', ['stu_master_course_id' => $this->courseId, 'stu_master_batch_id' => $this->batchId, 'stu_master_section_id' => $this->sec1Id, 'is_status' => StuMaster::STATUS_ACTIVE, 'created_at' => $now, 'updated_at' => $now])->execute();
        $this->stu1Id = (int) $db->getLastInsertID();
        $db->createCommand()->insert('stu_master', ['stu_master_course_id' => $this->courseId, 'stu_master_batch_id' => $this->batchId, 'stu_master_section_id' => $this->sec1Id, 'is_status' => StuMaster::STATUS_ACTIVE, 'created_at' => $now, 'updated_at' => $now])->execute();
        $this->stu2Id = (int) $db->getLastInsertID();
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
        $db->createCommand()->delete('subject_assign')->execute();
        $db->createCommand()->delete('subjects')->execute();
        $db->createCommand()->delete('sections')->execute();
        $db->createCommand()->delete('batches')->execute();
        $db->createCommand()->delete('courses')->execute();
        $db->createCommand()->delete('emp_info')->execute();
        $db->createCommand()->delete('emp_master')->execute();
        $db->createCommand()->delete('auth_assignment')->execute();
        $db->createCommand()->delete('user')->execute();
    }

    public function testGenerateMarkSheetIsRerunSafeAndPreservesSectionAndMarks(): void
    {
        $exam = new EvalMaster([
            'title' => 'Lifecycle Exam',
            'exam_type' => ExamType::FINAL->value,
            'course_id' => $this->courseId,
            'batch_id' => $this->batchId,
            'status' => ExamStatus::DRAFT->value,
        ]);
        $exam->save(false);

        // Generating without papers fails cleanly
        $noPaperErr = false;
        try {
            MarkSheetService::generateMarkSheet($exam, $this->adminUserId);
        } catch (DomainException $e) {
            $noPaperErr = true;
        }
        verify($noPaperErr)->true();

        $paper = new EvalExamPaper([
            'exam_id' => (int) $exam->id,
            'subject_id' => $this->subId,
            'max_marks' => 100,
            'pass_marks' => 40,
            'entry_status' => PaperEntryStatus::PENDING->value,
        ]);
        $paper->save(false);

        $first = MarkSheetService::generateMarkSheet($exam, $this->adminUserId);
        verify($first['created'])->equals(2);
        verify($first['students'])->equals(2);
        $exam->refresh();
        verify((int) $exam->status)->equals(ExamStatus::MARKS_ENTRY->value);

        // Save mark for stu1
        $m1 = EvalMark::findOne(['paper_id' => $paper->id, 'student_id' => $this->stu1Id]);
        $m2 = EvalMark::findOne(['paper_id' => $paper->id, 'student_id' => $this->stu2Id]);
        $saveRes = MarkSheetService::saveBatch($paper, [
            ['id' => $m1->id, 'mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 84, 'remarks' => 'Good'],
        ], $this->teacherUserId);
        verify($saveRes['ok'])->true();

        // Student 1 moves to Section B, and a late student stu3 is admitted
        Yii::$app->db->createCommand()->update('stu_master', ['stu_master_section_id' => $this->sec2Id], ['stu_master_id' => $this->stu1Id])->execute();
        Yii::$app->db->createCommand()->insert('stu_master', [
            'stu_master_course_id' => $this->courseId,
            'stu_master_batch_id' => $this->batchId,
            'stu_master_section_id' => $this->sec2Id,
            'is_status' => StuMaster::STATUS_ACTIVE,
            'created_at' => time(),
            'updated_at' => time(),
        ])->execute();
        $stu3Id = (int) Yii::$app->db->getLastInsertID();

        // Re-running generateMarkSheet adds only stu3, keeps stu1's 84 and original sec1Id!
        $second = MarkSheetService::generateMarkSheet($exam, $this->adminUserId);
        verify($second['created'])->equals(1);
        $m1->refresh();
        verify((float) $m1->marks_obtained)->equals(84.0);
        verify((int) $m1->section_id)->equals($this->sec1Id);

        $m3 = EvalMark::findOne(['paper_id' => $paper->id, 'student_id' => $stu3Id]);
        verify($m3)->notNull();
        verify((int) $m3->mark_status)->equals(MarkStatus::PENDING->value);

        // Cannot submit while m2 and m3 are pending
        $submitErr = false;
        try {
            MarkSheetService::submitForVerification($paper, $this->teacherUserId);
        } catch (DomainException $e) {
            $submitErr = true;
        }
        verify($submitErr)->true();

        // Complete m2 and m3
        MarkSheetService::saveBatch($paper, [
            ['id' => $m2->id, 'mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 84],
            ['id' => $m3->id, 'mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 30],
        ], $this->teacherUserId);

        // Submit -> ENTERED
        MarkSheetService::submitForVerification($paper, $this->teacherUserId);
        $paper->refresh();
        verify((int) $paper->entry_status)->equals(PaperEntryStatus::ENTERED->value);

        // Send back -> resets to PENDING with remark
        MarkSheetService::sendBackPaper($paper, $this->adminUserId, 'Recheck student 3');
        $paper->refresh();
        verify((int) $paper->entry_status)->equals(PaperEntryStatus::PENDING->value);
        verify($paper->remark)->equals('Recheck student 3');

        // Re-submit & verify -> exam moves to VERIFIED
        MarkSheetService::submitForVerification($paper, $this->teacherUserId);
        $paper->refresh();
        MarkSheetService::verifyPaper($paper, $this->adminUserId);
        $paper->refresh();
        $exam->refresh();
        verify((int) $paper->entry_status)->equals(PaperEntryStatus::VERIFIED->value);
        verify((int) $exam->status)->equals(ExamStatus::VERIFIED->value);

        // Publish -> writes eval_results with tie rank 1, 1, 3
        $summary = ResultCalculationService::publishExam($exam, $this->adminUserId);
        verify($summary['total'])->equals(3);
        verify($summary['pass'])->equals(2);
        verify($summary['fail'])->equals(1);

        $r1 = EvalResult::findOne(['exam_id' => $exam->id, 'student_id' => $this->stu1Id]);
        $r2 = EvalResult::findOne(['exam_id' => $exam->id, 'student_id' => $this->stu2Id]);
        $r3 = EvalResult::findOne(['exam_id' => $exam->id, 'student_id' => $stu3Id]);
        verify((int) $r1->rank_in_batch)->equals(1);
        verify((int) $r2->rank_in_batch)->equals(1);
        verify((int) $r3->rank_in_batch)->equals(3);
        verify((int) $r3->result_status)->equals(ResultStatus::FAIL->value);

        // Lock & unlock with required reason
        $exam->refresh();
        MarkSheetService::lockExam($exam, $this->adminUserId);
        $exam->refresh();
        verify((int) $exam->status)->equals(ExamStatus::LOCKED->value);

        MarkSheetService::unlockExam($exam, $this->adminUserId, 'Board moderation update');
        $exam->refresh();
        verify((int) $exam->status)->equals(ExamStatus::PUBLISHED->value);
        verify($exam->unlock_reason)->equals('Board moderation update');
    }
}
