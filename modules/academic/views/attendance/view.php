<?php

use app\modules\academic\models\StudentAttendance;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $section app\modules\course\models\Section */
/* @var $subject app\modules\course\models\Subject */
/* @var $sectionLabel string */
/* @var $date string */
/* @var $records array */

$this->title = 'Attendance Details';
$this->params['breadcrumbs'][] = ['label' => 'Attendance', 'url' => ['/academic/attendance/index']];
$this->params['breadcrumbs'][] = ['label' => 'Attendance History', 'url' => ['history']];
$this->params['breadcrumbs'][] = $this->title;

$counts = array_fill_keys(array_keys(StudentAttendance::statusOptions()), 0);
foreach ($records as $record) {
    if (isset($counts[$record['status']])) {
        $counts[$record['status']]++;
    }
}
$statusPillMap = [
    StudentAttendance::STATUS_PRESENT => ['cls' => 'fx-pill-ok', 'ico' => 'fa-circle-check'],
    StudentAttendance::STATUS_ABSENT  => ['cls' => 'fx-pill-bad', 'ico' => 'fa-circle-xmark'],
    StudentAttendance::STATUS_LATE    => ['cls' => 'fx-pill-warn', 'ico' => 'fa-hourglass-half'],
    StudentAttendance::STATUS_EXCUSED => ['cls' => 'fx-pill-neutral', 'ico' => 'fa-circle-minus'],
];
?>

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface: #ffffff;
    --fx-surface-soft: #f8f7fc;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;
    --fx-ok-soft: #e6f7ef;
    --fx-ok-ink: #046c4e;
    --fx-warn: #d97706;
    --fx-warn-soft: #fef3e2;
    --fx-warn-ink: #92400e;
    --fx-bad: #e11d48;
    --fx-bad-soft: #ffe9ee;
    --fx-bad-ink: #9f1239;
    --fx-neutral-soft: #f3f2f8;
    --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx-head {
    display: flex; align-items: flex-end; justify-content: space-between;
    gap: 1rem; flex-wrap: wrap; margin-bottom: 1.25rem;
}
.fx-eyebrow {
    font-size: .72rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: var(--fx-brand); margin-bottom: .25rem;
}
.fx-title { font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; margin: 0; line-height: 1.2; color: var(--fx-ink); }
.fx-sub { font-size: .9rem; color: var(--fx-muted); margin: .25rem 0 0; }
.fx-actions { display: flex; gap: .5rem; flex-wrap: wrap; }

.fx .btn {
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-kpis {
    display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: .9rem; margin-bottom: 1.15rem;
}
@media (max-width: 1199px) { .fx-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 575px) { .fx-kpis { grid-template-columns: 1fr; } }
.fx-kpi {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 16px; padding: 1rem 1.15rem; box-shadow: var(--fx-shadow);
}
.fx-kpi-lbl { font-size: .76rem; font-weight: 600; color: var(--fx-muted); }
.fx-kpi-val { font-size: 1.45rem; font-weight: 700; letter-spacing: -.02em; line-height: 1.15; margin-top: .2rem; color: var(--fx-ink); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 16px; box-shadow: var(--fx-shadow); overflow: hidden;
}
.fx-table { width: 100%; margin-bottom: 0; border-collapse: separate; border-spacing: 0; }
.fx-table thead th {
    font-size: .7rem; text-transform: uppercase; letter-spacing: .06em; font-weight: 700;
    color: var(--fx-muted); background: var(--fx-surface-soft);
    border-bottom: 1px solid var(--fx-line); padding: .78rem 1rem; white-space: nowrap;
}
.fx-table tbody td {
    padding: .8rem 1rem; border-bottom: 1px solid var(--fx-line);
    vertical-align: middle; font-size: .875rem;
}
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table tbody tr:hover { background: var(--fx-surface-soft); }
.fx-col-idx { width: 64px; color: var(--fx-muted); }
.fx-col-reg { width: 200px; }
.fx-col-stat { width: 180px; }

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-ok      { background: var(--fx-ok-soft); color: var(--fx-ok-ink); border-color: var(--fx-ok); }
.fx-pill-bad     { background: var(--fx-bad-soft); color: var(--fx-bad-ink); border-color: var(--fx-bad); }
.fx-pill-warn    { background: var(--fx-warn-soft); color: var(--fx-warn-ink); border-color: var(--fx-warn); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }
</style>

<div class="fx attendance-details">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Academic</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">
                <?= Html::encode($sectionLabel) ?> · <?= Html::encode($subject->name) ?>
                · <?= Html::encode(Yii::$app->formatter->asDate($date, 'php:M j, Y')) ?>
            </p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Attendance History', ['history'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i> Edit Attendance', [
                'index',
                'section_id' => $section->id,
                'subject_id' => $subject->id,
                'date' => $date,
            ], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="fx-kpis">
        <?php foreach (StudentAttendance::statusOptions() as $status => $label): ?>
            <div class="fx-kpi">
                <div class="fx-kpi-lbl"><?= Html::encode($label) ?></div>
                <div class="fx-kpi-val"><?= (int) $counts[$status] ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="fx-card">
        <div class="table-responsive">
            <table class="table fx-table">
                <thead>
                    <tr>
                        <th class="fx-col-idx">#</th>
                        <th class="fx-col-reg">Registration No.</th>
                        <th>Student</th>
                        <th class="fx-col-stat">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$records): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No attendance records were found for this session.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $index => $record): ?>
                            <?php
                            $nameParts = array_filter(
                                [$record['first_name'], $record['middle_name'], $record['last_name']],
                                function ($part) {
                                    return $part !== null && $part !== '';
                                }
                            );
                            $name = $nameParts ? implode(' ', $nameParts) : '(no name)';
                            $statusLabel = StudentAttendance::statusOptions()[$record['status']] ?? $record['status'];
                            $pill = $statusPillMap[$record['status']] ?? ['cls' => 'fx-pill-neutral', 'ico' => 'fa-circle-minus'];
                            ?>
                            <tr>
                                <td class="fx-col-idx"><?= $index + 1 ?></td>
                                <td class="font-monospace"><?= Html::encode($record['registration_no'] ?: '-') ?></td>
                                <td class="fw-semibold"><?= Html::encode($name) ?></td>
                                <td>
                                    <span class="fx-pill <?= $pill['cls'] ?>">
                                        <i class="fa-solid <?= $pill['ico'] ?>" aria-hidden="true"></i>
                                        <?= Html::encode($statusLabel) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
