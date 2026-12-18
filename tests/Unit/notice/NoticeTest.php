<?php

declare(strict_types=1);

namespace tests\unit\notice;

use app\modules\employee\models\Employee;
use app\modules\employee\models\EmployeeInfo;
use app\modules\notice\models\Notice;
use app\modules\notice\models\NoticeSearch;
use app\modules\student\models\StuMaster;
use Codeception\Test\Unit;
use Yii;

class NoticeTest extends Unit
{
    private int $adminId = 0;
    private int $permittedEmpUserId = 0;
    private int $regularEmpUserId = 0;
    private int $studentUserId = 0;

    protected function _before(): void
    {
        if (!Yii::$app->has('authManager')) {
            Yii::$app->set('authManager', new \yii\rbac\DbManager());
        }
        $this->cleanTables();

        $this->adminId = $this->createUser('n_admin', 'SuperAdmin');
        $this->permittedEmpUserId = $this->createUser('n_emp_perm', 'employee');
        $this->regularEmpUserId = $this->createUser('n_emp_reg', 'employee');
        $this->studentUserId = $this->createUser('n_stu', 'Student');

        $this->createEmployee($this->permittedEmpUserId, 'NE-1', 'Permitted', 'Staff');
        $this->createEmployee($this->regularEmpUserId, 'NE-2', 'Regular', 'Staff');
        $this->createStudent($this->studentUserId);

        // Grant ONLY permittedEmpUserId (and assign createNotice to student to test active-employee gate)
        $now = time();
        Yii::$app->db->createCommand()->insert('auth_assignment', [
            'item_name' => 'createNotice',
            'user_id' => (string) $this->permittedEmpUserId,
            'created_at' => $now,
        ])->execute();
        Yii::$app->db->createCommand()->insert('auth_assignment', [
            'item_name' => 'createNotice',
            'user_id' => (string) $this->studentUserId,
            'created_at' => $now,
        ])->execute();
    }

    protected function _after(): void
    {
        $this->cleanTables();
    }

    private function cleanTables(): void
    {
        $db = Yii::$app->db;
        $db->createCommand()->delete('notices')->execute();
        $db->createCommand()->delete('stu_master')->execute();
        $db->createCommand()->delete('emp_info')->execute();
        $db->createCommand()->delete('emp_master')->execute();
        $db->createCommand()->delete('auth_assignment')->execute();
        $db->createCommand()->delete('user')->execute();
    }

