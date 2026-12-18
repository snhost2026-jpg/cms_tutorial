-- Evaluation module: marks for OFFLINE (paper) exams.
-- MySQL 5.7+ / MariaDB 10.3+, InnoDB, utf8mb4.
-- Follows the other modules: no foreign keys, IF NOT EXISTS, INT UNSIGNED ids.
-- The existing online-exam tables (exams, exam_attempts, ...) are not touched.
--
-- Option columns are TINYINT UNSIGNED. The meaning of each value lives in the
-- application code (modules/evaluation/enums/*), not in the database.
--
-- Links to existing tables (by id, enforced in the model rules, not by FKs):
--   course_id   -> courses.id          batch_id   -> batches.id
--   section_id  -> sections.id         subject_id -> subjects.id
--   student_id  -> stu_master.stu_master_id
--   *_by        -> user id

SET NAMES utf8mb4;

-- 1. The exam event ---------------------------------------------------------

CREATE TABLE IF NOT EXISTS `eval_master` (
  `id`              INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `title`           VARCHAR(150)     NOT NULL,
  `exam_type`       TINYINT UNSIGNED NOT NULL DEFAULT 2 COMMENT 'code-defined: 1 UNIT_TEST, 2 TERM, 3 FINAL, 4 PRACTICAL, 5 INTERNAL',
  `course_id`       INT UNSIGNED     NOT NULL,
  `batch_id`        INT UNSIGNED     NOT NULL,
  `start_date`      DATE             NULL,
  `end_date`        DATE             NULL,
  `status`          TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'code-defined: 0 DRAFT, 1 MARKS_ENTRY, 2 VERIFIED, 3 PUBLISHED, 4 LOCKED',
  `published_at`    DATETIME         NULL,
  `published_by`    INT UNSIGNED     NULL,
  `remarks`         VARCHAR(255)     NULL,
  `unlock_reason`   VARCHAR(255)     NULL COMMENT 'Required reason recorded when an admin unlocks a LOCKED exam',
  `created_by`      INT UNSIGNED     NULL,
  `created_at`      DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by`      INT UNSIGNED     NULL,
  `updated_at`      DATETIME         NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_eval_master_class`  (`course_id`, `batch_id`),
  KEY `idx_eval_master_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Papers: which subjects are examined, with what maximum marks -----------

CREATE TABLE IF NOT EXISTS `eval_exam_papers` (
  `id`                  INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `exam_id`             INT UNSIGNED     NOT NULL,
  `subject_id`          INT UNSIGNED     NOT NULL,
  `exam_date`           DATE             NULL,
  `start_time`          TIME             NULL,
  `end_time`            TIME             NULL,
  `max_marks`           DECIMAL(6,2)     NOT NULL,
  `pass_marks`          DECIMAL(6,2)     NULL,
  `counts_in_total`     TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '0 = shown but excluded from total, 1 = counted',
  `entry_status`        TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'code-defined: 0 PENDING, 1 ENTERED, 2 VERIFIED',
  `assigned_teacher_id` INT UNSIGNED     NULL COMMENT 'Admin override. NULL = teaching staff mapped in subject_assign per section',
  `assigned_by`         INT UNSIGNED     NULL,
  `assigned_at`         DATETIME         NULL,
  `remark`              VARCHAR(255)     NULL COMMENT 'Send-back remark from admin to teacher',
  `verified_by`         INT UNSIGNED     NULL,
  `verified_at`         DATETIME         NULL,
  `created_by`          INT UNSIGNED     NULL,
  `created_at`          DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`          DATETIME         NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_eval_papers_exam_subject` (`exam_id`, `subject_id`),
  KEY `idx_eval_papers_subject` (`subject_id`),
  KEY `idx_eval_papers_teacher` (`assigned_teacher_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Marks: one row per student per paper -----------------------------------

CREATE TABLE IF NOT EXISTS `eval_marks` (
  `id`             INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `paper_id`       INT UNSIGNED     NOT NULL,
  `student_id`     INT UNSIGNED     NOT NULL COMMENT 'stu_master.stu_master_id',
  `section_id`     INT UNSIGNED     NULL COMMENT 'Section at the time the sheet was generated',
  `mark_status`    TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'code-defined: 0 PENDING, 1 PRESENT, 2 ABSENT, 3 EXEMPT, 4 WITHHELD, 5 MALPRACTICE',
  `marks_obtained` DECIMAL(6,2)     NULL,
  `grace_marks`    DECIMAL(5,2)     NOT NULL DEFAULT 0,
  `is_pass`        TINYINT UNSIGNED NULL COMMENT 'NULL = not evaluated, 0 = fail, 1 = pass',
  `remarks`        VARCHAR(255)     NULL,
  `entered_by`     INT UNSIGNED     NULL,
  `entered_at`     DATETIME         NULL,
  `updated_by`     INT UNSIGNED     NULL,
  `updated_at`     DATETIME         NULL ON UPDATE CURRENT_TIMESTAMP,
  `created_at`     DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_eval_marks_paper_student` (`paper_id`, `student_id`),
  KEY `idx_eval_marks_student` (`student_id`),
  KEY `idx_eval_marks_section` (`paper_id`, `section_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Results: one summary row per student per exam (written when published) -

CREATE TABLE IF NOT EXISTS `eval_results` (
  `id`              INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `exam_id`         INT UNSIGNED     NOT NULL,
  `student_id`      INT UNSIGNED     NOT NULL,
  `section_id`      INT UNSIGNED     NULL,
  `total_obtained`  DECIMAL(8,2)     NULL,
  `total_max`       DECIMAL(8,2)     NULL,
  `percentage`      DECIMAL(5,2)     NULL,
  `result_status`   TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'code-defined: 0 PENDING, 1 PASS, 2 FAIL, 3 ABSENT, 4 WITHHELD',
  `rank_in_section` INT UNSIGNED     NULL,
  `rank_in_batch`   INT UNSIGNED     NULL,
  `computed_by`     INT UNSIGNED     NULL,
  `computed_at`     DATETIME         NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_eval_results_exam_student` (`exam_id`, `student_id`),
  KEY `idx_eval_results_student` (`student_id`),
  KEY `idx_eval_results_rank` (`exam_id`, `rank_in_batch`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Evaluation RBAC permissions (idempotent for direct SQL import) ---------

INSERT IGNORE INTO `auth_item` (`name`, `type`, `description`, `created_at`, `updated_at`) VALUES
  ('manageEvaluation',   2, 'Full admin management of Offline Evaluation exams, papers, verification, publish, and locking', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/evaluation/*',      2, 'All Evaluation module routes',        UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/evaluation/exam/*', 2, 'Evaluation admin exam routes',        UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/evaluation/paper/*',2, 'Evaluation teacher My Papers routes', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/evaluation/marks/*',2, 'Evaluation marks entry routes',       UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT IGNORE INTO `auth_item_child` (`parent`, `child`)
SELECT p.name, c.name
FROM (
  SELECT 'SuperAdmin' AS parent_name, 'manageEvaluation'    AS child_name UNION ALL
  SELECT 'SuperAdmin',                '/evaluation/*'       UNION ALL
  SELECT 'admin',                     'manageEvaluation'    UNION ALL
  SELECT 'admin',                     '/evaluation/*'       UNION ALL
  SELECT 'employee',                  '/evaluation/paper/*' UNION ALL
  SELECT 'employee',                  '/evaluation/marks/*'
) m
INNER JOIN `auth_item` p ON p.name = m.parent_name
INNER JOIN `auth_item` c ON c.name = m.child_name;
