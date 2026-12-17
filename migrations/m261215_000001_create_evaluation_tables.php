<?php

use yii\db\Migration;

/**
 * Creates tables for the Evaluation module (offline exam marks) and seeds RBAC routes.
 * Tables: eval_master, eval_exam_papers, eval_marks, eval_results.
 */
class m261215_000001_create_evaluation_tables extends Migration
{
    public function safeUp()
    {
        $options = $this->db->driverName === 'mysql'
            ? 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
            : null;

        if ($this->db->getTableSchema('eval_master', true) === null) {
            $this->createTable('eval_master', [
                'id' => $this->primaryKey()->unsigned(),
                'title' => $this->string(150)->notNull(),
                'exam_type' => $this->tinyInteger()->unsigned()->notNull()->defaultValue(2)
                    ->comment('code-defined: 1 UNIT_TEST, 2 TERM, 3 FINAL, 4 PRACTICAL, 5 INTERNAL'),
                'course_id' => $this->integer()->unsigned()->notNull(),
                'batch_id' => $this->integer()->unsigned()->notNull(),
                'start_date' => $this->date()->null(),
                'end_date' => $this->date()->null(),
                'status' => $this->tinyInteger()->unsigned()->notNull()->defaultValue(0)
                    ->comment('code-defined: 0 DRAFT, 1 MARKS_ENTRY, 2 VERIFIED, 3 PUBLISHED, 4 LOCKED'),
                'published_at' => $this->dateTime()->null(),
                'published_by' => $this->integer()->unsigned()->null(),
                'remarks' => $this->string(255)->null(),
                'unlock_reason' => $this->string(255)->null()
                    ->comment('Required reason recorded when an admin unlocks a LOCKED exam'),
                'created_by' => $this->integer()->unsigned()->null(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_by' => $this->integer()->unsigned()->null(),
                'updated_at' => 'DATETIME NULL ON UPDATE CURRENT_TIMESTAMP',
            ], $options);

            $this->createIndex('idx_eval_master_class', 'eval_master', ['course_id', 'batch_id']);
            $this->createIndex('idx_eval_master_status', 'eval_master', ['status']);
        }

        if ($this->db->getTableSchema('eval_exam_papers', true) === null) {
            $this->createTable('eval_exam_papers', [
                'id' => $this->primaryKey()->unsigned(),
                'exam_id' => $this->integer()->unsigned()->notNull(),
                'subject_id' => $this->integer()->unsigned()->notNull(),
                'exam_date' => $this->date()->null(),
                'start_time' => $this->time()->null(),
                'end_time' => $this->time()->null(),
                'max_marks' => $this->decimal(6, 2)->notNull(),
                'pass_marks' => $this->decimal(6, 2)->null(),
                'counts_in_total' => $this->tinyInteger()->unsigned()->notNull()->defaultValue(1)
                    ->comment('0 = shown but excluded from total, 1 = counted'),
                'entry_status' => $this->tinyInteger()->unsigned()->notNull()->defaultValue(0)
                    ->comment('code-defined: 0 PENDING, 1 ENTERED, 2 VERIFIED'),
                'assigned_teacher_id' => $this->integer()->unsigned()->null()
                    ->comment('Admin override. NULL = teaching staff mapped in subject_assign per section'),
                'assigned_by' => $this->integer()->unsigned()->null(),
                'assigned_at' => $this->dateTime()->null(),
                'remark' => $this->string(255)->null()
                    ->comment('Send-back remark from admin to teacher'),
                'verified_by' => $this->integer()->unsigned()->null(),
                'verified_at' => $this->dateTime()->null(),
                'created_by' => $this->integer()->unsigned()->null(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => 'DATETIME NULL ON UPDATE CURRENT_TIMESTAMP',
            ], $options);

            $this->createIndex('uq_eval_papers_exam_subject', 'eval_exam_papers', ['exam_id', 'subject_id'], true);
            $this->createIndex('idx_eval_papers_subject', 'eval_exam_papers', ['subject_id']);
            $this->createIndex('idx_eval_papers_teacher', 'eval_exam_papers', ['assigned_teacher_id']);
        }

        if ($this->db->getTableSchema('eval_marks', true) === null) {
            $this->createTable('eval_marks', [
                'id' => $this->primaryKey()->unsigned(),
                'paper_id' => $this->integer()->unsigned()->notNull(),
                'student_id' => $this->integer()->unsigned()->notNull()->comment('stu_master.stu_master_id'),
                'section_id' => $this->integer()->unsigned()->null()->comment('Section at the time the sheet was generated'),
                'mark_status' => $this->tinyInteger()->unsigned()->notNull()->defaultValue(0)
                    ->comment('code-defined: 0 PENDING, 1 PRESENT, 2 ABSENT, 3 EXEMPT, 4 WITHHELD, 5 MALPRACTICE'),
                'marks_obtained' => $this->decimal(6, 2)->null(),
                'grace_marks' => $this->decimal(5, 2)->notNull()->defaultValue(0),
                'is_pass' => $this->tinyInteger()->unsigned()->null()->comment('NULL = not evaluated, 0 = fail, 1 = pass'),
                'remarks' => $this->string(255)->null(),
                'entered_by' => $this->integer()->unsigned()->null(),
                'entered_at' => $this->dateTime()->null(),
                'updated_by' => $this->integer()->unsigned()->null(),
                'updated_at' => 'DATETIME NULL ON UPDATE CURRENT_TIMESTAMP',
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ], $options);

            $this->createIndex('uq_eval_marks_paper_student', 'eval_marks', ['paper_id', 'student_id'], true);
            $this->createIndex('idx_eval_marks_student', 'eval_marks', ['student_id']);
            $this->createIndex('idx_eval_marks_section', 'eval_marks', ['paper_id', 'section_id']);
        }

        if ($this->db->getTableSchema('eval_results', true) === null) {
            $this->createTable('eval_results', [
                'id' => $this->primaryKey()->unsigned(),
                'exam_id' => $this->integer()->unsigned()->notNull(),
                'student_id' => $this->integer()->unsigned()->notNull(),
                'section_id' => $this->integer()->unsigned()->null(),
                'total_obtained' => $this->decimal(8, 2)->null(),
                'total_max' => $this->decimal(8, 2)->null(),
                'percentage' => $this->decimal(5, 2)->null(),
                'result_status' => $this->tinyInteger()->unsigned()->notNull()->defaultValue(0)
                    ->comment('code-defined: 0 PENDING, 1 PASS, 2 FAIL, 3 ABSENT, 4 WITHHELD'),
                'rank_in_section' => $this->integer()->unsigned()->null(),
                'rank_in_batch' => $this->integer()->unsigned()->null(),
                'computed_by' => $this->integer()->unsigned()->null(),
                'computed_at' => $this->dateTime()->null(),
            ], $options);

            $this->createIndex('uq_eval_results_exam_student', 'eval_results', ['exam_id', 'student_id'], true);
            $this->createIndex('idx_eval_results_student', 'eval_results', ['student_id']);
            $this->createIndex('idx_eval_results_rank', 'eval_results', ['exam_id', 'rank_in_batch']);
        }

        $this->seedRbac();
    }

    public function safeDown()
    {
        if ($this->db->getTableSchema('eval_results', true) !== null) {
            $this->dropTable('eval_results');
        }
        if ($this->db->getTableSchema('eval_marks', true) !== null) {
            $this->dropTable('eval_marks');
        }
        if ($this->db->getTableSchema('eval_exam_papers', true) !== null) {
            $this->dropTable('eval_exam_papers');
        }
        if ($this->db->getTableSchema('eval_master', true) !== null) {
            $this->dropTable('eval_master');
        }
    }

    protected function seedRbac(): void
    {
        $auth = Yii::$app->authManager;
        if (!$auth) {
            return;
        }

        $perms = [
            'manageEvaluation' => 'Full admin management of Offline Evaluation exams, papers, verification, publish, and locking',
            '/evaluation/*' => 'All Evaluation module routes',
            '/evaluation/exam/*' => 'Evaluation admin exam routes',
            '/evaluation/paper/*' => 'Evaluation teacher My Papers routes',
            '/evaluation/marks/*' => 'Evaluation marks entry routes',
        ];

        foreach ($perms as $name => $desc) {
            if (!$auth->getPermission($name)) {
                $p = $auth->createPermission($name);
                $p->description = $desc;
                $auth->add($p);
            }
        }

        foreach (['SuperAdmin', 'admin'] as $roleName) {
            $role = $auth->getRole($roleName);
            if (!$role) {
                continue;
            }
            foreach (['manageEvaluation', '/evaluation/*'] as $permName) {
                $perm = $auth->getPermission($permName);
                if ($perm && !$auth->hasChild($role, $perm)) {
                    $auth->addChild($role, $perm);
                }
            }
        }

        $empRole = $auth->getRole('employee');
        if ($empRole) {
            foreach (['/evaluation/paper/*', '/evaluation/marks/*'] as $permName) {
                $perm = $auth->getPermission($permName);
                if ($perm && !$auth->hasChild($empRole, $perm)) {
                    $auth->addChild($empRole, $perm);
                }
            }
        }
    }
}
