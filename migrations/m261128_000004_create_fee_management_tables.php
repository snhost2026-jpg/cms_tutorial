<?php

use yii\db\Migration;

class m261128_000004_create_fee_management_tables extends Migration
{
    public function safeUp()
    {
        if ($this->db->driverName === 'mysql') {
            $this->createMysqlTables();
        } else {
            $this->createPortableTables();
        }

        $this->seedDefaultFeeHeads();
        $this->seedRbacPermissions();
    }

    public function safeDown()
    {
        $tables = [
            'fee_receipt_sequences',
            'fee_notifications',
            'fee_refund_allocations',
            'fee_refunds',
            'fee_payment_allocations',
            'fee_payments',
            'fee_adjustments',
            'student_fee_demands',
            'student_fee_accounts',
            'fee_installment_templates',
            'fee_structure_items',
            'fee_structures',
            'fee_heads',
        ];

        foreach ($tables as $table) {
            if ($this->db->schema->getTableSchema($table, true) !== null) {
                $this->dropTable($table);
            }
        }
    }

    private function createMysqlTables(): void
    {
        $statements = [
            'fee_heads' => "
                CREATE TABLE fee_heads (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    fee_head_code VARCHAR(30) NOT NULL,
                    fee_head_name VARCHAR(100) NOT NULL,
                    description VARCHAR(255) NULL,
                    is_recurring TINYINT(1) NOT NULL DEFAULT 0,
                    is_refundable TINYINT(1) NOT NULL DEFAULT 1,
                    status TINYINT(1) NOT NULL DEFAULT 1,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_fee_head_code (fee_head_code),
                    CONSTRAINT chk_fee_head_status CHECK (status IN (0, 1)),
                    CONSTRAINT chk_fee_head_recurring CHECK (is_recurring IN (0, 1)),
                    CONSTRAINT chk_fee_head_refundable CHECK (is_refundable IN (0, 1))
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'fee_structures' => "
                CREATE TABLE fee_structures (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    structure_name VARCHAR(150) NOT NULL,
                    branch_id BIGINT NULL,
                    course_id BIGINT NOT NULL,
                    batch_id BIGINT NULL,
                    academic_session_id BIGINT NOT NULL,
                    fee_model ENUM('FIXED', 'MONTHLY', 'BOTH') NOT NULL DEFAULT 'FIXED',
                    currency_code CHAR(3) NOT NULL DEFAULT 'INR',
                    effective_from DATE NOT NULL,
                    effective_to DATE NULL,
                    status TINYINT(1) NOT NULL DEFAULT 1,
                    created_by BIGINT NULL,
                    updated_by BIGINT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_fee_structure_lookup (course_id, batch_id, academic_session_id, status),
                    INDEX idx_fee_structure_branch (branch_id),
                    CONSTRAINT chk_fee_structure_dates CHECK (effective_to IS NULL OR effective_to >= effective_from),
                    CONSTRAINT chk_fee_structure_status CHECK (status IN (0, 1))
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'fee_structure_items' => "
                CREATE TABLE fee_structure_items (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    fee_structure_id BIGINT UNSIGNED NOT NULL,
                    fee_head_id BIGINT UNSIGNED NOT NULL,
                    amount DECIMAL(12,2) NOT NULL,
                    charge_frequency ENUM('ONE_TIME', 'MONTHLY') NOT NULL DEFAULT 'ONE_TIME',
                    description VARCHAR(255) NULL,
                    status TINYINT(1) NOT NULL DEFAULT 1,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_structure_head (fee_structure_id, fee_head_id, charge_frequency),
                    CONSTRAINT fk_structure_item_structure FOREIGN KEY (fee_structure_id) REFERENCES fee_structures(id),
                    CONSTRAINT fk_structure_item_head FOREIGN KEY (fee_head_id) REFERENCES fee_heads(id),
                    CONSTRAINT chk_structure_item_amount CHECK (amount >= 0),
                    CONSTRAINT chk_structure_item_status CHECK (status IN (0, 1))
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'fee_installment_templates' => "
                CREATE TABLE fee_installment_templates (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    fee_structure_id BIGINT UNSIGNED NOT NULL,
                    installment_no INT NOT NULL,
                    installment_name VARCHAR(100) NOT NULL,
                    amount DECIMAL(12,2) NOT NULL,
                    due_offset_days INT NOT NULL DEFAULT 0,
                    status TINYINT(1) NOT NULL DEFAULT 1,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_template_installment (fee_structure_id, installment_no),
                    CONSTRAINT fk_template_structure FOREIGN KEY (fee_structure_id) REFERENCES fee_structures(id),
                    CONSTRAINT chk_template_amount CHECK (amount >= 0),
                    CONSTRAINT chk_template_days CHECK (due_offset_days >= 0),
                    CONSTRAINT chk_template_status CHECK (status IN (0, 1))
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'student_fee_accounts' => "
                CREATE TABLE student_fee_accounts (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    student_id BIGINT NOT NULL,
                    fee_structure_id BIGINT UNSIGNED NOT NULL,
                    branch_id BIGINT NULL,
                    course_id BIGINT NOT NULL,
                    batch_id BIGINT NULL,
                    academic_session_id BIGINT NOT NULL,
                    enrollment_date DATE NOT NULL,
                    installment_mode ENUM('PREDEFINED', 'CUSTOM') NOT NULL DEFAULT 'PREDEFINED',
                    billing_day TINYINT UNSIGNED NULL,
                    status ENUM('ACTIVE', 'COMPLETED', 'CANCELLED') NOT NULL DEFAULT 'ACTIVE',
                    remarks VARCHAR(255) NULL,
                    created_by BIGINT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_student_fee_account (student_id, academic_session_id),
                    INDEX idx_student_fee_course (course_id, batch_id),
                    CONSTRAINT fk_student_fee_structure FOREIGN KEY (fee_structure_id) REFERENCES fee_structures(id),
                    CONSTRAINT chk_student_billing_day CHECK (billing_day IS NULL OR billing_day BETWEEN 1 AND 31)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'student_fee_demands' => "
                CREATE TABLE student_fee_demands (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    student_fee_account_id BIGINT UNSIGNED NOT NULL,
                    fee_head_id BIGINT UNSIGNED NOT NULL,
                    installment_template_id BIGINT UNSIGNED NULL,
                    demand_reference VARCHAR(60) NOT NULL,
                    demand_name VARCHAR(150) NOT NULL,
                    demand_amount DECIMAL(12,2) NOT NULL,
                    due_date DATE NOT NULL,
                    billing_period_start DATE NULL,
                    billing_period_end DATE NULL,
                    status ENUM('ACTIVE', 'CANCELLED') NOT NULL DEFAULT 'ACTIVE',
                    remarks VARCHAR(255) NULL,
                    created_by BIGINT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_demand_reference (student_fee_account_id, demand_reference),
                    INDEX idx_demand_due (due_date, status),
                    INDEX idx_demand_account (student_fee_account_id),
                    CONSTRAINT fk_demand_account FOREIGN KEY (student_fee_account_id) REFERENCES student_fee_accounts(id),
                    CONSTRAINT fk_demand_head FOREIGN KEY (fee_head_id) REFERENCES fee_heads(id),
                    CONSTRAINT fk_demand_template FOREIGN KEY (installment_template_id) REFERENCES fee_installment_templates(id),
                    CONSTRAINT chk_demand_amount CHECK (demand_amount >= 0),
                    CONSTRAINT chk_demand_period CHECK (billing_period_start IS NULL OR billing_period_end IS NULL OR billing_period_end >= billing_period_start)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'fee_adjustments' => "
                CREATE TABLE fee_adjustments (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    demand_id BIGINT UNSIGNED NOT NULL,
                    adjustment_type ENUM('DISCOUNT', 'SCHOLARSHIP', 'WAIVER', 'CORRECTION') NOT NULL,
                    amount DECIMAL(12,2) NOT NULL,
                    reason VARCHAR(255) NOT NULL,
                    approval_status ENUM('PENDING', 'APPROVED', 'REJECTED') NOT NULL DEFAULT 'PENDING',
                    approved_by BIGINT NULL,
                    approved_at DATETIME NULL,
                    created_by BIGINT NOT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_adjustment_demand (demand_id),
                    INDEX idx_adjustment_approval (approval_status),
                    CONSTRAINT fk_adjustment_demand FOREIGN KEY (demand_id) REFERENCES student_fee_demands(id),
                    CONSTRAINT chk_adjustment_amount CHECK (amount <> 0),
                    CONSTRAINT chk_adjustment_direction CHECK (
                        (adjustment_type IN ('DISCOUNT', 'SCHOLARSHIP', 'WAIVER') AND amount < 0)
                        OR adjustment_type = 'CORRECTION'
                    )
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'fee_payments' => "
                CREATE TABLE fee_payments (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    student_fee_account_id BIGINT UNSIGNED NOT NULL,
                    receipt_no VARCHAR(60) NULL,
                    amount_paid DECIMAL(12,2) NOT NULL,
                    payment_date DATETIME NOT NULL,
                    payment_mode ENUM('CASH', 'UPI', 'CARD', 'BANK_TRANSFER', 'CHEQUE', 'ONLINE') NOT NULL,
                    transaction_reference VARCHAR(150) NULL,
                    payment_gateway VARCHAR(50) NULL,
                    gateway_payment_id VARCHAR(150) NULL,
                    payment_status ENUM('PENDING', 'SUCCESS', 'FAILED', 'REVERSED') NOT NULL DEFAULT 'PENDING',
                    received_by BIGINT NULL,
                    remarks VARCHAR(255) NULL,
                    created_by BIGINT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_receipt_no (receipt_no),
                    UNIQUE KEY uq_gateway_payment (payment_gateway, gateway_payment_id),
                    INDEX idx_payment_account (student_fee_account_id),
                    INDEX idx_payment_date (payment_date),
                    INDEX idx_payment_status (payment_status),
                    CONSTRAINT fk_payment_account FOREIGN KEY (student_fee_account_id) REFERENCES student_fee_accounts(id),
                    CONSTRAINT chk_payment_amount CHECK (amount_paid > 0)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'fee_payment_allocations' => "
                CREATE TABLE fee_payment_allocations (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    payment_id BIGINT UNSIGNED NOT NULL,
                    demand_id BIGINT UNSIGNED NOT NULL,
                    allocated_amount DECIMAL(12,2) NOT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_payment_demand (payment_id, demand_id),
                    INDEX idx_allocation_demand (demand_id),
                    CONSTRAINT fk_allocation_payment FOREIGN KEY (payment_id) REFERENCES fee_payments(id),
                    CONSTRAINT fk_allocation_demand FOREIGN KEY (demand_id) REFERENCES student_fee_demands(id),
                    CONSTRAINT chk_allocated_amount CHECK (allocated_amount > 0)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'fee_refunds' => "
                CREATE TABLE fee_refunds (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    payment_id BIGINT UNSIGNED NOT NULL,
                    refund_reference VARCHAR(100) NOT NULL,
                    refund_amount DECIMAL(12,2) NOT NULL,
                    refund_mode ENUM('CASH', 'UPI', 'BANK_TRANSFER', 'ORIGINAL_METHOD') NOT NULL,
                    refund_status ENUM('PENDING', 'APPROVED', 'COMPLETED', 'REJECTED') NOT NULL DEFAULT 'PENDING',
                    reason VARCHAR(255) NOT NULL,
                    approved_by BIGINT NULL,
                    approved_at DATETIME NULL,
                    refunded_at DATETIME NULL,
                    created_by BIGINT NOT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_refund_reference (refund_reference),
                    INDEX idx_refund_payment (payment_id),
                    CONSTRAINT fk_refund_payment FOREIGN KEY (payment_id) REFERENCES fee_payments(id),
                    CONSTRAINT chk_refund_amount CHECK (refund_amount > 0)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'fee_refund_allocations' => "
                CREATE TABLE fee_refund_allocations (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    refund_id BIGINT UNSIGNED NOT NULL,
                    payment_allocation_id BIGINT UNSIGNED NOT NULL,
                    amount DECIMAL(12,2) NOT NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    UNIQUE KEY uq_refund_allocation (refund_id, payment_allocation_id),
                    CONSTRAINT fk_refund_allocation_refund FOREIGN KEY (refund_id) REFERENCES fee_refunds(id),
                    CONSTRAINT fk_refund_allocation_payment FOREIGN KEY (payment_allocation_id) REFERENCES fee_payment_allocations(id),
                    CONSTRAINT chk_refund_allocation_amount CHECK (amount > 0)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'fee_notifications' => "
                CREATE TABLE fee_notifications (
                    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                    student_fee_account_id BIGINT UNSIGNED NOT NULL,
                    demand_id BIGINT UNSIGNED NULL,
                    notification_type ENUM('DUE_REMINDER', 'OVERDUE_REMINDER', 'PAYMENT_RECEIPT', 'REFUND_UPDATE') NOT NULL,
                    channel ENUM('SMS', 'WHATSAPP', 'EMAIL') NOT NULL,
                    recipient VARCHAR(255) NOT NULL,
                    message_reference VARCHAR(150) NULL,
                    status ENUM('QUEUED', 'SENT', 'DELIVERED', 'FAILED') NOT NULL DEFAULT 'QUEUED',
                    scheduled_at DATETIME NULL,
                    sent_at DATETIME NULL,
                    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_notification_queue (status, scheduled_at),
                    INDEX idx_notification_account (student_fee_account_id),
                    CONSTRAINT fk_notification_account FOREIGN KEY (student_fee_account_id) REFERENCES student_fee_accounts(id),
                    CONSTRAINT fk_notification_demand FOREIGN KEY (demand_id) REFERENCES student_fee_demands(id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
            'fee_receipt_sequences' => "
                CREATE TABLE fee_receipt_sequences (
                    fiscal_year VARCHAR(16) NOT NULL PRIMARY KEY,
                    last_number BIGINT UNSIGNED NOT NULL DEFAULT 0,
                    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ",
        ];

        foreach ($statements as $tableName => $sql) {
            if ($this->db->schema->getTableSchema($tableName, true) === null) {
                $this->execute($sql);
            }
        }
    }

    private function createPortableTables(): void
    {
        if ($this->db->schema->getTableSchema('fee_heads', true) === null) {
            $this->createTable('fee_heads', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'fee_head_code' => $this->string(30)->notNull()->unique(),
                'fee_head_name' => $this->string(100)->notNull(),
                'description' => $this->string(255),
                'is_recurring' => $this->tinyInteger()->notNull()->defaultValue(0),
                'is_refundable' => $this->tinyInteger()->notNull()->defaultValue(1),
                'status' => $this->tinyInteger()->notNull()->defaultValue(1),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
        }

        if ($this->db->schema->getTableSchema('fee_structures', true) === null) {
            $this->createTable('fee_structures', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'structure_name' => $this->string(150)->notNull(),
                'branch_id' => $this->bigInteger(),
                'course_id' => $this->bigInteger()->notNull(),
                'batch_id' => $this->bigInteger(),
                'academic_session_id' => $this->bigInteger()->notNull(),
                'fee_model' => $this->string(20)->notNull()->defaultValue('FIXED'),
                'currency_code' => $this->char(3)->notNull()->defaultValue('INR'),
                'effective_from' => $this->date()->notNull(),
                'effective_to' => $this->date(),
                'status' => $this->tinyInteger()->notNull()->defaultValue(1),
                'created_by' => $this->bigInteger(),
                'updated_by' => $this->bigInteger(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
        }

        if ($this->db->schema->getTableSchema('fee_structure_items', true) === null) {
            $this->createTable('fee_structure_items', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'fee_structure_id' => $this->bigInteger()->unsigned()->notNull(),
                'fee_head_id' => $this->bigInteger()->unsigned()->notNull(),
                'amount' => $this->decimal(12, 2)->notNull(),
                'charge_frequency' => $this->string(20)->notNull()->defaultValue('ONE_TIME'),
                'description' => $this->string(255),
                'status' => $this->tinyInteger()->notNull()->defaultValue(1),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
            $this->createIndex('uq_structure_head', 'fee_structure_items', ['fee_structure_id', 'fee_head_id', 'charge_frequency'], true);
        }

        if ($this->db->schema->getTableSchema('fee_installment_templates', true) === null) {
            $this->createTable('fee_installment_templates', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'fee_structure_id' => $this->bigInteger()->unsigned()->notNull(),
                'installment_no' => $this->integer()->notNull(),
                'installment_name' => $this->string(100)->notNull(),
                'amount' => $this->decimal(12, 2)->notNull(),
                'due_offset_days' => $this->integer()->notNull()->defaultValue(0),
                'status' => $this->tinyInteger()->notNull()->defaultValue(1),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
            $this->createIndex('uq_template_installment', 'fee_installment_templates', ['fee_structure_id', 'installment_no'], true);
        }

        if ($this->db->schema->getTableSchema('student_fee_accounts', true) === null) {
            $this->createTable('student_fee_accounts', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'student_id' => $this->bigInteger()->notNull(),
                'fee_structure_id' => $this->bigInteger()->unsigned()->notNull(),
                'branch_id' => $this->bigInteger(),
                'course_id' => $this->bigInteger()->notNull(),
                'batch_id' => $this->bigInteger(),
                'academic_session_id' => $this->bigInteger()->notNull(),
                'enrollment_date' => $this->date()->notNull(),
                'installment_mode' => $this->string(20)->notNull()->defaultValue('PREDEFINED'),
                'billing_day' => $this->tinyInteger()->unsigned(),
                'status' => $this->string(20)->notNull()->defaultValue('ACTIVE'),
                'remarks' => $this->string(255),
                'created_by' => $this->bigInteger(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
        }

        if ($this->db->schema->getTableSchema('student_fee_demands', true) === null) {
            $this->createTable('student_fee_demands', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'student_fee_account_id' => $this->bigInteger()->unsigned()->notNull(),
                'fee_head_id' => $this->bigInteger()->unsigned()->notNull(),
                'installment_template_id' => $this->bigInteger()->unsigned(),
                'demand_reference' => $this->string(60)->notNull(),
                'demand_name' => $this->string(150)->notNull(),
                'demand_amount' => $this->decimal(12, 2)->notNull(),
                'due_date' => $this->date()->notNull(),
                'billing_period_start' => $this->date(),
                'billing_period_end' => $this->date(),
                'status' => $this->string(20)->notNull()->defaultValue('ACTIVE'),
                'remarks' => $this->string(255),
                'created_by' => $this->bigInteger(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
            $this->createIndex('uq_demand_reference', 'student_fee_demands', ['student_fee_account_id', 'demand_reference'], true);
        }

        if ($this->db->schema->getTableSchema('fee_adjustments', true) === null) {
            $this->createTable('fee_adjustments', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'demand_id' => $this->bigInteger()->unsigned()->notNull(),
                'adjustment_type' => $this->string(20)->notNull(),
                'amount' => $this->decimal(12, 2)->notNull(),
                'reason' => $this->string(255)->notNull(),
                'approval_status' => $this->string(20)->notNull()->defaultValue('PENDING'),
                'approved_by' => $this->bigInteger(),
                'approved_at' => $this->dateTime(),
                'created_by' => $this->bigInteger()->notNull(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
        }

        if ($this->db->schema->getTableSchema('fee_payments', true) === null) {
            $this->createTable('fee_payments', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'student_fee_account_id' => $this->bigInteger()->unsigned()->notNull(),
                'receipt_no' => $this->string(60)->unique(),
                'amount_paid' => $this->decimal(12, 2)->notNull(),
                'payment_date' => $this->dateTime()->notNull(),
                'payment_mode' => $this->string(30)->notNull(),
                'transaction_reference' => $this->string(150),
                'payment_gateway' => $this->string(50),
                'gateway_payment_id' => $this->string(150),
                'payment_status' => $this->string(20)->notNull()->defaultValue('PENDING'),
                'received_by' => $this->bigInteger(),
                'remarks' => $this->string(255),
                'created_by' => $this->bigInteger(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
        }

        if ($this->db->schema->getTableSchema('fee_payment_allocations', true) === null) {
            $this->createTable('fee_payment_allocations', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'payment_id' => $this->bigInteger()->unsigned()->notNull(),
                'demand_id' => $this->bigInteger()->unsigned()->notNull(),
                'allocated_amount' => $this->decimal(12, 2)->notNull(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
            $this->createIndex('uq_payment_demand', 'fee_payment_allocations', ['payment_id', 'demand_id'], true);
        }

        if ($this->db->schema->getTableSchema('fee_refunds', true) === null) {
            $this->createTable('fee_refunds', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'payment_id' => $this->bigInteger()->unsigned()->notNull(),
                'refund_reference' => $this->string(100)->notNull()->unique(),
                'refund_amount' => $this->decimal(12, 2)->notNull(),
                'refund_mode' => $this->string(30)->notNull(),
                'refund_status' => $this->string(20)->notNull()->defaultValue('PENDING'),
                'reason' => $this->string(255)->notNull(),
                'approved_by' => $this->bigInteger(),
                'approved_at' => $this->dateTime(),
                'refunded_at' => $this->dateTime(),
                'created_by' => $this->bigInteger()->notNull(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
        }

        if ($this->db->schema->getTableSchema('fee_refund_allocations', true) === null) {
            $this->createTable('fee_refund_allocations', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'refund_id' => $this->bigInteger()->unsigned()->notNull(),
                'payment_allocation_id' => $this->bigInteger()->unsigned()->notNull(),
                'amount' => $this->decimal(12, 2)->notNull(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
            $this->createIndex('uq_refund_allocation', 'fee_refund_allocations', ['refund_id', 'payment_allocation_id'], true);
        }

        if ($this->db->schema->getTableSchema('fee_notifications', true) === null) {
            $this->createTable('fee_notifications', [
                'id' => $this->bigPrimaryKey()->unsigned(),
                'student_fee_account_id' => $this->bigInteger()->unsigned()->notNull(),
                'demand_id' => $this->bigInteger()->unsigned(),
                'notification_type' => $this->string(30)->notNull(),
                'channel' => $this->string(20)->notNull(),
                'recipient' => $this->string(255)->notNull(),
                'message_reference' => $this->string(150),
                'status' => $this->string(20)->notNull()->defaultValue('QUEUED'),
                'scheduled_at' => $this->dateTime(),
                'sent_at' => $this->dateTime(),
                'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            ]);
        }

        if ($this->db->schema->getTableSchema('fee_receipt_sequences', true) === null) {
            $this->createTable('fee_receipt_sequences', [
                'fiscal_year' => $this->string(16)->notNull(),
                'last_number' => $this->bigInteger()->unsigned()->notNull()->defaultValue(0),
                'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
                'PRIMARY KEY (fiscal_year)',
            ]);
        }
    }

    private function seedDefaultFeeHeads(): void
    {
        $defaults = [
            ['ADM', 'Admission Fee', 'One-time student admission charge', 0, 0],
            ['REG', 'Registration Fee', 'Enrollment and registration processing charge', 0, 0],
            ['TUT', 'Tuition Fee', 'Standard coaching tuition fee', 1, 1],
            ['EXM', 'Examination Fee', 'Internal test series and examination charge', 0, 1],
            ['MAT', 'Study Material Fee', 'Printed modules, books, and worksheets', 0, 0],
            ['LAB', 'Laboratory Fee', 'Practical laboratory facility fee', 0, 1],
        ];

        $now = date('Y-m-d H:i:s');
        foreach ($defaults as [$code, $name, $desc, $recurring, $refundable]) {
            $exists = (new \yii\db\Query())->from('fee_heads')->where(['fee_head_code' => $code])->exists($this->db);
            if (!$exists) {
                $this->insert('fee_heads', [
                    'fee_head_code' => $code,
                    'fee_head_name' => $name,
                    'description' => $desc,
                    'is_recurring' => $recurring,
                    'is_refundable' => $refundable,
                    'status' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    private function seedRbacPermissions(): void
    {
        if ($this->db->schema->getTableSchema('auth_item', true) === null) {
            return;
        }

        $now = time();
        $items = [
            '/fees/*' => 'Fees module full route access',
            'manageFees' => 'Manage fee structures, student accounts, collections, and ledgers',
            'approveFeeConcession' => 'Approve scholarships, discounts, waivers, and fee adjustments',
            'approveFeeRefund' => 'Approve and complete student fee refunds',
        ];
        foreach ($items as $name => $desc) {
            $exists = (new \yii\db\Query())->from('auth_item')->where(['name' => $name])->exists($this->db);
            if (!$exists) {
                $this->insert('auth_item', [
                    'name' => $name,
                    'type' => 2,
                    'description' => $desc,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        if ($this->db->schema->getTableSchema('auth_item_child', true) !== null) {
            $links = [
                ['manager', '/fees/*'],
                ['manager', 'approveFeeConcession'],
                ['manager', 'approveFeeRefund'],
                ['manageFees', '/fees/*'],
            ];
            foreach ($links as [$parent, $child]) {
                $parentExists = (new \yii\db\Query())->from('auth_item')->where(['name' => $parent])->exists($this->db);
                $linkExists = (new \yii\db\Query())
                    ->from('auth_item_child')
                    ->where(['parent' => $parent, 'child' => $child])
                    ->exists($this->db);
                if ($parentExists && !$linkExists) {
                    $this->insert('auth_item_child', ['parent' => $parent, 'child' => $child]);
                }
            }
        }
    }
}
