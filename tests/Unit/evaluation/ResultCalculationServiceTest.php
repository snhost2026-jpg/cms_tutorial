<?php

declare(strict_types=1);

namespace tests\unit\evaluation;

use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\ResultStatus;
use app\modules\evaluation\services\ResultCalculationService;
use Codeception\Test\Unit;

class ResultCalculationServiceTest extends Unit
{
    public function testPassFailAndOptionalPaperExclusion(): void
    {
        $papers = [
            ['id' => 1, 'max_marks' => 100.0, 'pass_marks' => 40.0, 'counts_in_total' => 1],
            ['id' => 2, 'max_marks' => 100.0, 'pass_marks' => 40.0, 'counts_in_total' => 1],
            ['id' => 3, 'max_marks' => 50.0, 'pass_marks' => 20.0, 'counts_in_total' => 0], // Excluded from totals
        ];

        $marks = [
            // Passed both counted papers (even though optional paper 3 is failed)
            101 => [
                1 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 80.0, 'grace_marks' => 0.0],
                2 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 60.0, 'grace_marks' => 0.0],
                3 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 5.0, 'grace_marks' => 0.0],
            ],
            // Failed paper 2
            102 => [
                1 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 90.0, 'grace_marks' => 0.0],
                2 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 35.0, 'grace_marks' => 0.0],
                3 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 45.0, 'grace_marks' => 0.0],
            ],
        ];

        $res = ResultCalculationService::computeForExam($papers, $marks, [101 => 1, 102 => 1]);

        verify($res[101]['total_obtained'])->equals(140.0);
        verify($res[101]['total_max'])->equals(200.0);
        verify($res[101]['percentage'])->equals(70.0);
        verify($res[101]['result_status'])->equals(ResultStatus::PASS->value);

        verify($res[102]['total_obtained'])->equals(125.0);
        verify($res[102]['total_max'])->equals(200.0);
        verify($res[102]['percentage'])->equals(62.5);
        verify($res[102]['result_status'])->equals(ResultStatus::FAIL->value);
    }

    public function testPartialAbsenceCountsAllPapersInTotalMaxAndMarksFail(): void
    {
        $papers = [
            ['id' => 1, 'max_marks' => 100.0, 'pass_marks' => 35.0, 'counts_in_total' => 1],
            ['id' => 2, 'max_marks' => 100.0, 'pass_marks' => 35.0, 'counts_in_total' => 1],
            ['id' => 3, 'max_marks' => 100.0, 'pass_marks' => 35.0, 'counts_in_total' => 1],
        ];

        $marks = [
            // Absent in paper 3, present with 80 & 70 in papers 1 & 2 -> 150 / 300 = 50%, FAIL
            201 => [
                1 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 80.0, 'grace_marks' => 0.0],
                2 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 70.0, 'grace_marks' => 0.0],
                3 => ['mark_status' => MarkStatus::ABSENT->value, 'marks_obtained' => null, 'grace_marks' => 0.0],
            ],
            // Absent in all 3 -> ABSENT, unranked
            202 => [
                1 => ['mark_status' => MarkStatus::ABSENT->value, 'marks_obtained' => null, 'grace_marks' => 0.0],
                2 => ['mark_status' => MarkStatus::ABSENT->value, 'marks_obtained' => null, 'grace_marks' => 0.0],
                3 => ['mark_status' => MarkStatus::ABSENT->value, 'marks_obtained' => null, 'grace_marks' => 0.0],
            ],
        ];

        $res = ResultCalculationService::computeForExam($papers, $marks, [201 => 10, 202 => 10]);

        verify($res[201]['total_obtained'])->equals(150.0);
        verify($res[201]['total_max'])->equals(300.0);
        verify($res[201]['percentage'])->equals(50.0);
        verify($res[201]['result_status'])->equals(ResultStatus::FAIL->value);
        verify($res[201]['rank_in_batch'])->equals(1);
        verify($res[201]['rank_in_section'])->equals(1);

        verify($res[202]['total_obtained'])->equals(0.0);
        verify($res[202]['total_max'])->equals(300.0);
        verify($res[202]['result_status'])->equals(ResultStatus::ABSENT->value);
        verify($res[202]['rank_in_batch'])->null();
        verify($res[202]['rank_in_section'])->null();
    }

    public function testExemptWithheldGraceMarksAndNullPassMarks(): void
    {
        $papers = [
            ['id' => 1, 'max_marks' => 100.0, 'pass_marks' => 40.0, 'counts_in_total' => 1],
            ['id' => 2, 'max_marks' => 100.0, 'pass_marks' => null, 'counts_in_total' => 1], // No pass/fail rule
        ];

        $marks = [
            // Exempt in paper 1, 5 marks in paper 2 (pass_marks is NULL) -> 5/100 PASS
            301 => [
                1 => ['mark_status' => MarkStatus::EXEMPT->value, 'marks_obtained' => null, 'grace_marks' => 0.0],
                2 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 5.0, 'grace_marks' => 0.0],
            ],
            // 36 + 4 grace = 40 -> PASS (70 + 40 = 110 / 200 = 55%)
            302 => [
                1 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 36.0, 'grace_marks' => 4.0],
                2 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 70.0, 'grace_marks' => 0.0],
            ],
            // Withheld -> WITHHELD, unranked
            303 => [
                1 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 95.0, 'grace_marks' => 0.0],
                2 => ['mark_status' => MarkStatus::WITHHELD->value, 'marks_obtained' => null, 'grace_marks' => 0.0],
            ],
            // Malpractice -> WITHHELD, unranked
            304 => [
                1 => ['mark_status' => MarkStatus::MALPRACTICE->value, 'marks_obtained' => null, 'grace_marks' => 0.0],
                2 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 88.0, 'grace_marks' => 0.0],
            ],
        ];

        $res = ResultCalculationService::computeForExam($papers, $marks, [301 => 1, 302 => 1, 303 => 1, 304 => 1]);

        verify($res[301]['total_max'])->equals(100.0);
        verify($res[301]['total_obtained'])->equals(5.0);
        verify($res[301]['result_status'])->equals(ResultStatus::PASS->value);

        verify($res[302]['total_obtained'])->equals(110.0);
        verify($res[302]['percentage'])->equals(55.0);
        verify($res[302]['result_status'])->equals(ResultStatus::PASS->value);

        verify($res[303]['result_status'])->equals(ResultStatus::WITHHELD->value);
        verify($res[303]['rank_in_batch'])->null();

        verify($res[304]['result_status'])->equals(ResultStatus::WITHHELD->value);
        verify($res[304]['rank_in_batch'])->null();
    }

    public function testCompetitionRankingWithTiesAcrossBatchAndSections(): void
    {
        $papers = [
            ['id' => 1, 'max_marks' => 100.0, 'pass_marks' => 40.0, 'counts_in_total' => 1],
        ];

        // Scores across Sec A (1) and Sec B (2):
        // s1 (Sec A): 95 -> batch 1, secA 1
        // s2 (Sec A): 80 -> batch 2, secA 2 (tie!)
        // s3 (Sec B): 80 -> batch 2, secB 1 (tie in batch!)
        // s4 (Sec B): 70 -> batch 4, secB 2 (skips rank 3!)
        // s5 (Sec A): 30 -> FAIL -> still ranked: batch 5, secA 3
        // s6 (Sec A): ABSENT -> null ranks
        $marks = [
            1 => [1 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 95.0, 'grace_marks' => 0.0]],
            2 => [1 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 80.0, 'grace_marks' => 0.0]],
            3 => [1 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 80.0, 'grace_marks' => 0.0]],
            4 => [1 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 70.0, 'grace_marks' => 0.0]],
            5 => [1 => ['mark_status' => MarkStatus::PRESENT->value, 'marks_obtained' => 30.0, 'grace_marks' => 0.0]],
            6 => [1 => ['mark_status' => MarkStatus::ABSENT->value, 'marks_obtained' => null, 'grace_marks' => 0.0]],
        ];

        $sections = [1 => 10, 2 => 10, 3 => 20, 4 => 20, 5 => 10, 6 => 10];
        $res = ResultCalculationService::computeForExam($papers, $marks, $sections);

        verify($res[1]['rank_in_batch'])->equals(1);
        verify($res[1]['rank_in_section'])->equals(1);

        verify($res[2]['rank_in_batch'])->equals(2);
        verify($res[2]['rank_in_section'])->equals(2);

        verify($res[3]['rank_in_batch'])->equals(2);
        verify($res[3]['rank_in_section'])->equals(1);

        verify($res[4]['rank_in_batch'])->equals(4);
        verify($res[4]['rank_in_section'])->equals(2);

        verify($res[5]['result_status'])->equals(ResultStatus::FAIL->value);
        verify($res[5]['rank_in_batch'])->equals(5);
        verify($res[5]['rank_in_section'])->equals(3);

        verify($res[6]['result_status'])->equals(ResultStatus::ABSENT->value);
        verify($res[6]['rank_in_batch'])->null();
        verify($res[6]['rank_in_section'])->null();
    }
}