    private function createUser(string $username, string $role): int
    {
        $db = Yii::$app->db;
        $now = time();
        $db->createCommand()->insert('user', [
            'username' => $username,
            'auth_key' => 'k_' . $username,
            'password_hash' => '$2y$10$abcdefghijklmnopqrstuv',
            'email' => $username . '@test.local',
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
        $uid = (int) $db->getLastInsertID();
        $db->createCommand()->insert('auth_assignment', [
            'item_name' => $role,
            'user_id' => (string) $uid,
            'created_at' => $now,
        ])->execute();
        return $uid;
    }

    private function createEmployee(int $uid, string $code, string $first, string $last): void
    {
        $db = Yii::$app->db;
        $now = time();
        $db->createCommand()->insert('emp_info', [
            'employee_code' => $code,
            'employee_type' => EmployeeInfo::TYPE_TEACHING,
            'emp_first_name' => $first,
            'emp_last_name' => $last,
            'designation' => 'Lecturer',
        ])->execute();
        $infoId = (int) $db->getLastInsertID();
        $db->createCommand()->insert('emp_master', [
            'emp_master_emp_info_id' => $infoId,
            'emp_master_user_id' => $uid,
            'is_status' => Employee::STATUS_ACTIVE,
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
    }

    private function createStudent(int $uid): void
    {
        $db = Yii::$app->db;
        $now = time();
        $db->createCommand()->insert('stu_master', [
            'stu_master_user_id' => $uid,
            'is_status' => StuMaster::STATUS_ACTIVE,
            'created_at' => $now,
            'updated_at' => $now,
        ])->execute();
    }

    public function testPermissionsAndOwnershipEnforcement(): void
    {
        verify(Notice::isNoticeAdmin($this->adminId))->true();
        verify(Notice::canAddNotice($this->adminId))->true();

        // Permitted active employee can post notices
        verify(Notice::isNoticeAdmin($this->permittedEmpUserId))->false();
        verify(Notice::canAddNotice($this->permittedEmpUserId))->true();

        // Regular employee without createNotice cannot post
        verify(Notice::canAddNotice($this->regularEmpUserId))->false();

        // Non-employee (Student) cannot post even if createNotice item assigned directly
        verify(Notice::canAddNotice($this->studentUserId))->false();

        $adminNotice = new Notice([
            'title' => 'Admin Notice',
            'body' => 'From administration',
            'audience' => Notice::AUDIENCE_ALL,
            'status' => Notice::STATUS_PUBLISHED,
            'created_by' => $this->adminId,
        ]);
        verify($adminNotice->save())->true();

        $empNotice = new Notice([
            'title' => 'Dept Update',
            'body' => 'Lab timings changed',
            'audience' => Notice::AUDIENCE_STUDENTS,
            'status' => Notice::STATUS_PUBLISHED,
            'created_by' => $this->permittedEmpUserId,
        ]);
        verify($empNotice->save())->true();

        // Permitted employee can edit/delete ONLY their own notice, NOT admin's
        verify(Notice::canEditNotice($empNotice, $this->permittedEmpUserId))->true();
        verify(Notice::canDeleteNotice($empNotice, $this->permittedEmpUserId))->true();
        verify(Notice::canEditNotice($adminNotice, $this->permittedEmpUserId))->false();
        verify(Notice::canDeleteNotice($adminNotice, $this->permittedEmpUserId))->false();

        // Admin can edit/delete any notice
        verify(Notice::canEditNotice($empNotice, $this->adminId))->true();
        verify(Notice::canDeleteNotice($empNotice, $this->adminId))->true();

        // Regular employee cannot edit/delete anyone's notice
        verify(Notice::canEditNotice($empNotice, $this->regularEmpUserId))->false();
    }

    public function testAudienceVisibilityDraftExpiryAndSearch(): void
    {
        $nAll = new Notice([
            'title' => 'Holiday Notice',
            'body' => 'Campus closed tomorrow',
            'audience' => Notice::AUDIENCE_ALL,
            'priority' => Notice::PRIORITY_IMPORTANT,
            'status' => Notice::STATUS_PUBLISHED,
            'is_pinned' => 0,
            'created_by' => $this->adminId,
        ]);
        $nAll->save(false);

        $nStu = new Notice([
            'title' => 'Exam Admit Card',
            'body' => 'Collect admit cards',
            'audience' => Notice::AUDIENCE_STUDENTS,
            'priority' => Notice::PRIORITY_URGENT,
            'status' => Notice::STATUS_PUBLISHED,
            'is_pinned' => 1,
            'created_by' => $this->permittedEmpUserId,
        ]);
        $nStu->save(false);

        $nEmp = new Notice([
            'title' => 'Faculty Meeting',
            'body' => 'Room 201 at 4 PM',
            'audience' => Notice::AUDIENCE_EMPLOYEES,
            'priority' => Notice::PRIORITY_NORMAL,
            'status' => Notice::STATUS_PUBLISHED,
            'created_by' => $this->adminId,
        ]);
        $nEmp->save(false);

        $nDraft = new Notice([
            'title' => 'Draft Announcement',
            'body' => 'Work in progress',
            'audience' => Notice::AUDIENCE_ALL,
            'status' => Notice::STATUS_DRAFT,
            'created_by' => $this->permittedEmpUserId,
        ]);
        $nDraft->save(false);

        $nExpired = new Notice([
            'title' => 'Old Notice',
            'body' => 'Past deadline',
            'audience' => Notice::AUDIENCE_ALL,
            'status' => Notice::STATUS_PUBLISHED,
            'expires_at' => date('Y-m-d', strtotime('-2 days')),
            'created_by' => $this->adminId,
        ]);
        $nExpired->save(false);

        // Admin sees all 5
        verify(Notice::visibleQueryForUser($this->adminId)->count())->equals(5);

        // Regular employee sees All + Employees (2) — excludes Students-only, Draft, Expired
        $regVis = Notice::fetchLatestForUser($this->regularEmpUserId, 20);
        verify(count($regVis))->equals(2);
        $regTitles = array_map(fn($n) => $n->title, $regVis);
        verify(in_array('Holiday Notice', $regTitles, true))->true();
        verify(in_array('Faculty Meeting', $regTitles, true))->true();

        // Student sees All + Students (2), with pinned Urgent notice first!
        $stuVis = Notice::fetchLatestForUser($this->studentUserId, 20);
        verify(count($stuVis))->equals(2);
        verify($stuVis[0]->title)->equals('Exam Admit Card');

        // Permitted employee sees All + Employees + own Students-only + own Draft = 4
        $permVis = Notice::fetchLatestForUser($this->permittedEmpUserId, 20);
        verify(count($permVis))->equals(4);

        // Search filtering: keyword + mine + priority
        $dpMine = (new NoticeSearch())->search(['mine' => '1'], $this->permittedEmpUserId);
        verify($dpMine->getTotalCount())->equals(2);

        $dpUrgent = (new NoticeSearch())->search(['priority' => Notice::PRIORITY_URGENT], $this->studentUserId);
        verify($dpUrgent->getTotalCount())->equals(1);

        $dpQuery = (new NoticeSearch())->search(['q' => 'Room 201'], $this->regularEmpUserId);
        verify($dpQuery->getTotalCount())->equals(1);
    }
}
