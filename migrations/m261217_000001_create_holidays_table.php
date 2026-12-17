<?php

use yii\db\Migration;

/**
 * Creates the `holidays` table for the Academic Holiday submodule and seeds RBAC routes.
 */
class m261217_000001_create_holidays_table extends Migration
{
    private const PERMS = [
        '/academic/holiday/*' => 'Full access to manage academic holidays',
        '/academic/holiday/index' => 'View academic holidays list',
        '/academic/holiday/create' => 'Create academic holiday',
        '/academic/holiday/update' => 'Update academic holiday',
        '/academic/holiday/delete' => 'Delete academic holiday',
        '/academic/holiday/list' => 'Fetch academic holidays as JSON',
    ];

    public function safeUp()
    {
        $options = $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB'
            : null;

        if ($this->db->getTableSchema('holidays', true) === null) {
            $this->createTable('holidays', [
                'id' => $this->primaryKey()->unsigned(),
                'title' => $this->string(150)->notNull(),
                'holiday_date' => $this->date()->notNull(),
                'end_date' => $this->date()->null(),
                'holiday_type' => $this->string(30)->notNull()->defaultValue('public'),
                'is_active' => $this->tinyInteger(1)->notNull()->defaultValue(1),
                'description' => $this->string(255)->null(),
                'created_by' => $this->integer()->unsigned()->null(),
                'updated_by' => $this->integer()->unsigned()->null(),
                'created_at' => $this->integer()->notNull(),
                'updated_at' => $this->integer()->notNull(),
            ], $options);

            $this->createIndex('idx_holidays_date', 'holidays', ['holiday_date']);
            $this->createIndex('idx_holidays_active_date', 'holidays', ['is_active', 'holiday_date']);
            $this->createIndex('uq_holidays_date_title', 'holidays', ['holiday_date', 'title'], true);
        }

        $this->seedRbac();
    }

    public function safeDown()
    {
        $this->revokeRbac();

        if ($this->db->getTableSchema('holidays', true) !== null) {
            $this->dropTable('holidays');
        }
    }

    protected function seedRbac(): void
    {
        $auth = Yii::$app->authManager;
        if (!$auth) {
            return;
        }

        foreach (self::PERMS as $name => $desc) {
            if (!$auth->getPermission($name)) {
                $p = $auth->createPermission($name);
                $p->description = $desc;
                $auth->add($p);
            }
        }

        foreach (['SuperAdmin', 'admin'] as $roleName) {
            $role = $auth->getRole($roleName);
            $perm = $auth->getPermission('/academic/holiday/*');
            if ($role && $perm && !$auth->hasChild($role, $perm)) {
                $auth->addChild($role, $perm);
            }
        }

        $manageAcademic = $auth->getPermission('manageAcademic');
        $wildcardPerm = $auth->getPermission('/academic/holiday/*');
        if ($manageAcademic && $wildcardPerm && !$auth->hasChild($manageAcademic, $wildcardPerm)) {
            $auth->addChild($manageAcademic, $wildcardPerm);
        }

        foreach (['employee', 'Student'] as $viewerRoleName) {
            $role = $auth->getRole($viewerRoleName);
            if (!$role) {
                continue;
            }
            foreach (['/academic/holiday/index', '/academic/holiday/list'] as $permName) {
                $perm = $auth->getPermission($permName);
                if ($perm && !$auth->hasChild($role, $perm)) {
                    $auth->addChild($role, $perm);
                }
            }
        }
    }

    protected function revokeRbac(): void
    {
        $auth = Yii::$app->authManager;
        if (!$auth) {
            return;
        }

        foreach (array_keys(self::PERMS) as $name) {
            $perm = $auth->getPermission($name);
            if ($perm) {
                $auth->remove($perm);
            }
        }
    }
}
