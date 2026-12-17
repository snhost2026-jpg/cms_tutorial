<?php

declare(strict_types=1);

namespace tests\unit\academic;

use app\modules\academic\models\Holiday;
use app\modules\academic\models\HolidaySearch;
use Codeception\Test\Unit;
use Yii;

class HolidayTest extends Unit
{
    protected function _before(): void
    {
        Yii::$app->db->createCommand()->delete('holidays')->execute();
    }

    protected function _after(): void
    {
        Yii::$app->db->createCommand()->delete('holidays')->execute();
    }

    public function testValidationRejectsInvalidDateRangeAndDuplicates(): void
    {
        $bad = new Holiday([
            'title' => 'Invalid Range',
            'holiday_date' => '2026-05-10',
            'end_date' => '2026-05-08',
            'holiday_type' => Holiday::TYPE_PUBLIC,
            'is_active' => 1,
        ]);
        verify($bad->validate())->false();
        verify($bad->hasErrors('end_date'))->true();

        $good = new Holiday([
            'title' => 'Founders Day',
            'holiday_date' => '2026-05-10',
            'holiday_type' => Holiday::TYPE_ACADEMIC,
            'is_active' => 1,
        ]);
        verify($good->save())->true();

        $dup = new Holiday([
            'title' => 'Founders Day',
            'holiday_date' => '2026-05-10',
            'holiday_type' => Holiday::TYPE_PUBLIC,
            'is_active' => 1,
        ]);
        verify($dup->validate())->false();
        verify($dup->hasErrors('title'))->true();
    }

    public function testFetchForYearRangeUpcomingAndIsHoliday(): void
    {
        // Multi-day spanning across 2026 -> 2027 boundary
        (new Holiday([
            'title' => 'Winter Break',
            'holiday_date' => '2026-12-30',
            'end_date' => '2027-01-02',
            'holiday_type' => Holiday::TYPE_ACADEMIC,
            'is_active' => 1,
        ]))->save(false);

        (new Holiday([
            'title' => 'Republic Day',
            'holiday_date' => '2026-01-26',
            'holiday_type' => Holiday::TYPE_PUBLIC,
            'is_active' => 1,
        ]))->save(false);

        (new Holiday([
            'title' => 'Hidden Holiday',
            'holiday_date' => '2026-03-15',
            'holiday_type' => Holiday::TYPE_OTHER,
            'is_active' => 0,
        ]))->save(false);

        // 2026 expanded days: Jan 26 + Dec 30 + Dec 31 = 3 dates
        $y2026 = Holiday::fetchForYear(2026, true, true);
        verify(count($y2026))->equals(3);
        verify(array_column($y2026, 'date'))->equals(['2026-01-26', '2026-12-30', '2026-12-31']);

        // 2027 expanded days: Jan 01 + Jan 02 = 2 dates
        $y2027 = Holiday::fetchForYear(2027, true, true);
        verify(count($y2027))->equals(2);
        verify(array_column($y2027, 'date'))->equals(['2027-01-01', '2027-01-02']);

        // Non-expanded overlapping range
        $raw2027 = Holiday::fetchRange('2027-01-01', '2027-12-31', true, false);
        verify(count($raw2027))->equals(1);
        verify($raw2027[0]['title'])->equals('Winter Break');

        // Upcoming from 2026-12-31 still includes Winter Break (ends 2027-01-02)
        $upcoming = Holiday::fetchUpcoming(5, '2026-12-31');
        verify(count($upcoming))->equals(1);
        verify($upcoming[0]->title)->equals('Winter Break');

        // isHoliday check inside multi-day range and on inactive date
        $hit = Holiday::isHoliday('2027-01-01');
        verify($hit)->notNull();
        verify($hit->title)->equals('Winter Break');
        verify(Holiday::isHoliday('2026-03-15'))->null();
        verify(Holiday::isHoliday('2026-06-01'))->null();
    }

    public function testHolidaySearchFiltering(): void
    {
        (new Holiday(['title' => 'Spring Festival', 'holiday_date' => '2026-03-04', 'holiday_type' => Holiday::TYPE_FESTIVAL, 'description' => 'Campus closed', 'is_active' => 1]))->save(false);
        (new Holiday(['title' => 'Exam Prep Break', 'holiday_date' => '2026-04-10', 'holiday_type' => Holiday::TYPE_ACADEMIC, 'is_active' => 0]))->save(false);

        // Filter by keyword q
        $dp1 = (new HolidaySearch())->search(['q' => 'Festival']);
        verify($dp1->getTotalCount())->equals(1);

        // Filter by year + month + type
        $dp2 = (new HolidaySearch())->search(['year' => '2026', 'month' => '3', 'holiday_type' => Holiday::TYPE_FESTIVAL]);
        verify($dp2->getTotalCount())->equals(1);

        // Restrict active only hides inactive Exam Prep Break
        $dp3 = (new HolidaySearch())->search(['year' => '2026'], 25, true);
        verify($dp3->getTotalCount())->equals(1);

        // Manager view sees both
        $dp4 = (new HolidaySearch())->search(['year' => '2026'], 25, false);
        verify($dp4->getTotalCount())->equals(2);
    }
}
