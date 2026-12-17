# Evaluation Module (Offline Exam Marks)

The **Evaluation** module (`modules/evaluation/`) manages offline (paper) exam schedules, teacher mark sheets, verification, result calculation, and ranking without modifying or interfering with the online examination tables (`exams`, `exam_attempts`, etc.).

---

## Database Tables

Schema source of truth: [`eval_module_schema.sql`](eval_module_schema.sql) and migration [`migrations/m261215_000001_create_evaluation_tables.php`](migrations/m261215_000001_create_evaluation_tables.php).

| Table | Purpose |
|---|---|
| `eval_master` | Exam event (`title`, `exam_type`, `course_id`, `batch_id`, `start_date`, `end_date`, `status`, `published_at`, `published_by`, `remarks`, `unlock_reason`) |
| `eval_exam_papers` | Subject papers per exam (`exam_id`, `subject_id`, `exam_date`, `start_time`, `end_time`, `max_marks`, `pass_marks`, `counts_in_total`, `entry_status`, `assigned_teacher_id`, `remark`, `verified_by`, `verified_at`) |
| `eval_marks` | One row per active student per paper (`paper_id`, `student_id`, `section_id`, `mark_status`, `marks_obtained`, `grace_marks`, `is_pass`, `remarks`, `entered_by`, `entered_at`, `updated_by`, `updated_at`) |
| `eval_results` | Published per-student exam totals, percentages, overall status, and competition ranks (`exam_id`, `student_id`, `section_id`, `total_obtained`, `total_max`, `percentage`, `result_status`, `rank_in_section`, `rank_in_batch`) |

No foreign keys are used at the database layer; referential integrity and constraints are enforced in the ActiveRecord models and service classes.

---

## Code-Defined `TINYINT UNSIGNED` Enum Values

All option columns store raw `TINYINT UNSIGNED` integers. Their meanings live solely in backed PHP 8.1+ `int` enums under `modules/evaluation/enums/`.

### 1. Exam Type — `app\modules\evaluation\enums\ExamType` (`eval_master.exam_type`)
| Value | Case | Label |
|---|---|---|
| `1` | `UNIT_TEST` | Unit Test |
| `2` | `TERM` | Term Exam |
| `3` | `FINAL` | Final Exam |
| `4` | `PRACTICAL` | Practical |
| `5` | `INTERNAL` | Internal Assessment |

### 2. Exam Lifecycle Status — `app\modules\evaluation\enums\ExamStatus` (`eval_master.status`)
| Value | Case | Label | Tone |
|---|---|---|---|
| `0` | `DRAFT` | Draft | `neutral` |
| `1` | `MARKS_ENTRY` | Marks Entry | `info` |
| `2` | `VERIFIED` | Verified | `warn` |
| `3` | `PUBLISHED` | Published | `ok` |
| `4` | `LOCKED` | Locked | `brand` |

Lifecycle transitions: `DRAFT -> MARKS_ENTRY -> VERIFIED -> PUBLISHED -> LOCKED` (and admins may `UNLOCK` from `LOCKED` back to `PUBLISHED` with a mandatory `unlock_reason`).

### 3. Paper Entry Status — `app\modules\evaluation\enums\PaperEntryStatus` (`eval_exam_papers.entry_status`)
| Value | Case | Label | Tone |
|---|---|---|---|
| `0` | `PENDING` | Pending Entry | `warn` |
| `1` | `ENTERED` | Submitted for Verification | `info` |
| `2` | `VERIFIED` | Verified | `ok` |

Sending a paper back with a remark resets `entry_status` from `ENTERED` / `VERIFIED` to `PENDING` (`0`) so the teacher can edit and re-submit.

### 4. Mark Row Status — `app\modules\evaluation\enums\MarkStatus` (`eval_marks.mark_status`)
| Value | Case | Label | Notes |
|---|---|---|---|
| `0` | `PENDING` | Pending | Not yet entered |
| `1` | `PRESENT` | Present | Requires `marks_obtained` (`0..max_marks`) |
| `2` | `ABSENT` | Absent | Clears `marks_obtained` & `grace_marks`; counted in `total_max` |
| `3` | `EXEMPT` | Exempt | Ignored in totals and pass/fail evaluation |
| `4` | `WITHHELD` | Withheld | Sets overall student result to `WITHHELD` (unranked) |
| `5` | `MALPRACTICE` | Malpractice | Sets overall student result to `WITHHELD` (unranked) |

