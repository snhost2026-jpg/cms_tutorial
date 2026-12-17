<?php

declare(strict_types=1);

namespace tests\unit\evaluation;

use app\modules\employee\models\Employee;
use app\modules\employee\models\EmployeeInfo;
use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\ExamType;
use app\modules\evaluation\enums\PaperEntryStatus;
use app\modules\evaluation\models\EvalExamPaper;
use app\modules\evaluation\models\EvalMaster;
use app\modules\evaluation\services\EvaluationPermissionService;
use app\modules\evaluation\services\MarkSheetService;
use Codeception\Test\Unit;
use DomainException;
use Yii;

class EvaluationPermissionServiceTest extends Unit
{
    private int $adminUserId = 0;
    private int $teachingAUserId = 0;
    private int $teachingBUserId = 0;
    private int $nonTeachingUserId = 0;
    private int $sectionAId = 0;
    private int $sectionBId = 0;
    private int $paperId = 0;

    protected function _before(): void
    {
        if (!Yii::$app->has('authManager')) {
            Yii::$app->set('authManager', new \yii\rbac\DbManager());
        }
        $this->cleanTables();
        $db = Yii::$app->db;
        $now = time();

        $this->adminUserId = $this->createUser('perm_admin', 'SuperAdmin');
        $this->teachingAUserId = $this->createUser('perm_teach_a', 'employee');
        $this->teachingBUserId = $this->createUser('perm_teach_b', 'employee');
        $this->nonTeachingUserId = $this->createUser('perm_nonteach', 'employee');

        $empAId = $this->createEmployee($this->teachingAUserId, 'T-A', EmployeeInfo::TYPE_TEACHING);
        $this->createEmployee($this->teachingBUserId, 'T-B', EmployeeInfo::TYPE_TEACHING);
        $empNtId = $this->createEmployee($this->nonTeachingUserId, 'NT-1', EmployeeInfo::TYPE_NON_TEACHING);

        $db->createCommand()->insert('courses', ['name' => 'Perm Course', 'code' => 'PRM', 'created_at' => $now, 'updated_at' => $now])->execute();
        $courseId = (int) $db->getLastInsertID();
        $db->createCommand()->insert('batches', ['course_id' => $courseId, 'name' => 'Batch 1', 'created_at' => $now, 'updated_at' => $now])->execute();
        $batchId = (int) $db->getLastInsertID();

        $db->createCommand()->insert('sections', ['course_id' => $courseId, 'batch_id' => $batchId, 'name' => 'Sec A', 'created_at' => $now, 'updated_at' => $now])->execute();
        $this->sectionAId = (int) $db->getLastInsertID();
        $db->createCommand()->insert('sections', ['course_id' => $courseId, 'batch_id' => $batchId, 'name' => 'Sec B', 'created_at' => $now, 'updated_at' => $now])->execute();
        $this->sectionBId = (int) $db->getLastInsertID();

        $db->createCommand()->insert('subjects', ['course_id' => $courseId, 'name' => 'Physics', 'code' => 'PHY101', 'created_at' => $now, 'updated_at' => $now])->execute();
        $subjectId = (int) $db->getLastInsertID();

        // Map teachingA ONLY to Sec A; also map nonTeachingUser to Sec B to confirm teaching_staff gate still blocks them
        $db->createCommand()->insert('subject_assign', [
            'subject_code' => 'PHY101',
            'course_id' => $courseId,
            'Batch_id' => $batchId,
            'section_id' => $this->sectionAId,
            'employ_master_id' => $empAId,
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
        $db->createCommand()->insert('subject_assign', [
            'subject_code' => 'PHY101',
            'course_id' => $courseId,
            'Batch_id' => $batchId,
            'section_id' => $this->sectionBId,
            'employ_master_id' => $empNtId,
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();

        $exam = new EvalMaster([
            'title' => 'Permission Test Exam',
            'exam_type' => ExamType::TERM->value,
            'course_id' => $courseId,
            'batch_id' => $batchId,
            'status' => ExamStatus::MARKS_ENTRY->value,
        ]);
        $exam->save(false);

        $paper = new EvalExamPaper([
            'exam_id' => (int) $exam->id,
            'subject_id' => $subjectId,
            'max_marks' => 100,
            'pass_marks' => 35,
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

    private function createUser(string $username, string $roleName): int
    {
        $db = Yii::$app->db;
        $now = time();
        $db->createCommand()->insert('user', [
            'username' => $username,
            'auth_key' => 'key_' . $username,
            'password_hash' => '$2y$10$abcdefghijklmnopqrstuv',
            'email' => $username . '@test.local',
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
        $uid = (int) $db->getLastInsertID();
        $db->createCommand()->insert('auth_assignment', [
            'item_name' => $roleName,
            'user_id' => (string) $uid,
            'created_at' => $now,
        ])->execute();
        return $uid;
    }

    private function createEmployee(int $userId, string $code, string $type): int
    {
        $db = Yii::$app->db;
        $now = time();
        $db->createCommand()->insert('emp_info', [
            'employee_code' => $code,
            'employee_type' => $type,
            'emp_first_name' => $code,
        ])->execute();
        $infoId = (int) $db->getLastInsertID();
        $db->createCommand()->insert('emp_master', [
            'emp_master_emp_info_id' => $infoId,
            'emp_master_user_id' => $userId,
            'is_status' => Employee::STATUS_ACTIVE,
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
        return (int) $db->getLastInsertID();
    }

    public function testDefaultSectionScopingNonTeachingExclusionAndReassignmentOverride(): void
    {
        $paper = EvalExamPaper::find()->with('exam')->where(['id' => $this->paperId])->one();

        // Default mapped teaching staff A sees ONLY Sec A
        verify(EvaluationPermissionService::isAdmin($this->adminUserId))->true();
        verify(EvaluationPermissionService::canViewPaper($paper, $this->teachingAUserId))->true();
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->teachingAUserId, $this->sectionAId))->true();
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->teachingAUserId, $this->sectionBId))->false();

        // Teaching staff B (not mapped yet) has zero access
        verify(EvaluationPermissionService::canViewPaper($paper, $this->teachingBUserId))->false();
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->teachingBUserId, $this->sectionAId))->false();

        // Non-teaching employee is strictly excluded even when linked in subject_assign
        verify(EvaluationPermissionService::isTeachingStaff($this->nonTeachingUserId))->false();
        verify(EvaluationPermissionService::canViewPaper($paper, $this->nonTeachingUserId))->false();
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->nonTeachingUserId, $this->sectionBId))->false();

        // Cannot reassign to non-teaching user
        $caught = false;
        try {
            MarkSheetService::reassignPapers([$this->paperId], $this->nonTeachingUserId, $this->adminUserId);
        } catch (DomainException $e) {
            $caught = true;
        }
        verify($caught)->true();

        // Reassign override to teachingB: teachingB gains full paper access, teachingA loses access immediately
        MarkSheetService::reassignPapers([$this->paperId], $this->teachingBUserId, $this->adminUserId);
        $paper = EvalExamPaper::find()->with('exam')->where(['id' => $this->paperId])->one();

        verify(EvaluationPermissionService::canViewPaper($paper, $this->teachingBUserId))->true();
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->teachingBUserId, $this->sectionAId))->true();
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->teachingBUserId, $this->sectionBId))->true();
        verify(EvaluationPermissionService::canViewPaper($paper, $this->teachingAUserId))->false();
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->teachingAUserId, $this->sectionAId))->false();

        // Admin always retains edit access during MARKS_ENTRY / ENTERED / VERIFIED
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->adminUserId))->true();

        // Submitted paper blocks teacher editing but allows admin editing
        $paper->entry_status = PaperEntryStatus::ENTERED->value;
        $paper->save(false);
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->teachingBUserId))->false();
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->adminUserId))->true();

        // Locked exam blocks everyone including admin
        $exam = $paper->exam;
        $exam->status = ExamStatus::LOCKED->value;
        $exam->save(false);
        $paper->populateRelation('exam', $exam);
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->adminUserId))->false();
        verify(EvaluationPermissionService::canEnterMarks($paper, $this->teachingBUserId))->false();
    }
}
