<?php

declare(strict_types=1);

namespace app\modules\evaluation\services;

use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use app\modules\evaluation\enums\ResultStatus;
use app\modules\evaluation\models\EvalExamPaper;
use app\modules\evaluation\models\EvalMark;
use app\modules\evaluation\models\EvalMaster;
use app\modules\evaluation\models\EvalResult;
use DomainException;
use Yii;

/**
 * Pure calculation + competition ranking + transactional result publishing service.
 */
class ResultCalculationService
{
    /**
     * Pure deterministic calculation & ranking engine (easy to unit test without DB).
     *
     * Rules:
     * - Only papers with `counts_in_total = 1` participate in totals and pass/fail status.
     * - `EXEMPT` papers are ignored completely (excluded from `total_max` and `total_obtained`).
     * - Any counted paper with `WITHHELD` or `MALPRACTICE` -> `WITHHELD` (unranked).
     * - All non-exempt counted papers `ABSENT` -> `ABSENT` (unranked).
     * - All non-exempt counted papers (including `ABSENT`) contribute their `max_marks` to `total_max`.
     * - Only `PRESENT` papers contribute `marks_obtained + grace_marks` to `total_obtained`.
     * - Any `ABSENT` or failed (`effective < pass_marks`) counted paper -> `FAIL`; otherwise `PASS`.
     * - Competition ranking (1, 2, 2, 4) across `rank_in_batch` and per `section_id` (`rank_in_section`),
     *   for `PASS` and `FAIL` students only. Exact ties on `(percentage, total_obtained)` share rank.
     *
     * @param array<int, array{id:int, max_marks:float, pass_marks:?float, counts_in_total:int}> $papers
     * @param array<int, array<int, array{mark_status:int, marks_obtained:?float, grace_marks:float}>> $marksByStudent
     *        Indexed as `[student_id][paper_id] => row`
     * @param array<int, ?int> $sectionByStudent `[student_id => section_id]`
     * @return array<int, array{
     *   student_id:int,
     *   section_id:?int,
     *   total_obtained:?float,
     *   total_max:?float,
     *   percentage:?float,
     *   result_status:int,
     *   rank_in_section:?int,
     *   rank_in_batch:?int
     * }>
     */
    public static function computeForExam(array $papers, array $marksByStudent, array $sectionByStudent = []): array
    {
        $countedPapers = array_values(array_filter(
            $papers,
            static fn(array $p) => (int) ($p['counts_in_total'] ?? 1) === 1
        ));

        $results = [];
        foreach ($marksByStudent as $studentId => $studentMarks) {
            $studentId = (int) $studentId;
            $sectionId = isset($sectionByStudent[$studentId]) && $sectionByStudent[$studentId] !== null
                ? (int) $sectionByStudent[$studentId]
                : null;

            $hasWithheld = false;
            $hasFail = false;
            $nonExemptCount = 0;
            $absentCount = 0;
            $totalObtained = 0.0;
            $totalMax = 0.0;

            foreach ($countedPapers as $paper) {
                $pid = (int) $paper['id'];
                $maxMarks = (float) $paper['max_marks'];
                $passMarks = ($paper['pass_marks'] !== null && $paper['pass_marks'] !== '')
                    ? (float) $paper['pass_marks']
                    : null;

                $m = $studentMarks[$pid] ?? ['mark_status' => MarkStatus::ABSENT->value, 'marks_obtained' => null, 'grace_marks' => 0.0];
                $st = (int) ($m['mark_status'] ?? MarkStatus::ABSENT->value);

                if ($st === MarkStatus::EXEMPT->value) {
                    continue;
                }

                if ($st === MarkStatus::WITHHELD->value || $st === MarkStatus::MALPRACTICE->value) {
                    $hasWithheld = true;
                    break;
                }

                $nonExemptCount++;
                $totalMax += $maxMarks;

                if ($st === MarkStatus::ABSENT->value || $st === MarkStatus::PENDING->value) {
                    $absentCount++;
                    $hasFail = true;
                    continue;
                }

                if ($st === MarkStatus::PRESENT->value) {
                    $obtained = (float) ($m['marks_obtained'] ?? 0.0);
                    $grace = (float) ($m['grace_marks'] ?? 0.0);
                    $effective = $obtained + $grace;
                    $totalObtained += $effective;

                    if ($passMarks !== null && $effective < $passMarks) {
                        $hasFail = true;
                    }
                }
            }

            if ($hasWithheld) {
                $results[$studentId] = [
                    'student_id' => $studentId,
                    'section_id' => $sectionId,
                    'total_obtained' => null,
                    'total_max' => null,
                    'percentage' => null,
                    'result_status' => ResultStatus::WITHHELD->value,
                    'rank_in_section' => null,
                    'rank_in_batch' => null,
                ];
                continue;
            }

            if ($nonExemptCount > 0 && $absentCount === $nonExemptCount) {
                $results[$studentId] = [
                    'student_id' => $studentId,
                    'section_id' => $sectionId,
                    'total_obtained' => 0.00,
                    'total_max' => round($totalMax, 2),
                    'percentage' => 0.00,
                    'result_status' => ResultStatus::ABSENT->value,
                    'rank_in_section' => null,
                    'rank_in_batch' => null,
                ];
                continue;
            }

            $totalObtained = round($totalObtained, 2);
            $totalMax = round($totalMax, 2);
            $pct = $totalMax > 0 ? round(($totalObtained / $totalMax) * 100, 2) : 0.00;
            $status = $hasFail ? ResultStatus::FAIL->value : ResultStatus::PASS->value;

            $results[$studentId] = [
                'student_id' => $studentId,
                'section_id' => $sectionId,
                'total_obtained' => $totalObtained,
                'total_max' => $totalMax,
                'percentage' => $pct,
                'result_status' => $status,
                'rank_in_section' => null,
                'rank_in_batch' => null,
            ];
        }

        // Batch-wide competition ranking (1, 2, 2, 4) for PASS/FAIL only
        $eligible = array_values(array_filter(
            $results,
            static fn(array $r) => in_array($r['result_status'], [ResultStatus::PASS->value, ResultStatus::FAIL->value], true)
        ));

        self::assignCompetitionRanks($eligible, function (int $sid, int $rank) use (&$results) {
            $results[$sid]['rank_in_batch'] = $rank;
        });

        // Per-section competition ranking
        $bySection = [];
        foreach ($eligible as $r) {
            if ($r['section_id'] === null) {
                continue;
            }
            $bySection[(int) $r['section_id']][] = $r;
        }
        foreach ($bySection as $secRows) {
            self::assignCompetitionRanks($secRows, function (int $sid, int $rank) use (&$results) {
                $results[$sid]['rank_in_section'] = $rank;
            });
        }

        return $results;
    }

