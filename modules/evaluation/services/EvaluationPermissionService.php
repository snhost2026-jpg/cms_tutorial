<?php

declare(strict_types=1);

namespace app\modules\evaluation\services;

use app\components\AccessHelper;
use app\modules\academic\models\SubjectAssign;
use app\modules\course\models\Section;
use app\modules\employee\models\Employee;
use app\modules\employee\models\EmployeeInfo;
use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use app\modules\evaluation\models\EvalExamPaper;
use app\modules\evaluation\models\EvalMark;
use Yii;

/**
 * Canonical server-side authorization and teacher-resolution rules for the Evaluation module.
 *
 * Used by every UI screen, controller, JSON endpoint, and automated test.
 */
class EvaluationPermissionService
{
    /**
     * Checks whether a user ID holds admin evaluation privileges.
     */
    public static function isAdmin(int $userId): bool
    {
        if ($userId <= 0) {
            return false;
        }

        if (Yii::$app->has('authManager') && Yii::$app->authManager !== null) {
            $auth = Yii::$app->authManager;
            foreach (['SuperAdmin', 'admin', 'manageEvaluation', '/*'] as $item) {
                if ($auth->checkAccess($userId, $item)) {
                    return true;
                }
            }
            if (AccessHelper::checkRoute('/evaluation/exam/*', $userId)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Checks whether a user ID belongs to an ACTIVE employee whose employee_type is TEACHING.
     * Non-teaching staff are strictly excluded.
     */
    public static function isTeachingStaff(int $userId): bool
    {
        if ($userId <= 0) {
            return false;
        }

        return Employee::find()
            ->alias('e')
            ->innerJoinWith('info i')
            ->where([
                'e.emp_master_user_id' => $userId,
                'e.is_status' => Employee::STATUS_ACTIVE,
                'i.employee_type' => EmployeeInfo::TYPE_TEACHING,
            ])
            ->exists();
    }

    public static function isTeachingStaffOrAdmin(int $userId): bool
    {
        return self::isAdmin($userId) || self::isTeachingStaff($userId);
    }

    /**
     * Resolves default teaching-staff mappings from `subject_assign` for a paper's course, batch, and subject.
     *
     * @return array<int, array{user_id:int, name:string, employee_id:int, section_ids:int[], section_names:string[]}>
     */
    public static function resolveDefaultTeacherMappings(EvalExamPaper $paper): array
    {
        $exam = $paper->exam;
        $subject = $paper->subject;
        if (!$exam || !$subject) {
            return [];
        }

        $codes = array_values(array_unique(array_filter([
            $subject->code !== null && $subject->code !== '' ? (string) $subject->code : null,
            (string) $subject->id,
        ], static fn($v) => $v !== null && $v !== '')));

        if (empty($codes)) {
            return [];
        }

        $assignments = SubjectAssign::find()
            ->alias('sa')
            ->with(['employee.info', 'section'])
            ->where([
                'sa.course_id' => (int) $exam->course_id,
                'sa.Batch_id' => (int) $exam->batch_id,
                'sa.subject_code' => $codes,
            ])
            ->orderBy(['sa.section_id' => SORT_ASC])
            ->all();

        $byUser = [];
        foreach ($assignments as $sa) {
            $emp = $sa->employee;
            $info = $emp ? $emp->info : null;
            if (
                !$emp
                || (int) $emp->is_status !== Employee::STATUS_ACTIVE
                || empty($emp->emp_master_user_id)
                || !$info
                || $info->employee_type !== EmployeeInfo::TYPE_TEACHING
            ) {
                continue;
            }

            $uid = (int) $emp->emp_master_user_id;
            if (!isset($byUser[$uid])) {
                $name = trim($info->fullName) ?: ('Teacher #' . $emp->emp_master_id);
                if (!empty($info->employee_code)) {
                    $name .= ' (' . $info->employee_code . ')';
                }
                $byUser[$uid] = [
                    'user_id' => $uid,
                    'name' => $name,
                    'employee_id' => (int) $emp->emp_master_id,
                    'section_ids' => [],
                    'section_names' => [],
                ];
            }

            $secId = (int) $sa->section_id;
            if (!in_array($secId, $byUser[$uid]['section_ids'], true)) {
                $byUser[$uid]['section_ids'][] = $secId;
                $byUser[$uid]['section_names'][] = $sa->section ? $sa->section->name : ('Sec #' . $secId);
            }
        }

        return $byUser;
    }

    /**
     * Returns which section IDs a user is allowed to view/edit on a given paper:
     * - `null`: all sections (admin OR explicit assigned_teacher_id override match)
     * - `int[]` (non-empty): default mapped teacher's section IDs from subject_assign
     * - `[]`: no access
     *
     * @return int[]|null
     */
    public static function getAllowedSectionIds(EvalExamPaper $paper, int $userId): ?array
    {
        if ($userId <= 0) {
            return [];
        }

        if (self::isAdmin($userId)) {
            return null;
        }

        if (!self::isTeachingStaff($userId)) {
            return [];
        }

        if ($paper->assigned_teacher_id !== null) {
            return (int) $paper->assigned_teacher_id === $userId ? null : [];
        }

        $mappings = self::resolveDefaultTeacherMappings($paper);
        return $mappings[$userId]['section_ids'] ?? [];
    }

    /**
     * Read-only access check for viewing a paper or its marks.
     */
    public static function canViewPaper(EvalExamPaper $paper, int $userId): bool
    {
        $allowed = self::getAllowedSectionIds($paper, $userId);
        return $allowed === null || !empty($allowed);
    }

    /**
     * Single canonical server-side check: can `$userId` enter or modify marks on `$paper` (optionally for `$sectionId`)?
     */
    public static function canEnterMarks(EvalExamPaper $paper, int $userId, ?int $sectionId = null): bool
    {
        $exam = $paper->exam;
        if (!$exam) {
            return false;
        }

        $examStatus = (int) $exam->status;
        if ($examStatus === ExamStatus::LOCKED->value || $examStatus === ExamStatus::DRAFT->value) {
            return false;
        }

        if (self::isAdmin($userId)) {
            return true;
        }

        if (!self::isTeachingStaff($userId)) {
            return false;
        }

        if ($examStatus !== ExamStatus::MARKS_ENTRY->value) {
            return false;
        }

        if ((int) $paper->entry_status !== PaperEntryStatus::PENDING->value) {
            return false;
        }

        $allowed = self::getAllowedSectionIds($paper, $userId);
        if ($allowed === null) {
            return true;
        }
        if (empty($allowed)) {
            return false;
        }

        if ($sectionId !== null) {
            return in_array($sectionId, $allowed, true);
        }

        return true;
    }

    /**
     * Describes who currently holds a paper for Admin UI (Default mapped vs Admin override).
     *
     * @return array{is_override:bool, label:string, detail:string, teacher_ids:int[]}
     */
    public static function describePaperAssignment(EvalExamPaper $paper): array
    {
        if ($paper->assigned_teacher_id !== null) {
            $emp = $paper->assignedEmployee;
            $info = $emp ? $emp->info : null;
            $name = $info ? trim($info->fullName) : ($paper->assignedTeacher ? $paper->assignedTeacher->username : ('User #' . $paper->assigned_teacher_id));
            if ($info && !empty($info->employee_code)) {
                $name .= ' (' . $info->employee_code . ')';
            }
            return [
                'is_override' => true,
                'label' => $name,
                'detail' => 'Admin override (all sections)',
                'teacher_ids' => [(int) $paper->assigned_teacher_id],
            ];
        }

        $mappings = self::resolveDefaultTeacherMappings($paper);
        if (empty($mappings)) {
            return [
                'is_override' => false,
                'label' => 'Unassigned',
                'detail' => 'No teaching staff mapped in Subject Assignment',
                'teacher_ids' => [],
            ];
        }

        $parts = [];
        $ids = [];
        foreach ($mappings as $m) {
            $ids[] = $m['user_id'];
            $secText = !empty($m['section_names']) ? ('[' . implode(', ', $m['section_names']) . ']') : '';
            $parts[] = trim($m['name'] . ' ' . $secText);
        }

        return [
            'is_override' => false,
            'label' => implode(' · ', $parts),
            'detail' => 'Default (from Subject Assignment)',
            'teacher_ids' => $ids,
        ];
    }

    /**
     * Lists papers visible to a teacher, ordered with due/overdue first.
     *
     * @return array<int, array{
     *   paper:EvalExamPaper,
     *   allowed_sections:?array,
     *   section_labels:string[],
     *   entered:int,
     *   pending:int,
     *   total:int,
     *   can_edit:bool,
     *   is_overdue:bool,
     *   is_due_soon:bool
     * }>
     */
    public static function findVisiblePapersForTeacher(int $userId): array
    {
        if (!self::isTeachingStaffOrAdmin($userId)) {
            return [];
        }

        $papers = EvalExamPaper::find()
            ->alias('p')
            ->innerJoinWith('exam e')
            ->with(['exam.course', 'exam.batch', 'subject', 'assignedTeacher'])
            ->where(['>=', 'e.status', ExamStatus::MARKS_ENTRY->value])
            ->orderBy([
                new \yii\db\Expression('CASE WHEN p.exam_date IS NULL THEN 1 ELSE 0 END ASC'),
                'p.exam_date' => SORT_ASC,
                'p.id' => SORT_DESC,
            ])
            ->all();

        $today = date('Y-m-d');
        $soonCutoff = date('Y-m-d', strtotime('+3 days'));
        $sectionNames = Section::find()->select(['name', 'id'])->indexBy('id')->column();

        $out = [];
        foreach ($papers as $paper) {
            if (!self::canViewPaper($paper, $userId)) {
                continue;
            }
            $allowed = self::getAllowedSectionIds($paper, $userId);
            $counts = $paper->getMarkProgressCounts($allowed);
            $canEdit = self::canEnterMarks($paper, $userId);

            $secLabels = [];
            if (is_array($allowed)) {
                foreach ($allowed as $sid) {
                    if (isset($sectionNames[$sid])) {
                        $secLabels[] = $sectionNames[$sid];
                    }
                }
            }

            $isOverdue = $canEdit && $counts['pending'] > 0 && !empty($paper->exam_date) && $paper->exam_date < $today;
            $isDueSoon = $canEdit && $counts['pending'] > 0 && !empty($paper->exam_date) && $paper->exam_date >= $today && $paper->exam_date <= $soonCutoff;

            $out[] = [
                'paper' => $paper,
                'allowed_sections' => $allowed,
                'section_labels' => $secLabels,
                'entered' => $counts['entered'],
                'pending' => $counts['pending'],
                'total' => $counts['total'],
                'can_edit' => $canEdit,
                'is_overdue' => $isOverdue,
                'is_due_soon' => $isDueSoon,
            ];
        }

        // Prioritize editable pending papers (overdue first, then due soon, then rest)
        usort($out, static function ($a, $b) {
            $score = static function (array $row): int {
                if ($row['is_overdue']) return 0;
                if ($row['is_due_soon']) return 1;
                if ($row['can_edit']) return 2;
                return 3;
            };
            $sa = $score($a);
            $sb = $score($b);
            if ($sa !== $sb) {
                return $sa <=> $sb;
            }
            $da = $a['paper']->exam_date ?: '9999-12-31';
            $db = $b['paper']->exam_date ?: '9999-12-31';
            if ($da !== $db) {
                return strcmp($da, $db);
            }
            return (int) $a['paper']->id <=> (int) $b['paper']->id;
        });

        return $out;
    }
}
