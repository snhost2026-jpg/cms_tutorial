-- Post-evaluation SQL changes: Evaluation RBAC + Academic Holidays + Notice module.
-- MySQL 5.7+ / MariaDB 10.3+, InnoDB, utf8mb4.
-- Safe to run directly in phpMyAdmin / MySQL CLI (uses IF NOT EXISTS and INSERT IGNORE).

SET NAMES utf8mb4;

-- ============================================================================
-- 1. Evaluation Module RBAC Permissions (matches m261215_000001_create_evaluation_tables)
-- ============================================================================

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

-- ============================================================================
-- 2. Academic Holiday Submodule (`holidays`) & RBAC (matches m261217_000001)
-- ============================================================================

CREATE TABLE IF NOT EXISTS `holidays` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`        VARCHAR(150) NOT NULL,
  `holiday_date` DATE         NOT NULL,
  `end_date`     DATE         NULL,
  `holiday_type` VARCHAR(30)  NOT NULL DEFAULT 'public',
  `is_active`    TINYINT(1)   NOT NULL DEFAULT 1,
  `description`  VARCHAR(255) NULL,
  `created_by`   INT UNSIGNED NULL,
  `updated_by`   INT UNSIGNED NULL,
  `created_at`   INT          NOT NULL,
  `updated_at`   INT          NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_holidays_date` (`holiday_date`),
  KEY `idx_holidays_active_date` (`is_active`, `holiday_date`),
  UNIQUE KEY `uq_holidays_date_title` (`holiday_date`, `title`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `auth_item` (`name`, `type`, `description`, `created_at`, `updated_at`) VALUES
  ('/academic/holiday/*',      2, 'Full access to manage academic holidays', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/academic/holiday/index',  2, 'View academic holidays list',             UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/academic/holiday/create', 2, 'Create academic holiday',                 UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/academic/holiday/update', 2, 'Update academic holiday',                 UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/academic/holiday/delete', 2, 'Delete academic holiday',                 UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/academic/holiday/list',   2, 'Fetch academic holidays as JSON',         UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT IGNORE INTO `auth_item_child` (`parent`, `child`)
SELECT p.name, c.name
FROM (
  SELECT 'SuperAdmin'     AS parent_name, '/academic/holiday/*'     AS child_name UNION ALL
  SELECT 'admin',                         '/academic/holiday/*'     UNION ALL
  SELECT 'manageAcademic',                '/academic/holiday/*'     UNION ALL
  SELECT 'employee',                      '/academic/holiday/index' UNION ALL
  SELECT 'employee',                      '/academic/holiday/list'  UNION ALL
  SELECT 'Student',                       '/academic/holiday/index' UNION ALL
  SELECT 'Student',                       '/academic/holiday/list'
) m
INNER JOIN `auth_item` p ON p.name = m.parent_name
INNER JOIN `auth_item` c ON c.name = m.child_name;

-- ============================================================================
-- 3. Notice Module (`notices`) & RBAC (matches m261217_000002)
-- ============================================================================

CREATE TABLE IF NOT EXISTS `notices` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`        VARCHAR(180) NOT NULL,
  `body`         TEXT         NOT NULL,
  `audience`     VARCHAR(20)  NOT NULL DEFAULT 'all',
  `priority`     VARCHAR(20)  NOT NULL DEFAULT 'normal',
  `is_pinned`    TINYINT(1)   NOT NULL DEFAULT 0,
  `status`       VARCHAR(20)  NOT NULL DEFAULT 'published',
  `published_at` DATETIME     NULL,
  `expires_at`   DATE         NULL,
  `created_by`   INT UNSIGNED NULL,
  `updated_by`   INT UNSIGNED NULL,
  `created_at`   INT          NOT NULL,
  `updated_at`   INT          NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_notices_feed` (`status`, `audience`, `is_pinned`, `published_at`),
  KEY `idx_notices_expires` (`expires_at`),
  KEY `idx_notices_creator` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `auth_item` (`name`, `type`, `description`, `created_at`, `updated_at`) VALUES
  ('manageNotice',              2, 'Full management of all notices across the institution',                      UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('createNotice',              2, 'Allow an active employee to create notices and edit/delete their own notices', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/notice/*',                 2, 'Full access to Notice module routes',                                        UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/notice/notice/index',      2, 'View Notice Board',                                                          UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/notice/notice/view',       2, 'Read a notice',                                                              UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/notice/notice/list',       2, 'Fetch visible notices as JSON',                                              UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/notice/notice/create',     2, 'Create a notice',                                                            UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/notice/notice/update',     2, 'Edit a notice',                                                              UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/notice/notice/delete',     2, 'Delete a notice',                                                            UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
  ('/notice/notice/toggle-pin', 2, 'Pin or unpin a notice',                                                      UNIX_TIMESTAMP(), UNIX_TIMESTAMP());

INSERT IGNORE INTO `auth_item_child` (`parent`, `child`)
SELECT p.name, c.name
FROM (
  SELECT 'manageNotice' AS parent_name, '/notice/*'              AS child_name UNION ALL
  SELECT 'SuperAdmin',                  'manageNotice'           UNION ALL
  SELECT 'SuperAdmin',                  '/notice/*'              UNION ALL
  SELECT 'admin',                       'manageNotice'           UNION ALL
  SELECT 'admin',                       '/notice/*'              UNION ALL
  SELECT 'createNotice',                '/notice/notice/create'  UNION ALL
  SELECT 'createNotice',                '/notice/notice/update'  UNION ALL
  SELECT 'createNotice',                '/notice/notice/delete'  UNION ALL
  SELECT 'employee',                    '/notice/notice/index'   UNION ALL
  SELECT 'employee',                    '/notice/notice/view'    UNION ALL
  SELECT 'employee',                    '/notice/notice/list'    UNION ALL
  SELECT 'Student',                     '/notice/notice/index'   UNION ALL
  SELECT 'Student',                     '/notice/notice/view'    UNION ALL
  SELECT 'Student',                     '/notice/notice/list'
) m
INNER JOIN `auth_item` p ON p.name = m.parent_name
INNER JOIN `auth_item` c ON c.name = m.child_name;