### 5. Exam Result Status — `app\modules\evaluation\enums\ResultStatus` (`eval_results.result_status`)
| Value | Case | Label | Rank Eligible |
|---|---|---|---|
| `0` | `PENDING` | Pending | No |
| `1` | `PASS` | Pass | Yes |
| `2` | `FAIL` | Fail | Yes |
| `3` | `ABSENT` | Absent | No |
| `4` | `WITHHELD` | Withheld | No |

---

## Permission Rules (`EvaluationPermissionService`)

All UI visibility, controller actions, JSON endpoints (`marks/save-batch`, `marks/mark-remaining-absent`, `marks/submit`), and tests use `app\modules\evaluation\services\EvaluationPermissionService::canEnterMarks()`, `canViewPaper()`, and `getAllowedSectionIds()`:

1. **Teaching Staff Gate**: Non-admin users must hold an active employee record (`emp_master.is_status = 1`) linked to `emp_info.employee_type = 'teaching'`. Non-teaching employees are denied access to `My Papers` and `Marks Entry` and cannot be assigned papers.
2. **Lifecycle Locks**:
   - If the exam status is `DRAFT` or `LOCKED`, **no one** (including admins) may enter or modify marks.
   - While not locked and not draft, admins (`SuperAdmin`, `admin`, `manageEvaluation`, `/evaluation/exam/*`) may view and edit any paper.
   - Teachers may edit only while exam status is `MARKS_ENTRY` **and** paper `entry_status` is `PENDING`.
3. **Teacher Assignment Resolution**:
   - **Override set** (`eval_exam_papers.assigned_teacher_id IS NOT NULL`): only that user (plus admins) may view/enter marks across all sections of the paper. The previously default-mapped teacher loses access immediately.
   - **Default mapped** (`eval_exam_papers.assigned_teacher_id IS NULL`): any active teaching employee mapped in `subject_assign` (`course_id`, `Batch_id`, `subject_code`, `section_id`, `employ_master_id`) may access and edit **only the student rows belonging to their mapped `section_id`(s)**.

---

## Calculation & Ranking Rules (`ResultCalculationService`)

- Only papers with `counts_in_total = 1` affect `total_obtained`, `total_max`, and `result_status`.
- `EXEMPT` papers are ignored completely (excluded from `total_max`).
- Any counted `WITHHELD` or `MALPRACTICE` paper marks the student `WITHHELD` (unranked).
- All non-exempt counted papers marked `ABSENT` yields `ABSENT` (unranked).
- All other non-exempt counted papers (including partial `ABSENT`) add their `max_marks` to `total_max`; `PRESENT` papers add `marks_obtained + grace_marks` to `total_obtained`.
- Percentage = `round((total_obtained / total_max) * 100, 2)`.
- Partial `ABSENT` or any counted paper with `marks_obtained + grace_marks < pass_marks` yields `FAIL`; otherwise `PASS` (`pass_marks = NULL` applies no paper pass/fail cutoff).
- Competition ranking (`1, 2, 2, 4`) on `(percentage DESC, total_obtained DESC)` assigns both `rank_in_section` and `rank_in_batch` for `PASS` and `FAIL` students only.

---

## How to Add a New Option Value

To add a new option value (for example, a new `ExamType` or `MarkStatus`):

1. **Enum**: Open the matching enum in `modules/evaluation/enums/` (e.g. `ExamType.php`) and add the new backed `int` case with a unique unused integer (never renumber existing values).
2. **Labels & Metadata**: Add the new case to `label()` (and `shortLabel()`, `tone()`, `icon()` where applicable). Because PHP enforces exhaustive `match` arms when returning, `php -l` / runtime calls will catch any missed method.
3. **Behavior (if status/calculation related)**: If adding a `MarkStatus` or `ResultStatus`, update `EvalMark::validateAgainstPaper()` / `MarkSheetService` / `ResultCalculationService::computeForExam()` explicitly and re-check `isRankEligible()`.
4. **Schema Comment Sync**: Update the corresponding `COMMENT '...'` note in [`eval_module_schema.sql`](eval_module_schema.sql) so DB documentation stays aligned.
5. **Verify**: Run `php vendor/bin/codecept run Unit evaluation` and add a test case covering the new option value.