    /**
     * Competition ranking: equal (percentage, total_obtained) shares rank; next distinct value gets position + 1.
     *
     * @param array<int, array<string, mixed>> $rows
     */
    private static function assignCompetitionRanks(array $rows, callable $setter): void
    {
        usort($rows, static function (array $a, array $b): int {
            $cmp = ((float) $b['percentage']) <=> ((float) $a['percentage']);
            if ($cmp !== 0) {
                return $cmp;
            }
            $cmp2 = ((float) $b['total_obtained']) <=> ((float) $a['total_obtained']);
            if ($cmp2 !== 0) {
                return $cmp2;
            }
            return (int) $a['student_id'] <=> (int) $b['student_id'];
        });

        $currentRank = 0;
        $prevPct = null;
        $prevTot = null;

        foreach ($rows as $idx => $r) {
            $pct = number_format((float) $r['percentage'], 2, '.', '');
            $tot = number_format((float) $r['total_obtained'], 2, '.', '');
            if ($idx === 0 || $pct !== $prevPct || $tot !== $prevTot) {
                $currentRank = $idx + 1;
                $prevPct = $pct;
                $prevTot = $tot;
            }
            $setter((int) $r['student_id'], $currentRank);
        }
    }

    /**
     * Computes publish summary stats without writing to `eval_results`.
     *
     * @return array{total:int, pass:int, fail:int, absent:int, withheld:int}
     */
    public static function previewPublish(EvalMaster $exam): array
    {
        [$papersArr, $marksByStudent, $sectionByStudent] = self::loadExamInputs($exam);
        $computed = self::computeForExam($papersArr, $marksByStudent, $sectionByStudent);

        $summary = ['total' => count($computed), 'pass' => 0, 'fail' => 0, 'absent' => 0, 'withheld' => 0];
        foreach ($computed as $r) {
            match ((int) $r['result_status']) {
                ResultStatus::PASS->value => $summary['pass']++,
                ResultStatus::FAIL->value => $summary['fail']++,
                ResultStatus::ABSENT->value => $summary['absent']++,
                ResultStatus::WITHHELD->value => $summary['withheld']++,
                default => null,
            };
        }
        return $summary;
    }

