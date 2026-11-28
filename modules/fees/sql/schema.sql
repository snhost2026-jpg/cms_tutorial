-- ==============================================================================
-- SargNexus Coaching CMS — Fee Management Module Schema (MySQL 8.0+)
-- ==============================================================================

SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS fee_heads (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_structures (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_structure_items (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_installment_templates (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS student_fee_accounts (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS student_fee_demands (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_adjustments (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_payments (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_payment_allocations (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_refunds (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_refund_allocations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    refund_id BIGINT UNSIGNED NOT NULL,
    payment_allocation_id BIGINT UNSIGNED NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_refund_allocation (refund_id, payment_allocation_id),
    CONSTRAINT fk_refund_allocation_refund FOREIGN KEY (refund_id) REFERENCES fee_refunds(id),
    CONSTRAINT fk_refund_allocation_payment FOREIGN KEY (payment_allocation_id) REFERENCES fee_payment_allocations(id),
    CONSTRAINT chk_refund_allocation_amount CHECK (amount > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_notifications (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS fee_receipt_sequences (
    fiscal_year VARCHAR(16) NOT NULL PRIMARY KEY,
    last_number BIGINT UNSIGNED NOT NULL DEFAULT 0,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO fee_heads (fee_head_code, fee_head_name, description, is_recurring, is_refundable, status) VALUES
('ADM', 'Admission Fee', 'One-time student admission charge', 0, 0, 1),
('REG', 'Registration Fee', 'Enrollment and registration processing charge', 0, 0, 1),
('TUT', 'Tuition Fee', 'Standard coaching tuition fee', 1, 1, 1),
('EXM', 'Examination Fee', 'Internal test series and examination charge', 0, 1, 1),
('MAT', 'Study Material Fee', 'Printed modules, books, and worksheets', 0, 0, 1),
('LAB', 'Laboratory Fee', 'Practical laboratory facility fee', 0, 1, 1);

SET FOREIGN_KEY_CHECKS = 1;
