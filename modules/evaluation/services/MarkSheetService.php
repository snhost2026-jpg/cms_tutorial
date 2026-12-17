<?php

declare(strict_types=1);

namespace app\modules\evaluation\services;

use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use app\modules\evaluation\models\EvalExamPaper;
use app\modules\evaluation\models\EvalMark;
use app\modules\evaluation\models\EvalMaster;
use app\modules\student\models\StuMaster;
use DomainException;
use Yii;

/**
 * Handles mark sheet generation, batch autosave, verification, reassignment, and locking.
 */
class MarkSheetService
{
    /**
     * Generates missing `eval_marks` rows for every active student of the exam's course & batch
     * across every paper. Safe to re-run (only adds missing student rows, never overwrites existing).
     *
     * @return array{created:int, students:int, papers:int}
     */
    public static function generateMarkSheet(EvalMaster $exam, int $userId): array
    {
        if ($exam->isLocked()) {
            throw new DomainException('This exam is locked and cannot be modified.');
        }

        $papers = EvalExamPaper::find()->where(['exam_id' => (int) $exam->id])->all();
        if (empty($papers)) {
            throw new DomainException('Add at least one subject paper before starting marks entry.');
        }

        $students = StuMaster::find()
            ->select(['stu_master_id', 'stu_master_section_id'])
            ->where([
                'stu_master_course_id' => (int) $exam->course_id,
                'stu_master_batch_id' => (int) $exam->batch_id,
                'is_status' => StuMaster::STATUS_ACTIVE,
            ])
            ->asArray()
            ->all();

        if (empty($students)) {
            throw new DomainException('No active students are enrolled in this course and batch.');
        }

        $now = date('Y-m-d H:i:s');
        $created = 0;

        $tx = Yii::$app->db->beginTransaction();
        try {
            foreach ($papers as $paper) {
                $existingIds = EvalMark::find()
                    ->select('student_id')
                    ->where(['paper_id' => (int) $paper->id])
                    ->column();
                $existingMap = array_flip(array_map('intval', $existingIds));

                $rowsToInsert = [];
                foreach ($students as $stu) {
                    $sid = (int) $stu['stu_master_id'];
                    if (isset($existingMap[$sid])) {
                        continue;
                    }
                    $rowsToInsert[] = [
                        (int) $paper->id,
                        $sid,
                        $stu['stu_master_section_id'] !== null ? (int) $stu['stu_master_section_id'] : null,
                        MarkStatus::PENDING->value,
                        null,
                        0,
                        null,
                        null,
                        $now,
                    ];
                }

                if (!empty($rowsToInsert)) {
                    Yii::$app->db->createCommand()->batchInsert(
                        EvalMark::tableName(),
                        ['paper_id', 'student_id', 'section_id', 'mark_status', 'marks_obtained', 'grace_marks', 'is_pass', 'remarks', 'created_at'],
                        $rowsToInsert
                    )->execute();
                    $created += count($rowsToInsert);
                }
            }

            if ($exam->isDraft()) {
                $exam->status = ExamStatus::MARKS_ENTRY->value;
                $exam->updated_by = $userId;
                $exam->save(false, ['status', 'updated_by', 'updated_at']);
            }

            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }

        return [
            'created' => $created,
            'students' => count($students),
            'papers' => count($papers),
        ];
    }

