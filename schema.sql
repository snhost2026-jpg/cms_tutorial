-- ==============================================================================
-- SARGNEXUS CMS - Database Schema & RBAC Initial Seed
-- ==============================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------------------------
-- Table structure for `user`
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(150) NOT NULL UNIQUE,
  `auth_key` VARCHAR(32) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `password_reset_token` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(150) NOT NULL,
  `status` SMALLINT NOT NULL DEFAULT 10,
  `is_temporary` TINYINT(1) NOT NULL DEFAULT 0,
  `expires_at` INT DEFAULT NULL,
  `created_at` INT NOT NULL,
  `updated_at` INT NOT NULL,
  `otp_code` VARCHAR(10) DEFAULT NULL,
  `otp_expiry` DATETIME DEFAULT NULL,
  `otp_verified` TINYINT(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_user_temp_expiry` (`is_temporary`, `expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for `user_login_history`
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `user_login_history`;
CREATE TABLE `user_login_history` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `login_at` DATETIME DEFAULT NULL,
  `logout_at` DATETIME DEFAULT NULL,
  `ip_address` VARCHAR(50) DEFAULT NULL,
  `user_agent` TEXT DEFAULT NULL,
  `location` VARCHAR(255) DEFAULT NULL,
  `session_id` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `logout_reason` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_login_history_user_id` (`user_id`),
  CONSTRAINT `fk_user_login_history_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for `auth_rule`
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `auth_rule`;
CREATE TABLE `auth_rule` (
  `name` VARCHAR(64) NOT NULL,
  `data` BLOB,
  `created_at` INT DEFAULT NULL,
  `updated_at` INT DEFAULT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for `auth_item`
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `auth_item`;
CREATE TABLE `auth_item` (
  `name` VARCHAR(64) NOT NULL,
  `type` SMALLINT NOT NULL,
  `description` TEXT,
  `rule_name` VARCHAR(64) DEFAULT NULL,
  `data` BLOB,
  `created_at` INT DEFAULT NULL,
  `updated_at` INT DEFAULT NULL,
  PRIMARY KEY (`name`),
  KEY `idx_auth_item_type` (`type`),
  CONSTRAINT `fk_auth_item_rule_name` FOREIGN KEY (`rule_name`) REFERENCES `auth_rule` (`name`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for `auth_item_child`
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `auth_item_child`;
CREATE TABLE `auth_item_child` (
  `parent` VARCHAR(64) NOT NULL,
  `child` VARCHAR(64) NOT NULL,
  PRIMARY KEY (`parent`,`child`),
  KEY `fk_auth_item_child_child` (`child`),
  CONSTRAINT `fk_auth_item_child_parent` FOREIGN KEY (`parent`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_auth_item_child_child` FOREIGN KEY (`child`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for `auth_assignment`
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `auth_assignment`;
CREATE TABLE `auth_assignment` (
  `item_name` VARCHAR(64) NOT NULL,
  `user_id` VARCHAR(64) NOT NULL,
  `created_at` INT DEFAULT NULL,
  PRIMARY KEY (`item_name`,`user_id`),
  KEY `idx_auth_assignment_user_id` (`user_id`),
  CONSTRAINT `fk_auth_assignment_item_name` FOREIGN KEY (`item_name`) REFERENCES `auth_item` (`name`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for `menu` (mdmsoft/yii2-admin)
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `menu`;
CREATE TABLE `menu` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(128) NOT NULL,
  `parent` INT DEFAULT NULL,
  `route` VARCHAR(255) DEFAULT NULL,
  `order` INT DEFAULT NULL,
  `data` BLOB,
  PRIMARY KEY (`id`),
  KEY `fk_menu_parent` (`parent`),
  CONSTRAINT `fk_menu_parent` FOREIGN KEY (`parent`) REFERENCES `menu` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Initial Seed Data: Roles, Permissions, Routes
-- ------------------------------------------------------------------------------
-- 1 = Role, 2 = Permission / Route
INSERT INTO `auth_item` (`name`, `type`, `description`, `created_at`, `updated_at`) VALUES
('SuperAdmin', 1, 'Super Administrator with unrestricted access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('admin', 1, 'Administrator with full management access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('manager', 1, 'Manager access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('employee', 1, 'Standard employee access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('hr', 1, 'Human Resources access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('Student', 1, 'Student portal access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/*', 2, 'Full application route access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/rights/*', 2, 'Rights / RBAC management routes', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/users/*', 2, 'Users module routes', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/user/*', 2, 'User CRUD routes', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/auth-assignment/*', 2, 'Role and route assignment routes', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/site/*', 2, 'Public and common site routes', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('manageRbac', 2, 'Manage RBAC and user assignments capability', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('viewOwnProfile', 2, 'View own profile capability', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/academic/*', 2, 'Academic module full route access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/academic/attendance/*', 2, 'Student attendance routes', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/course/*', 2, 'Course directory routes', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/employee/*', 2, 'Employee module full route access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/student/*', 2, 'Student module full route access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/exam/*', 2, 'Online Exam module full route access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/exam/take/*', 2, 'Student take exam portal routes', UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- Assign wildcard and permissions to SuperAdmin, admin, manager, employee, and Student
INSERT INTO `auth_item_child` (`parent`, `child`) VALUES
('SuperAdmin', '/*'),
('SuperAdmin', 'manageRbac'),
('admin', '/*'),
('admin', 'manageRbac'),
('manager', '/rights/*'),
('manager', '/users/*'),
('manager', '/academic/*'),
('manager', '/course/*'),
('manager', '/employee/*'),
('manager', '/student/*'),
('manager', 'manageRbac'),
('employee', '/site/*'),
('employee', '/academic/attendance/*'),
('employee', 'viewOwnProfile'),
('Student', '/site/*'),
('Student', '/exam/take/*');

-- ------------------------------------------------------------------------------
-- Default SuperAdmin User: admin / Admin@12345
-- ------------------------------------------------------------------------------
-- Verified 60-char bcrypt hash for 'Admin@12345'
INSERT INTO `user` (`id`, `username`, `auth_key`, `password_hash`, `email`, `status`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'q9bYVb3M7N_pLt5mZ91R0k8Xw4T2vAs6', '$2y$13$mMkJlAFIP5pXRt6oev41v.Y/.lShQ2e4Nux09Y/mPpr46YQ6Gg.0S', 'admin@sargnexus.com', 10, UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

-- Assign SuperAdmin & admin roles to admin user
INSERT INTO `auth_assignment` (`item_name`, `user_id`, `created_at`) VALUES
('SuperAdmin', '1', UNIX_TIMESTAMP()),
('admin', '1', UNIX_TIMESTAMP());

-- ------------------------------------------------------------------------------
-- Table structure for Academic Module: courses, subjects, batches, sections
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `sections`;
DROP TABLE IF EXISTS `batches`;
DROP TABLE IF EXISTS `subjects`;
DROP TABLE IF EXISTS `courses`;

CREATE TABLE `courses` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) DEFAULT NULL,
  `code` VARCHAR(50) DEFAULT NULL,
  `description` TEXT,
  `fee_amount` DECIMAL(12,2) DEFAULT NULL,
  `active` TINYINT(1) DEFAULT 1,
  `created_by` INT DEFAULT NULL,
  `created_at` INT NOT NULL,
  `updated_by` INT DEFAULT NULL,
  `updated_at` INT NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `subjects` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `course_id` INT DEFAULT NULL,
  `name` VARCHAR(160) DEFAULT NULL,
  `code` VARCHAR(50) DEFAULT NULL,
  `created_by` INT DEFAULT NULL,
  `created_at` INT NOT NULL,
  `updated_by` INT DEFAULT NULL,
  `updated_at` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-subjects-course_id` (`course_id`),
  CONSTRAINT `fk-subjects-course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `batches` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `course_id` INT DEFAULT NULL,
  `name` VARCHAR(150) DEFAULT NULL,
  `start_date` DATE DEFAULT NULL,
  `end_date` DATE DEFAULT NULL,
  `capacity` INT DEFAULT NULL,
  `created_by` INT DEFAULT NULL,
  `created_at` INT NOT NULL,
  `updated_by` INT DEFAULT NULL,
  `updated_at` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-batches-course_id` (`course_id`),
  CONSTRAINT `fk-batches-course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sections` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `course_id` INT DEFAULT NULL,
  `batch_id` INT DEFAULT NULL,
  `name` VARCHAR(70) DEFAULT NULL,
  `created_by` INT DEFAULT NULL,
  `created_at` INT NOT NULL,
  `updated_by` INT DEFAULT NULL,
  `updated_at` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx-sections-course_id` (`course_id`),
  KEY `idx-sections-batch_id` (`batch_id`),
  CONSTRAINT `fk-sections-course_id` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk-sections-batch_id` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for Student Module: stu_info, stu_master
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `stu_master`;
DROP TABLE IF EXISTS `stu_info`;

CREATE TABLE `stu_info` (
  `stu_info_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `stu_unique_id` VARCHAR(30) DEFAULT NULL,
  `stu_info_stu_master_id` INT UNSIGNED DEFAULT NULL,
  `application_no` VARCHAR(50) DEFAULT NULL,
  `stu_title` VARCHAR(15) DEFAULT NULL,
  `stu_first_name` VARCHAR(150) DEFAULT NULL,
  `stu_middle_name` VARCHAR(150) DEFAULT NULL,
  `stu_last_name` VARCHAR(150) DEFAULT NULL,
  `stu_gender` VARCHAR(20) DEFAULT NULL,
  `stu_dob` DATE DEFAULT NULL,
  `stu_birthplace` VARCHAR(100) DEFAULT NULL,
  `stu_religion` VARCHAR(50) DEFAULT NULL,
  `stu_aadhaar` VARCHAR(12) DEFAULT NULL,
  `stu_mobile_no` VARCHAR(15) DEFAULT NULL,
  `stu_whatsapp_no` VARCHAR(15) DEFAULT NULL,
  `stu_email_id` VARCHAR(150) DEFAULT NULL,
  `stu_admission_date` DATE DEFAULT NULL,
  `father_name` VARCHAR(100) DEFAULT NULL,
  `father_mobile` VARCHAR(15) DEFAULT NULL,
  `father_whatsapp` VARCHAR(15) DEFAULT NULL,
  `father_email` VARCHAR(150) DEFAULT NULL,
  `father_occupation` VARCHAR(100) DEFAULT NULL,
  `mother_name` VARCHAR(100) DEFAULT NULL,
  `mother_mobile` VARCHAR(15) DEFAULT NULL,
  `mother_whatsapp` VARCHAR(15) DEFAULT NULL,
  `mother_email` VARCHAR(150) DEFAULT NULL,
  `mother_occupation` VARCHAR(100) DEFAULT NULL,
  `guardian_name` VARCHAR(100) DEFAULT NULL,
  `guardian_relation` VARCHAR(30) DEFAULT NULL,
  `guardian_mobile` VARCHAR(15) DEFAULT NULL,
  `address_line` VARCHAR(255) DEFAULT NULL,
  `city` VARCHAR(80) DEFAULT NULL,
  `state` VARCHAR(80) DEFAULT NULL,
  `pincode` VARCHAR(10) DEFAULT NULL,
  `prev_school_name` VARCHAR(150) DEFAULT NULL,
  `prev_class` VARCHAR(30) DEFAULT NULL,
  `emergency_contact_name` VARCHAR(100) DEFAULT NULL,
  `emergency_contact_phone` VARCHAR(15) DEFAULT NULL,
  `Profile_image` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`stu_info_id`),
  UNIQUE KEY `uq_stu_info_unique_id` (`stu_unique_id`),
  UNIQUE KEY `uq_stu_info_aadhaar` (`stu_aadhaar`),
  UNIQUE KEY `uq_stu_info_email` (`stu_email_id`),
  KEY `idx_stu_info_master` (`stu_info_stu_master_id`),
  KEY `idx_stu_info_name` (`stu_first_name`, `stu_last_name`),
  KEY `idx_stu_info_mobile` (`stu_mobile_no`),
  KEY `idx_stu_info_dob` (`stu_dob`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `stu_master` (
  `stu_master_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `stu_master_stu_info_id` INT UNSIGNED DEFAULT NULL,
  `stu_master_user_id` INT UNSIGNED DEFAULT NULL,
  `stu_master_course_id` INT UNSIGNED DEFAULT NULL,
  `stu_master_batch_id` INT UNSIGNED DEFAULT NULL,
  `stu_master_section_id` INT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `is_status` SMALLINT NOT NULL DEFAULT 1,
  PRIMARY KEY (`stu_master_id`),
  KEY `idx_stu_master_info` (`stu_master_stu_info_id`),
  KEY `idx_stu_master_user` (`stu_master_user_id`),
  KEY `idx_stu_master_course` (`stu_master_course_id`),
  KEY `idx_stu_master_batch` (`stu_master_batch_id`),
  KEY `idx_stu_master_section` (`stu_master_section_id`),
  KEY `idx_stu_master_status` (`is_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for Employee Module: emp_info, emp_master
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `emp_master`;
DROP TABLE IF EXISTS `emp_info`;

CREATE TABLE `emp_info` (
  `emp_info_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `emp_info_emp_master_id` INT UNSIGNED DEFAULT NULL,
  `employee_code` VARCHAR(32) DEFAULT NULL,
  `emp_application_no` VARCHAR(50) DEFAULT NULL,
  `emp_title` VARCHAR(15) DEFAULT NULL,
  `emp_first_name` VARCHAR(150) DEFAULT NULL,
  `emp_middle_name` VARCHAR(150) DEFAULT NULL,
  `emp_last_name` VARCHAR(150) DEFAULT NULL,
  `emp_gender` VARCHAR(20) DEFAULT NULL,
  `emp_dob` DATE DEFAULT NULL,
  `emp_birthplace` VARCHAR(100) DEFAULT NULL,
  `emp_religion` VARCHAR(50) DEFAULT NULL,
  `emp_aadhaar` VARCHAR(12) DEFAULT NULL,
  `emp_mobile_no` VARCHAR(30) DEFAULT NULL,
  `emp_whatsapp_no` VARCHAR(15) DEFAULT NULL,
  `emp_email_id` VARCHAR(150) DEFAULT NULL,
  `emp_joining_date` DATE DEFAULT NULL,
  `emp_father_name` VARCHAR(100) DEFAULT NULL,
  `emp_father_mobile` VARCHAR(15) DEFAULT NULL,
  `emp_father_whatsapp` VARCHAR(15) DEFAULT NULL,
  `emp_father_email` VARCHAR(150) DEFAULT NULL,
  `emp_father_occupation` VARCHAR(100) DEFAULT NULL,
  `emp_mother_name` VARCHAR(100) DEFAULT NULL,
  `emp_mother_mobile` VARCHAR(15) DEFAULT NULL,
  `emp_mother_whatsapp` VARCHAR(15) DEFAULT NULL,
  `emp_mother_email` VARCHAR(150) DEFAULT NULL,
  `emp_mother_occupation` VARCHAR(100) DEFAULT NULL,
  `emp_guardian_name` VARCHAR(100) DEFAULT NULL,
  `emp_guardian_relation` VARCHAR(30) DEFAULT NULL,
  `emp_guardian_mobile` VARCHAR(15) DEFAULT NULL,
  `address_line` VARCHAR(255) DEFAULT NULL,
  `city` VARCHAR(80) DEFAULT NULL,
  `state` VARCHAR(80) DEFAULT NULL,
  `pincode` VARCHAR(10) DEFAULT NULL,
  `previous_employer_name` VARCHAR(150) DEFAULT NULL,
  `previous_designation` VARCHAR(100) DEFAULT NULL,
  `emergency_contact_name` VARCHAR(100) DEFAULT NULL,
  `emergency_contact_phone` VARCHAR(15) DEFAULT NULL,
  `employee_type` VARCHAR(20) NOT NULL,
  `designation` VARCHAR(100) DEFAULT NULL,
  `department` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`emp_info_id`),
  UNIQUE KEY `uq-emp-info-employee-code` (`employee_code`),
  UNIQUE KEY `uq-emp-info-master` (`emp_info_emp_master_id`),
  KEY `idx-emp-info-type` (`employee_type`),
  KEY `idx-emp-info-name` (`emp_first_name`, `emp_last_name`),
  KEY `idx-emp-info-mobile` (`emp_mobile_no`),
  KEY `idx-emp-info-dob` (`emp_dob`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `emp_master` (
  `emp_master_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `emp_master_emp_info_id` INT UNSIGNED DEFAULT NULL,
  `emp_master_user_id` INT UNSIGNED DEFAULT NULL,
  `created_at` INT NOT NULL,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `updated_at` INT NOT NULL,
  `updated_by` INT UNSIGNED DEFAULT NULL,
  `is_status` SMALLINT NOT NULL DEFAULT 1,
  PRIMARY KEY (`emp_master_id`),
  UNIQUE KEY `uq-emp-master-info` (`emp_master_emp_info_id`),
  KEY `idx-emp-master-user` (`emp_master_user_id`),
  KEY `idx-emp-master-status` (`is_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for Academic Attendance & Subject Assignment:
-- `student_attendance`, `subject_assign`
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `student_attendance`;
CREATE TABLE `student_attendance` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `student_id` INT UNSIGNED NOT NULL,
  `section_id` INT NOT NULL,
  `subject_id` INT NOT NULL,
  `attendance_date` DATE NOT NULL,
  `status` VARCHAR(10) NOT NULL,
  `marked_by` INT DEFAULT NULL,
  `created_at` INT NOT NULL,
  `updated_at` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq-student-attendance-session-student` (`attendance_date`, `section_id`, `subject_id`, `student_id`),
  KEY `idx-student-attendance-student-date` (`student_id`, `attendance_date`),
  CONSTRAINT `fk-student-attendance-student` FOREIGN KEY (`student_id`) REFERENCES `stu_master` (`stu_master_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk-student-attendance-section` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk-student-attendance-subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `subject_assign`;
CREATE TABLE `subject_assign` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `subject_code` VARCHAR(50) NOT NULL,
  `course_id` INT NOT NULL,
  `Batch_id` INT NOT NULL,
  `section_id` INT NOT NULL,
  `employ_master_id` INT UNSIGNED NOT NULL,
  `created_by` INT DEFAULT NULL,
  `created_at` INT NOT NULL,
  `updated_by` INT DEFAULT NULL,
  `updated_at` INT NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq-subject-assign-placement` (`subject_code`, `course_id`, `Batch_id`, `section_id`),
  KEY `idx-subject-assign-course` (`course_id`),
  KEY `idx-subject-assign-batch` (`Batch_id`),
  KEY `idx-subject-assign-section` (`section_id`),
  KEY `idx-subject-assign-employee` (`employ_master_id`),
  CONSTRAINT `fk-subject-assign-course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk-subject-assign-batch` FOREIGN KEY (`Batch_id`) REFERENCES `batches` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk-subject-assign-section` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk-subject-assign-employee` FOREIGN KEY (`employ_master_id`) REFERENCES `emp_master` (`emp_master_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------------------
-- Table structure for Timetable Module: `coaching_timetable`
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `coaching_timetable`;
CREATE TABLE `coaching_timetable` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `academic_session_id` INT NOT NULL,
  `course_id` INT NOT NULL,
  `batch_id` INT NOT NULL,
  `section_id` INT DEFAULT NULL,
  `subject_id` INT NOT NULL,
  `employee_id` INT NOT NULL,
  `day_of_week` TINYINT NOT NULL COMMENT '1=Monday, 2=Tuesday, 3=Wednesday, 4=Thursday, 5=Friday, 6=Saturday, 7=Sunday',
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `room_id` INT DEFAULT NULL,
  `class_type` ENUM('Theory', 'Practical', 'Revision', 'Test', 'Doubt Clearing') DEFAULT 'Theory',
  `effective_from` DATE NOT NULL,
  `effective_to` DATE DEFAULT NULL,
  `status` TINYINT NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `created_by` INT DEFAULT NULL,
  `updated_by` INT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CHECK (`day_of_week` BETWEEN 1 AND 7),
  CHECK (`start_time` < `end_time`),
  CHECK (`effective_to` IS NULL OR `effective_to` >= `effective_from`),
  INDEX `idx_batch_day` (`batch_id`, `day_of_week`),
  INDEX `idx_employee_day` (`employee_id`, `day_of_week`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `auth_item` (`name`, `type`, `description`, `created_at`, `updated_at`) VALUES
('/timetable/*', 2, 'Timetable module full route access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('manageTimetable', 2, 'Manage coaching weekly timetable capability', UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT IGNORE INTO `auth_item_child` (`parent`, `child`) VALUES
('manager', '/timetable/*'),
('manageTimetable', '/timetable/*');

-- ------------------------------------------------------------------------------
-- Table structure for Online Exam Module
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `exam_attempt_answers`;
DROP TABLE IF EXISTS `exam_attempts`;
DROP TABLE IF EXISTS `exam_question_map`;
DROP TABLE IF EXISTS `exams`;
DROP TABLE IF EXISTS `exam_questions`;

CREATE TABLE `exam_questions` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` INT DEFAULT NULL,
  `subject_id` INT DEFAULT NULL,
  `question_text` TEXT NOT NULL,
  `option_a` VARCHAR(500) NOT NULL,
  `option_b` VARCHAR(500) NOT NULL,
  `option_c` VARCHAR(500) DEFAULT NULL,
  `option_d` VARCHAR(500) DEFAULT NULL,
  `correct_option` CHAR(1) NOT NULL,
  `marks` DECIMAL(6,2) NOT NULL DEFAULT 1.00,
  `difficulty` VARCHAR(20) NOT NULL DEFAULT 'medium',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` INT DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_by` INT DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_exam_questions_course` (`course_id`),
  KEY `idx_exam_questions_subject` (`subject_id`),
  KEY `idx_exam_questions_difficulty` (`difficulty`),
  KEY `idx_exam_questions_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `exams` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT,
  `course_id` INT DEFAULT NULL,
  `batch_id` INT DEFAULT NULL,
  `section_id` INT DEFAULT NULL,
  `subject_id` INT DEFAULT NULL,
  `duration_minutes` INT DEFAULT NULL,
  `start_time` DATETIME DEFAULT NULL,
  `end_time` DATETIME DEFAULT NULL,
  `pass_percentage` DECIMAL(5,2) DEFAULT NULL,
  `shuffle_questions` TINYINT(1) NOT NULL DEFAULT 0,
  `show_result` TINYINT(1) NOT NULL DEFAULT 1,
  `status` VARCHAR(20) NOT NULL DEFAULT 'draft',
  `created_by` INT DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_by` INT DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_exams_course` (`course_id`),
  KEY `idx_exams_batch` (`batch_id`),
  KEY `idx_exams_section` (`section_id`),
  KEY `idx_exams_subject` (`subject_id`),
  KEY `idx_exams_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `exam_question_map` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `exam_id` INT UNSIGNED NOT NULL,
  `question_id` INT UNSIGNED NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_exam_question_map` (`exam_id`, `question_id`),
  KEY `idx_exam_question_map_exam` (`exam_id`),
  KEY `idx_exam_question_map_question` (`question_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `exam_attempts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `exam_id` INT UNSIGNED NOT NULL,
  `user_id` INT NOT NULL,
  `stu_master_id` INT UNSIGNED DEFAULT NULL,
  `question_order` TEXT,
  `started_at` DATETIME NOT NULL,
  `submitted_at` DATETIME DEFAULT NULL,
  `duration_used_sec` INT NOT NULL DEFAULT 0,
  `total_questions` INT NOT NULL DEFAULT 0,
  `answered_count` INT NOT NULL DEFAULT 0,
  `correct_count` INT NOT NULL DEFAULT 0,
  `total_marks` DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  `obtained_marks` DECIMAL(8,2) NOT NULL DEFAULT 0.00,
  `percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `is_passed` TINYINT(1) DEFAULT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'in_progress',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_exam_attempts_exam_user` (`exam_id`, `user_id`),
  KEY `idx_exam_attempts_exam` (`exam_id`),
  KEY `idx_exam_attempts_user` (`user_id`),
  KEY `idx_exam_attempts_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `exam_attempt_answers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `attempt_id` INT UNSIGNED NOT NULL,
  `question_id` INT UNSIGNED NOT NULL,
  `selected_option` CHAR(1) DEFAULT NULL,
  `is_marked_review` TINYINT(1) NOT NULL DEFAULT 0,
  `is_correct` TINYINT(1) DEFAULT NULL,
  `marks_awarded` DECIMAL(6,2) NOT NULL DEFAULT 0.00,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_exam_attempt_answers` (`attempt_id`, `question_id`),
  KEY `idx_exam_attempt_answers_attempt` (`attempt_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `auth_item` (`name`, `type`, `description`, `created_at`, `updated_at`) VALUES
('manageExam', 2, 'Manage online exams and question bank', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/exam/*', 2, 'Online Exam module full route access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/exam/take/*', 2, 'Student take exam portal routes', UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT IGNORE INTO `auth_item_child` (`parent`, `child`) VALUES
('manager', '/exam/*'),
('manageExam', '/exam/*');

-- ------------------------------------------------------------------------------
-- Table structure for Fee Management Module (MySQL 8.0+)
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `fee_receipt_sequences`;
DROP TABLE IF EXISTS `fee_notifications`;
DROP TABLE IF EXISTS `fee_refund_allocations`;
DROP TABLE IF EXISTS `fee_refunds`;
DROP TABLE IF EXISTS `fee_payment_allocations`;
DROP TABLE IF EXISTS `fee_payments`;
DROP TABLE IF EXISTS `fee_adjustments`;
DROP TABLE IF EXISTS `student_fee_demands`;
DROP TABLE IF EXISTS `student_fee_accounts`;
DROP TABLE IF EXISTS `fee_installment_templates`;
DROP TABLE IF EXISTS `fee_structure_items`;
DROP TABLE IF EXISTS `fee_structures`;
DROP TABLE IF EXISTS `fee_heads`;

CREATE TABLE `fee_heads` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `fee_head_code` VARCHAR(30) NOT NULL,
  `fee_head_name` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) NULL,
  `is_recurring` TINYINT(1) NOT NULL DEFAULT 0,
  `is_refundable` TINYINT(1) NOT NULL DEFAULT 1,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_fee_head_code` (`fee_head_code`),
  CONSTRAINT `chk_fee_head_status` CHECK (`status` IN (0, 1)),
  CONSTRAINT `chk_fee_head_recurring` CHECK (`is_recurring` IN (0, 1)),
  CONSTRAINT `chk_fee_head_refundable` CHECK (`is_refundable` IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_structures` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `structure_name` VARCHAR(150) NOT NULL,
  `branch_id` BIGINT NULL,
  `course_id` BIGINT NOT NULL,
  `batch_id` BIGINT NULL,
  `academic_session_id` BIGINT NOT NULL,
  `fee_model` ENUM('FIXED', 'MONTHLY', 'BOTH') NOT NULL DEFAULT 'FIXED',
  `currency_code` CHAR(3) NOT NULL DEFAULT 'INR',
  `effective_from` DATE NOT NULL,
  `effective_to` DATE NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_by` BIGINT NULL,
  `updated_by` BIGINT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_fee_structure_lookup` (`course_id`, `batch_id`, `academic_session_id`, `status`),
  INDEX `idx_fee_structure_branch` (`branch_id`),
  CONSTRAINT `chk_fee_structure_dates` CHECK (`effective_to` IS NULL OR `effective_to` >= `effective_from`),
  CONSTRAINT `chk_fee_structure_status` CHECK (`status` IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_structure_items` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `fee_structure_id` BIGINT UNSIGNED NOT NULL,
  `fee_head_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `charge_frequency` ENUM('ONE_TIME', 'MONTHLY') NOT NULL DEFAULT 'ONE_TIME',
  `description` VARCHAR(255) NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_structure_head` (`fee_structure_id`, `fee_head_id`, `charge_frequency`),
  CONSTRAINT `fk_structure_item_structure` FOREIGN KEY (`fee_structure_id`) REFERENCES `fee_structures`(`id`),
  CONSTRAINT `fk_structure_item_head` FOREIGN KEY (`fee_head_id`) REFERENCES `fee_heads`(`id`),
  CONSTRAINT `chk_structure_item_amount` CHECK (`amount` >= 0),
  CONSTRAINT `chk_structure_item_status` CHECK (`status` IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_installment_templates` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `fee_structure_id` BIGINT UNSIGNED NOT NULL,
  `installment_no` INT NOT NULL,
  `installment_name` VARCHAR(100) NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `due_offset_days` INT NOT NULL DEFAULT 0,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_template_installment` (`fee_structure_id`, `installment_no`),
  CONSTRAINT `fk_template_structure` FOREIGN KEY (`fee_structure_id`) REFERENCES `fee_structures`(`id`),
  CONSTRAINT `chk_template_amount` CHECK (`amount` >= 0),
  CONSTRAINT `chk_template_days` CHECK (`due_offset_days` >= 0),
  CONSTRAINT `chk_template_status` CHECK (`status` IN (0, 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `student_fee_accounts` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_id` BIGINT NOT NULL,
  `fee_structure_id` BIGINT UNSIGNED NOT NULL,
  `branch_id` BIGINT NULL,
  `course_id` BIGINT NOT NULL,
  `batch_id` BIGINT NULL,
  `academic_session_id` BIGINT NOT NULL,
  `enrollment_date` DATE NOT NULL,
  `installment_mode` ENUM('PREDEFINED', 'CUSTOM') NOT NULL DEFAULT 'PREDEFINED',
  `billing_day` TINYINT UNSIGNED NULL,
  `status` ENUM('ACTIVE', 'COMPLETED', 'CANCELLED') NOT NULL DEFAULT 'ACTIVE',
  `remarks` VARCHAR(255) NULL,
  `created_by` BIGINT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_student_fee_account` (`student_id`, `academic_session_id`),
  INDEX `idx_student_fee_course` (`course_id`, `batch_id`),
  CONSTRAINT `fk_student_fee_structure` FOREIGN KEY (`fee_structure_id`) REFERENCES `fee_structures`(`id`),
  CONSTRAINT `chk_student_billing_day` CHECK (`billing_day` IS NULL OR `billing_day` BETWEEN 1 AND 31)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `student_fee_demands` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_fee_account_id` BIGINT UNSIGNED NOT NULL,
  `fee_head_id` BIGINT UNSIGNED NOT NULL,
  `installment_template_id` BIGINT UNSIGNED NULL,
  `demand_reference` VARCHAR(60) NOT NULL,
  `demand_name` VARCHAR(150) NOT NULL,
  `demand_amount` DECIMAL(12,2) NOT NULL,
  `due_date` DATE NOT NULL,
  `billing_period_start` DATE NULL,
  `billing_period_end` DATE NULL,
  `status` ENUM('ACTIVE', 'CANCELLED') NOT NULL DEFAULT 'ACTIVE',
  `remarks` VARCHAR(255) NULL,
  `created_by` BIGINT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_demand_reference` (`student_fee_account_id`, `demand_reference`),
  INDEX `idx_demand_due` (`due_date`, `status`),
  INDEX `idx_demand_account` (`student_fee_account_id`),
  CONSTRAINT `fk_demand_account` FOREIGN KEY (`student_fee_account_id`) REFERENCES `student_fee_accounts`(`id`),
  CONSTRAINT `fk_demand_head` FOREIGN KEY (`fee_head_id`) REFERENCES `fee_heads`(`id`),
  CONSTRAINT `fk_demand_template` FOREIGN KEY (`installment_template_id`) REFERENCES `fee_installment_templates`(`id`),
  CONSTRAINT `chk_demand_amount` CHECK (`demand_amount` >= 0),
  CONSTRAINT `chk_demand_period` CHECK (`billing_period_start` IS NULL OR `billing_period_end` IS NULL OR `billing_period_end` >= `billing_period_start`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_adjustments` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `demand_id` BIGINT UNSIGNED NOT NULL,
  `adjustment_type` ENUM('DISCOUNT', 'SCHOLARSHIP', 'WAIVER', 'CORRECTION') NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `reason` VARCHAR(255) NOT NULL,
  `approval_status` ENUM('PENDING', 'APPROVED', 'REJECTED') NOT NULL DEFAULT 'PENDING',
  `approved_by` BIGINT NULL,
  `approved_at` DATETIME NULL,
  `created_by` BIGINT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_adjustment_demand` (`demand_id`),
  INDEX `idx_adjustment_approval` (`approval_status`),
  CONSTRAINT `fk_adjustment_demand` FOREIGN KEY (`demand_id`) REFERENCES `student_fee_demands`(`id`),
  CONSTRAINT `chk_adjustment_amount` CHECK (`amount` <> 0),
  CONSTRAINT `chk_adjustment_direction` CHECK (
    (`adjustment_type` IN ('DISCOUNT', 'SCHOLARSHIP', 'WAIVER') AND `amount` < 0)
    OR `adjustment_type` = 'CORRECTION'
  )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_payments` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_fee_account_id` BIGINT UNSIGNED NOT NULL,
  `receipt_no` VARCHAR(60) NULL,
  `amount_paid` DECIMAL(12,2) NOT NULL,
  `payment_date` DATETIME NOT NULL,
  `payment_mode` ENUM('CASH', 'UPI', 'CARD', 'BANK_TRANSFER', 'CHEQUE', 'ONLINE') NOT NULL,
  `transaction_reference` VARCHAR(150) NULL,
  `payment_gateway` VARCHAR(50) NULL,
  `gateway_payment_id` VARCHAR(150) NULL,
  `payment_status` ENUM('PENDING', 'SUCCESS', 'FAILED', 'REVERSED') NOT NULL DEFAULT 'PENDING',
  `received_by` BIGINT NULL,
  `remarks` VARCHAR(255) NULL,
  `created_by` BIGINT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_receipt_no` (`receipt_no`),
  UNIQUE KEY `uq_gateway_payment` (`payment_gateway`, `gateway_payment_id`),
  INDEX `idx_payment_account` (`student_fee_account_id`),
  INDEX `idx_payment_date` (`payment_date`),
  INDEX `idx_payment_status` (`payment_status`),
  CONSTRAINT `fk_payment_account` FOREIGN KEY (`student_fee_account_id`) REFERENCES `student_fee_accounts`(`id`),
  CONSTRAINT `chk_payment_amount` CHECK (`amount_paid` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_payment_allocations` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `payment_id` BIGINT UNSIGNED NOT NULL,
  `demand_id` BIGINT UNSIGNED NOT NULL,
  `allocated_amount` DECIMAL(12,2) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_payment_demand` (`payment_id`, `demand_id`),
  INDEX `idx_allocation_demand` (`demand_id`),
  CONSTRAINT `fk_allocation_payment` FOREIGN KEY (`payment_id`) REFERENCES `fee_payments`(`id`),
  CONSTRAINT `fk_allocation_demand` FOREIGN KEY (`demand_id`) REFERENCES `student_fee_demands`(`id`),
  CONSTRAINT `chk_allocated_amount` CHECK (`allocated_amount` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_refunds` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `payment_id` BIGINT UNSIGNED NOT NULL,
  `refund_reference` VARCHAR(100) NOT NULL,
  `refund_amount` DECIMAL(12,2) NOT NULL,
  `refund_mode` ENUM('CASH', 'UPI', 'BANK_TRANSFER', 'ORIGINAL_METHOD') NOT NULL,
  `refund_status` ENUM('PENDING', 'APPROVED', 'COMPLETED', 'REJECTED') NOT NULL DEFAULT 'PENDING',
  `reason` VARCHAR(255) NOT NULL,
  `approved_by` BIGINT NULL,
  `approved_at` DATETIME NULL,
  `refunded_at` DATETIME NULL,
  `created_by` BIGINT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_refund_reference` (`refund_reference`),
  INDEX `idx_refund_payment` (`payment_id`),
  CONSTRAINT `fk_refund_payment` FOREIGN KEY (`payment_id`) REFERENCES `fee_payments`(`id`),
  CONSTRAINT `chk_refund_amount` CHECK (`refund_amount` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_refund_allocations` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `refund_id` BIGINT UNSIGNED NOT NULL,
  `payment_allocation_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(12,2) NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_refund_allocation` (`refund_id`, `payment_allocation_id`),
  CONSTRAINT `fk_refund_allocation_refund` FOREIGN KEY (`refund_id`) REFERENCES `fee_refunds`(`id`),
  CONSTRAINT `fk_refund_allocation_payment` FOREIGN KEY (`payment_allocation_id`) REFERENCES `fee_payment_allocations`(`id`),
  CONSTRAINT `chk_refund_allocation_amount` CHECK (`amount` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_notifications` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_fee_account_id` BIGINT UNSIGNED NOT NULL,
  `demand_id` BIGINT UNSIGNED NULL,
  `notification_type` ENUM('DUE_REMINDER', 'OVERDUE_REMINDER', 'PAYMENT_RECEIPT', 'REFUND_UPDATE') NOT NULL,
  `channel` ENUM('SMS', 'WHATSAPP', 'EMAIL') NOT NULL,
  `recipient` VARCHAR(255) NOT NULL,
  `message_reference` VARCHAR(150) NULL,
  `status` ENUM('QUEUED', 'SENT', 'DELIVERED', 'FAILED') NOT NULL DEFAULT 'QUEUED',
  `scheduled_at` DATETIME NULL,
  `sent_at` DATETIME NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_notification_queue` (`status`, `scheduled_at`),
  INDEX `idx_notification_account` (`student_fee_account_id`),
  CONSTRAINT `fk_notification_account` FOREIGN KEY (`student_fee_account_id`) REFERENCES `student_fee_accounts`(`id`),
  CONSTRAINT `fk_notification_demand` FOREIGN KEY (`demand_id`) REFERENCES `student_fee_demands`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_receipt_sequences` (
  `fiscal_year` VARCHAR(16) NOT NULL PRIMARY KEY,
  `last_number` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `fee_heads` (`fee_head_code`, `fee_head_name`, `description`, `is_recurring`, `is_refundable`, `status`) VALUES
('ADM', 'Admission Fee', 'One-time student admission charge', 0, 0, 1),
('REG', 'Registration Fee', 'Enrollment and registration processing charge', 0, 0, 1),
('TUT', 'Tuition Fee', 'Standard coaching tuition fee', 1, 1, 1),
('EXM', 'Examination Fee', 'Internal test series and examination charge', 0, 1, 1),
('MAT', 'Study Material Fee', 'Printed modules, books, and worksheets', 0, 0, 1),
('LAB', 'Laboratory Fee', 'Practical laboratory facility fee', 0, 1, 1);

INSERT IGNORE INTO `auth_item` (`name`, `type`, `description`, `created_at`, `updated_at`) VALUES
('/fees/*', 2, 'Fees module full route access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('manageFees', 2, 'Manage fee structures, student accounts, collections, and ledgers', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('approveFeeConcession', 2, 'Approve scholarships, discounts, waivers, and fee adjustments', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('approveFeeRefund', 2, 'Approve and complete student fee refunds', UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT IGNORE INTO `auth_item_child` (`parent`, `child`) VALUES
('manager', '/fees/*'),
('manager', 'approveFeeConcession'),
('manager', 'approveFeeRefund'),
('manageFees', '/fees/*');

-- ------------------------------------------------------------------------------
-- Table structure for Admission Module
-- ------------------------------------------------------------------------------
DROP TABLE IF EXISTS `admission_applications`;
DROP TABLE IF EXISTS `admission_enquiries`;

CREATE TABLE `admission_enquiries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `enquiry_no` VARCHAR(30) DEFAULT NULL,
  `student_name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `guardian_name` VARCHAR(100) DEFAULT NULL,
  `course_id` INT DEFAULT NULL,
  `previous_school` VARCHAR(150) DEFAULT NULL,
  `message` TEXT,
  `status` VARCHAR(20) NOT NULL DEFAULT 'new',
  `follow_up_date` DATE DEFAULT NULL,
  `staff_remarks` TEXT,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  `updated_by` INT DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admission_enquiries_no` (`enquiry_no`),
  KEY `idx_admission_enquiries_course` (`course_id`),
  KEY `idx_admission_enquiries_status` (`status`),
  KEY `idx_admission_enquiries_phone` (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `admission_applications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `application_no` VARCHAR(30) DEFAULT NULL,
  `enquiry_id` INT UNSIGNED DEFAULT NULL,
  `first_name` VARCHAR(150) NOT NULL,
  `middle_name` VARCHAR(150) DEFAULT NULL,
  `last_name` VARCHAR(150) DEFAULT NULL,
  `gender` VARCHAR(20) DEFAULT NULL,
  `dob` DATE DEFAULT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `whatsapp_no` VARCHAR(20) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `father_name` VARCHAR(100) DEFAULT NULL,
  `father_mobile` VARCHAR(20) DEFAULT NULL,
  `mother_name` VARCHAR(100) DEFAULT NULL,
  `guardian_name` VARCHAR(100) DEFAULT NULL,
  `address_line` VARCHAR(255) DEFAULT NULL,
  `city` VARCHAR(80) DEFAULT NULL,
  `state` VARCHAR(80) DEFAULT NULL,
  `pincode` VARCHAR(10) DEFAULT NULL,
  `prev_school_name` VARCHAR(150) DEFAULT NULL,
  `prev_class` VARCHAR(30) DEFAULT NULL,
  `course_id` INT DEFAULT NULL,
  `batch_id` INT DEFAULT NULL,
  `section_id` INT DEFAULT NULL,
  `admission_date` DATE DEFAULT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'pending',
  `remarks` TEXT,
  `stu_master_id` INT UNSIGNED DEFAULT NULL,
  `created_by` INT DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_by` INT DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admission_applications_no` (`application_no`),
  KEY `idx_admission_applications_enquiry` (`enquiry_id`),
  KEY `idx_admission_applications_course` (`course_id`),
  KEY `idx_admission_applications_batch` (`batch_id`),
  KEY `idx_admission_applications_status` (`status`),
  KEY `idx_admission_applications_student` (`stu_master_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `auth_item` (`name`, `type`, `description`, `created_at`, `updated_at`) VALUES
('manageAdmission', 2, 'Manage admission enquiries and applications', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
('/admission/*', 2, 'Admission module full route access', UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT IGNORE INTO `auth_item_child` (`parent`, `child`) VALUES
('manager', '/admission/*'),
('manageAdmission', '/admission/*');

-- ------------------------------------------------------------------------------
-- Sync Yii2 `migration` history table so future `php yii migrate` runs cleanly
-- ------------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `migration` (
  `version` VARCHAR(180) NOT NULL,
  `apply_time` INT DEFAULT NULL,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `migration` (`version`, `apply_time`) VALUES
('m000000_000000_base', UNIX_TIMESTAMP()),
('m240101_000001_create_user_and_login_history', UNIX_TIMESTAMP()),
('m240101_000002_create_rbac_tables', UNIX_TIMESTAMP()),
('m240101_000003_seed_rbac_and_admin_user', UNIX_TIMESTAMP()),
('m261126_000001_create_academic_tables', UNIX_TIMESTAMP()),
('m261127_000001_create_student_tables', UNIX_TIMESTAMP()),
('m261127_000002_create_student_attendance', UNIX_TIMESTAMP()),
('m261127_000003_create_employees_table', UNIX_TIMESTAMP()),
('m261127_000004_create_emp_info_table', UNIX_TIMESTAMP()),
('m261127_000005_split_emp_master_info', UNIX_TIMESTAMP()),
('m261127_000006_expand_emp_info_details', UNIX_TIMESTAMP()),
('m261128_000001_create_exam_tables', UNIX_TIMESTAMP()),
('m261128_000001_create_subject_assign_table', UNIX_TIMESTAMP()),
('m261128_000002_add_profile_image_to_student_info', UNIX_TIMESTAMP()),
('m261128_000003_create_coaching_timetable_table', UNIX_TIMESTAMP()),
('m261128_000004_create_fee_management_tables', UNIX_TIMESTAMP()),
('m261129_000001_create_admission_tables', UNIX_TIMESTAMP()),
('m261223_000001_add_temporary_user_columns_to_user', UNIX_TIMESTAMP());

SET FOREIGN_KEY_CHECKS = 1;