    /**
     * Validates all papers are verified, computes results, and writes `eval_results` atomically.
     *
     * @return array{total:int, pass:int, fail:int, absent:int, withheld:int}
     */
    public static function publishExam(EvalMaster $exam, int $adminUserId): array
    {
        if (!EvaluationPermissionService::isAdmin($adminUserId)) {
            throw new DomainException('Only admins can publish exam results.');
        }
        if ($exam->isLocked()) {
            throw new DomainException('Cannot re-publish a locked exam. Unlock it first.');
        }

        $papers = EvalExamPaper::find()->where(['exam_id' => (int) $exam->id])->all();
        if (empty($papers)) {
            throw new DomainException('Add at least one subject paper before publishing.');
        }

        foreach ($papers as $p) {
            if ((int) $p->entry_status !== PaperEntryStatus::VERIFIED->value) {
                throw new DomainException('All subject papers must be verified before the exam can be published.');
            }
        }

        [$papersArr, $marksByStudent, $sectionByStudent] = self::loadExamInputs($exam);
        if (empty($marksByStudent)) {
            throw new DomainException('No mark sheet entries exist to publish.');
        }

        $computed = self::computeForExam($papersArr, $marksByStudent, $sectionByStudent);
        $now = date('Y-m-d H:i:s');

        $tx = Yii::$app->db->beginTransaction();
        try {
            EvalResult::deleteAll(['exam_id' => (int) $exam->id]);

            $insertRows = [];
            $summary = ['total' => 0, 'pass' => 0, 'fail' => 0, 'absent' => 0, 'withheld' => 0];

            foreach ($computed as $r) {
                $insertRows[] = [
                    (int) $exam->id,
                    (int) $r['student_id'],
                    $r['section_id'],
                    $r['total_obtained'],
                    $r['total_max'],
                    $r['percentage'],
                    (int) $r['result_status'],
                    $r['rank_in_section'],
                    $r['rank_in_batch'],
                    $adminUserId,
                    $now,
                ];
                $summary['total']++;
                match ((int) $r['result_status']) {
                    ResultStatus::PASS->value => $summary['pass']++,
                    ResultStatus::FAIL->value => $summary['fail']++,
                    ResultStatus::ABSENT->value => $summary['absent']++,
                    ResultStatus::WITHHELD->value => $summary['withheld']++,
                    default => null,
                };
            }

            if (!empty($insertRows)) {
                Yii::$app->db->createCommand()->batchInsert(
                    EvalResult::tableName(),
                    [
                        'exam_id', 'student_id', 'section_id',
                        'total_obtained', 'total_max', 'percentage',
                        'result_status', 'rank_in_section', 'rank_in_batch',
                        'computed_by', 'computed_at',
                    ],
                    $insertRows
                )->execute();
            }

            $exam->status = ExamStatus::PUBLISHED->value;
            $exam->published_at = $now;
            $exam->published_by = $adminUserId;
            $exam->updated_by = $adminUserId;
            $exam->save(false, ['status', 'published_at', 'published_by', 'updated_by', 'updated_at']);

            $tx->commit();
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }

        return $summary;
    }

    /**
     * Loads normalized papers, marksByStudent, and sectionByStudent from DB.
     *
     * @return array{0:array, 1:array, 2:array}
     */
    private static function loadExamInputs(EvalMaster $exam): array
    {
        $papers = EvalExamPaper::find()->where(['exam_id' => (int) $exam->id])->all();
        $papersArr = [];
        $paperIds = [];
        foreach ($papers as $p) {
            $pid = (int) $p->id;
            $paperIds[] = $pid;
            $papersArr[] = [
                'id' => $pid,
                'max_marks' => (float) $p->max_marks,
                'pass_marks' => $p->pass_marks !== null && $p->pass_marks !== '' ? (float) $p->pass_marks : null,
                'counts_in_total' => (int) $p->counts_in_total,
            ];
        }

        $marksByStudent = [];
        $sectionByStudent = [];
        if (!empty($paperIds)) {
            $marks = EvalMark::find()->where(['paper_id' => $paperIds])->asArray()->all();
            foreach ($marks as $m) {
                $stuId = (int) $m['student_id'];
                $pid = (int) $m['paper_id'];
                $marksByStudent[$stuId][$pid] = [
                    'mark_status' => (int) $m['mark_status'],
                    'marks_obtained' => $m['marks_obtained'] !== null ? (float) $m['marks_obtained'] : null,
                    'grace_marks' => (float) ($m['grace_marks'] ?? 0),
                ];
                if (!array_key_exists($stuId, $sectionByStudent) && $m['section_id'] !== null) {
                    $sectionByStudent[$stuId] = (int) $m['section_id'];
                }
            }
        }

        return [$papersArr, $marksByStudent, $sectionByStudent];
    }
}