    /**
     * Validates and saves a batch of mark rows for one paper, enforcing permissions per row/section.
     *
     * @param array<int, array<string, mixed>> $rows
     * @return array<string, mixed>
     */
    public static function saveBatch(EvalExamPaper $paper, array $rows, int $userId): array
    {
        if (!EvaluationPermissionService::canEnterMarks($paper, $userId)) {
            return [
                'ok' => false,
                'code' => 'REASSIGNED_OR_FORBIDDEN',
                'message' => 'You no longer have permission to edit marks for this paper.',
            ];
        }

        $isAdmin = EvaluationPermissionService::isAdmin($userId);
        $allowedSections = EvaluationPermissionService::getAllowedSectionIds($paper, $userId);
        $now = date('Y-m-d H:i:s');

        $savedIds = [];
        $errors = [];

        $tx = Yii::$app->db->beginTransaction();
        try {
            foreach ($rows as $row) {
                $markId = (int) ($row['id'] ?? 0);
                if ($markId <= 0) {
                    continue;
                }

                $mark = EvalMark::find()->where(['id' => $markId, 'paper_id' => (int) $paper->id])->one();
                if ($mark === null) {
                    $errors[(string) $markId] = 'Mark row not found.';
                    continue;
                }

                // Section-level ownership check for default mapped teachers
                if (is_array($allowedSections)) {
                    $secId = $mark->section_id !== null ? (int) $mark->section_id : null;
                    if ($secId === null || !in_array($secId, $allowedSections, true)) {
                        $errors[(string) $markId] = 'You are not mapped to this student\'s section.';
                        continue;
                    }
                }

                $mark->populateRelation('paper', $paper);
                $statusVal = isset($row['mark_status']) ? (int) $row['mark_status'] : (int) $mark->mark_status;
                $mark->mark_status = $statusVal;

                if ($statusVal === MarkStatus::PRESENT->value) {
                    $raw = $row['marks_obtained'] ?? null;
                    $mark->marks_obtained = ($raw === '' || $raw === null) ? null : $raw;
                    if ($isAdmin && array_key_exists('grace_marks', $row)) {
                        $g = $row['grace_marks'];
                        $mark->grace_marks = ($g === '' || $g === null) ? 0 : $g;
                    }
                } else {
                    $mark->marks_obtained = null;
                    $mark->grace_marks = 0;
                }

                if (array_key_exists('remarks', $row)) {
                    $mark->remarks = $row['remarks'] === '' ? null : (string) $row['remarks'];
                }

                if (!$mark->validate()) {
                    $firstErr = $mark->getFirstErrors();
                    $errors[(string) $markId] = reset($firstErr) ?: 'Invalid mark value.';
                    continue;
                }

                $mark->is_pass = $mark->computeIsPass($paper);
                if ($mark->entered_by === null && $statusVal !== MarkStatus::PENDING->value) {
                    $mark->entered_by = $userId;
                    $mark->entered_at = $now;
                }
                $mark->updated_by = $userId;
                $mark->updated_at = $now;

                $mark->save(false);
                $savedIds[$markId] = [
                    'id' => (int) $mark->id,
                    'mark_status' => (int) $mark->mark_status,
                    'marks_obtained' => $mark->marks_obtained !== null ? (float) $mark->marks_obtained : null,
                    'grace_marks' => (float) $mark->grace_marks,
                    'is_pass' => $mark->is_pass !== null ? (int) $mark->is_pass : null,
                    'updated_at' => $mark->updated_at,
                ];
            }
            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }

        $counts = $paper->getMarkProgressCounts($allowedSections);

        return [
            'ok' => empty($errors),
            'saved' => $savedIds,
            'errors' => $errors,
            'counts' => $counts,
            'saved_at' => date('H:i:s'),
        ];
    }

    /**
     * Marks all currently PENDING rows visible to the user (and optional section filter) as ABSENT.
     */
    public static function markRemainingAbsent(EvalExamPaper $paper, int $userId, ?int $sectionFilter = null): int
    {
        if (!EvaluationPermissionService::canEnterMarks($paper, $userId)) {
            throw new DomainException('You do not have permission to edit marks for this paper.');
        }

        $allowed = EvaluationPermissionService::getAllowedSectionIds($paper, $userId);
        $query = EvalMark::find()
            ->where([
                'paper_id' => (int) $paper->id,
                'mark_status' => MarkStatus::PENDING->value,
            ]);

        if (is_array($allowed)) {
            if (empty($allowed)) {
                return 0;
            }
            $query->andWhere(['section_id' => $allowed]);
        }

        if ($sectionFilter !== null && $sectionFilter > 0) {
            $query->andWhere(['section_id' => $sectionFilter]);
        }

        $now = date('Y-m-d H:i:s');
        $count = 0;
        $tx = Yii::$app->db->beginTransaction();
        try {
            foreach ($query->all() as $mark) {
                $mark->mark_status = MarkStatus::ABSENT->value;
                $mark->marks_obtained = null;
                $mark->grace_marks = 0;
                $mark->is_pass = null;
                if ($mark->entered_by === null) {
                    $mark->entered_by = $userId;
                    $mark->entered_at = $now;
                }
                $mark->updated_by = $userId;
                $mark->updated_at = $now;
                $mark->save(false);
                $count++;
            }
            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }

        return $count;
    }

    /**
     * Submits a paper for admin verification once all student rows have a non-PENDING status.
     */
    public static function submitForVerification(EvalExamPaper $paper, int $userId): void
    {
        if (!EvaluationPermissionService::canEnterMarks($paper, $userId)) {
            throw new DomainException('You do not have permission to submit this paper right now.');
        }

        $allowed = EvaluationPermissionService::getAllowedSectionIds($paper, $userId);
        $counts = $paper->getMarkProgressCounts($allowed);
        if ($counts['total'] === 0) {
            throw new DomainException('No student mark rows exist for this paper yet.');
        }
        if ($counts['pending'] > 0) {
            throw new DomainException("{$counts['pending']} student mark(s) are still pending. Complete all rows before submitting.");
        }

        $paper->entry_status = PaperEntryStatus::ENTERED->value;
        $paper->remark = null;
        $paper->save(false, ['entry_status', 'remark', 'updated_at']);
    }

