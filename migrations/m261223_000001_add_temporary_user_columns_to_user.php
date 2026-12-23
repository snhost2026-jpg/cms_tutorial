<?php

use yii\db\Migration;

/**
 * Adds temporary account flags and expiration timestamp to the `user` table.
 */
class m261223_000001_add_temporary_user_columns_to_user extends Migration
{
    public function safeUp()
    {
        $schema = $this->db->schema->getTableSchema('{{%user}}', true);
        if ($schema === null) {
            return;
        }

        if ($schema->getColumn('is_temporary') === null) {
            $this->addColumn(
                '{{%user}}',
                'is_temporary',
                $this->tinyInteger(1)->notNull()->defaultValue(0)->after('status')
            );
        }

        if ($schema->getColumn('expires_at') === null) {
            $this->addColumn(
                '{{%user}}',
                'expires_at',
                $this->integer()->null()->after('is_temporary')
            );
        }

        $this->createIndex(
            'idx_user_temp_expiry',
            '{{%user}}',
            ['is_temporary', 'expires_at']
        );
    }

    public function safeDown()
    {
        $schema = $this->db->schema->getTableSchema('{{%user}}', true);
        if ($schema === null) {
            return;
        }

        try {
            $this->dropIndex('idx_user_temp_expiry', '{{%user}}');
        } catch (\Throwable $e) {
            // Index may not exist
        }

        if ($schema->getColumn('expires_at') !== null) {
            $this->dropColumn('{{%user}}', 'expires_at');
        }

        if ($schema->getColumn('is_temporary') !== null) {
            $this->dropColumn('{{%user}}', 'is_temporary');
        }
    }
}
