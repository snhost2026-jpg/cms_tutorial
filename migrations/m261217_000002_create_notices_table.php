<?php

use yii\db\Migration;

/**
 * Creates the `notices` table and seeds Notice module RBAC permissions & route rules.
 */
class m261217_000002_create_notices_table extends Migration
{
    private const PERMS = [
        'manageNotice' => 'Full management of all notices across the institution',
        'createNotice' => 'Allow an active employee to create notices and edit/delete their own notices',
        '/notice/*' => 'Full access to Notice module routes',
        '/notice/notice/index' => 'View Notice Board',
        '/notice/notice/view' => 'Read a notice',
        '/notice/notice/list' => 'Fetch visible notices as JSON',
        '/notice/notice/create' => 'Create a notice',
        '/notice/notice/update' => 'Edit a notice',
        '/notice/notice/delete' => 'Delete a notice',
        '/notice/notice/toggle-pin' => 'Pin or unpin a notice',
    ];

    public function safeUp()
    {
        $options = $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB'
            : null;

        if ($this->db->getTableSchema('notices', true) === null) {
            $this->createTable('notices', [
                'id' => $this->primaryKey()->unsigned(),
                'title' => $this->string(180)->notNull(),
                'body' => $this->text()->notNull(),
                'audience' => $this->string(20)->notNull()->defaultValue('all'),
                'priority' => $this->string(20)->notNull()->defaultValue('normal'),
                'is_pinned' => $this->tinyInteger(1)->notNull()->defaultValue(0),
                'status' => $this->string(20)->notNull()->defaultValue('published'),
                'published_at' => $this->dateTime()->null(),
                'expires_at' => $this->date()->null(),
                'created_by' => $this->integer()->unsigned()->null(),
                'updated_by' => $this->integer()->unsigned()->null(),
                'created_at' => $this->integer()->notNull(),
                'updated_at' => $this->integer()->notNull(),
            ], $options);

            $this->createIndex('idx_notices_feed', 'notices', ['status', 'audience', 'is_pinned', 'published_at']);
            $this->createIndex('idx_notices_expires', 'notices', ['expires_at']);
            $this->createIndex('idx_notices_creator', 'notices', ['created_by']);
        }

        $this->seedRbac();
    }

    public function safeDown()
    {
        $this->revokeRbac();

        if ($this->db->getTableSchema('notices', true) !== null) {
            $this->dropTable('notices');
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

        $manageNotice = $auth->getPermission('manageNotice');
        $wildcard = $auth->getPermission('/notice/*');
        if ($manageNotice && $wildcard && !$auth->hasChild($manageNotice, $wildcard)) {
            $auth->addChild($manageNotice, $wildcard);
        }

        foreach (['SuperAdmin', 'admin'] as $roleName) {
            $role = $auth->getRole($roleName);
            if (!$role) {
                continue;
            }
            foreach (['manageNotice', '/notice/*'] as $permName) {
                $perm = $auth->getPermission($permName);
                if ($perm && !$auth->hasChild($role, $perm)) {
                    $auth->addChild($role, $perm);
                }
            }
        }

        // createNotice grants an active employee the ability to create/update/delete their own notices
        $createNotice = $auth->getPermission('createNotice');
        if ($createNotice) {
            foreach (['/notice/notice/create', '/notice/notice/update', '/notice/notice/delete'] as $permName) {
                $perm = $auth->getPermission($permName);
                if ($perm && !$auth->hasChild($createNotice, $perm)) {
                    $auth->addChild($createNotice, $perm);
                }
            }
        }

        // View-only permissions for general employees & students
        foreach (['employee', 'Student'] as $roleName) {
            $role = $auth->getRole($roleName);
            if (!$role) {
                continue;
            }
            foreach (['/notice/notice/index', '/notice/notice/view', '/notice/notice/list'] as $permName) {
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