    /**
     * Admin verifies a paper. Advances exam status to VERIFIED if all papers are verified.
     */
    public static function verifyPaper(EvalExamPaper $paper, int $adminUserId): void
    {
        if (!EvaluationPermissionService::isAdmin($adminUserId)) {
            throw new DomainException('Only admins can verify papers.');
        }
        $exam = $paper->exam;
        if (!$exam || $exam->isLocked()) {
            throw new DomainException('This exam is locked and cannot be verified.');
        }

        $counts = $paper->getMarkProgressCounts();
        if ($counts['pending'] > 0) {
            throw new DomainException("Cannot verify: {$counts['pending']} student mark(s) are still pending.");
        }

        $now = date('Y-m-d H:i:s');
        $tx = Yii::$app->db->beginTransaction();
        try {
            $paper->entry_status = PaperEntryStatus::VERIFIED->value;
            $paper->verified_by = $adminUserId;
            $paper->verified_at = $now;
            $paper->remark = null;
            $paper->save(false, ['entry_status', 'verified_by', 'verified_at', 'remark', 'updated_at']);

            // Advance exam status from MARKS_ENTRY to VERIFIED if every paper is now verified
            $remainingUnverified = EvalExamPaper::find()
                ->where(['exam_id' => (int) $exam->id])
                ->andWhere(['<>', 'entry_status', PaperEntryStatus::VERIFIED->value])
                ->count();

            if ((int) $remainingUnverified === 0 && $exam->isMarksEntry()) {
                $exam->status = ExamStatus::VERIFIED->value;
                $exam->updated_by = $adminUserId;
                $exam->save(false, ['status', 'updated_by', 'updated_at']);
            }
            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }
    }

    /**
     * Admin sends a paper back to PENDING with a remark so the teacher can edit and resubmit.
     */
    public static function sendBackPaper(EvalExamPaper $paper, int $adminUserId, string $remark): void
    {
        if (!EvaluationPermissionService::isAdmin($adminUserId)) {
            throw new DomainException('Only admins can send back papers.');
        }
        $exam = $paper->exam;
        if (!$exam || $exam->isLocked()) {
            throw new DomainException('This exam is locked and cannot be sent back.');
        }

        $remark = trim($remark);
        if ($remark === '') {
            throw new DomainException('Please enter a remark explaining what needs to be fixed.');
        }

        $tx = Yii::$app->db->beginTransaction();
        try {
            $paper->entry_status = PaperEntryStatus::PENDING->value;
            $paper->remark = mb_substr($remark, 0, 255);
            $paper->verified_by = null;
            $paper->verified_at = null;
            $paper->save(false, ['entry_status', 'remark', 'verified_by', 'verified_at', 'updated_at']);

            if ($exam->isVerified()) {
                $exam->status = ExamStatus::MARKS_ENTRY->value;
                $exam->updated_by = $adminUserId;
                $exam->save(false, ['status', 'updated_by', 'updated_at']);
            }
            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }
    }

    /**
     * Reassigns one or more papers to `$newTeacherUserId` (or NULL to reset to default subject_assign mapping).
     *
     * @param int[] $paperIds
     */
    public static function reassignPapers(array $paperIds, ?int $newTeacherUserId, int $adminUserId): int
    {
        if (!EvaluationPermissionService::isAdmin($adminUserId)) {
            throw new DomainException('Only admins can reassign papers.');
        }

        if ($newTeacherUserId !== null && !EvaluationPermissionService::isTeachingStaff($newTeacherUserId)) {
            throw new DomainException('Selected user must be an active teaching staff member.');
        }

        $now = date('Y-m-d H:i:s');
        $updated = 0;

        $tx = Yii::$app->db->beginTransaction();
        try {
            $papers = EvalExamPaper::find()->with('exam')->where(['id' => array_map('intval', $paperIds)])->all();
            foreach ($papers as $paper) {
                if ($paper->exam && $paper->exam->isLocked()) {
                    throw new DomainException('Cannot reassign papers in a locked exam.');
                }
                if ($newTeacherUserId === null) {
                    $paper->assigned_teacher_id = null;
                    $paper->assigned_by = null;
                    $paper->assigned_at = null;
                } else {
                    $paper->assigned_teacher_id = $newTeacherUserId;
                    $paper->assigned_by = $adminUserId;
                    $paper->assigned_at = $now;
                }
                $paper->save(false, ['assigned_teacher_id', 'assigned_by', 'assigned_at', 'updated_at']);
                $updated++;
            }
            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }

        return $updated;
    }

    public static function lockExam(EvalMaster $exam, int $adminUserId): void
    {
        if (!EvaluationPermissionService::isAdmin($adminUserId)) {
            throw new DomainException('Only admins can lock exams.');
        }
        if (!$exam->isPublished()) {
            throw new DomainException('Only published exams can be locked.');
        }
        $exam->status = ExamStatus::LOCKED->value;
        $exam->updated_by = $adminUserId;
        $exam->save(false, ['status', 'updated_by', 'updated_at']);
    }

    public static function unlockExam(EvalMaster $exam, int $adminUserId, string $reason): void
    {
        if (!EvaluationPermissionService::isAdmin($adminUserId)) {
            throw new DomainException('Only admins can unlock exams.');
        }
        if (!$exam->isLocked()) {
            throw new DomainException('Only locked exams can be unlocked.');
        }
        $reason = trim($reason);
        if ($reason === '') {
            throw new DomainException('Please enter a clear reason for unlocking this exam.');
        }

        $exam->status = ExamStatus::PUBLISHED->value;
        $exam->unlock_reason = mb_substr($reason, 0, 255);
        $exam->updated_by = $adminUserId;
        $exam->save(false, ['status', 'unlock_reason', 'updated_by', 'updated_at']);
    }
}
