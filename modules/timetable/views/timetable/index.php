<?php

use app\modules\timetable\models\CoachingTimetable;
use app\modules\timetable\models\CoachingTimetableSearch;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var CoachingTimetableSearch $searchModel */
/** @var array $weeklyData */
/** @var array $lists */
/** @var array $placementMeta */
/** @var bool $canManage */

$this->title = 'Weekly Timetable';
$this->params['breadcrumbs'][] = $this->title;

$days = CoachingTimetable::dayOptions();
$todayIsoDay = (int) date('N'); // 1 (Monday) .. 7 (Sunday)
$slots = $weeklyData['slots'];
$grid = $weeklyData['grid'];
$byDay = $weeklyData['byDay'];
$stats = $weeklyData['stats'];

$labelOf = static function (string $key, $id, string $fallbackPrefix) use ($lists): string {
    if ($id === null || $id === '') {
        return '-';
    }
    return $lists[$key][$id] ?? ($fallbackPrefix . ' #' . $id);
};

$contextParams = array_filter([
    'academic_session_id' => $searchModel->academic_session_id,
    'course_id' => $searchModel->course_id,
    'batch_id' => $searchModel->batch_id,
    'section_id' => $searchModel->section_id,
], static function ($v) {
    return $v !== null && $v !== '';
});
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
    --fx-info: #0284c7;
    --fx-info-soft: #e6f4fb;
    --fx-info-ink: #075985;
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
    border-radius: 12px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .7rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost {
    background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink);
}
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 18px; box-shadow: var(--fx-shadow);
}
.fx-card-h {
    display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); flex-wrap: wrap;
}
.fx-card-t { font-size: .95rem; font-weight: 700; margin: 0; color: var(--fx-ink); }
.fx-card-b { padding: 1.25rem; }

.fx-kpis {
    display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: .9rem; margin-bottom: 1.15rem;
}
@media (max-width: 1199px) { .fx-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 575px) { .fx-kpis { grid-template-columns: 1fr; } }
.fx-kpi {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 18px; padding: 1rem 1.15rem; box-shadow: var(--fx-shadow);
    display: flex; align-items: center; gap: .85rem;
}
.fx-kpi-ico {
    width: 42px; height: 42px; border-radius: 11px; flex: 0 0 auto;
    display: inline-flex; align-items: center; justify-content: center; font-size: 1rem;
}
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-tone-ok    { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-info  { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-warn  { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-kpi-lbl { font-size: .76rem; font-weight: 600; color: var(--fx-muted); }
.fx-kpi-val { font-size: 1.45rem; font-weight: 700; letter-spacing: -.02em; line-height: 1.15; margin-top: .15rem; color: var(--fx-ink); }
.fx-kpi-unit { font-size: .8rem; font-weight: 500; color: var(--fx-muted); }

.fx .form-label {
    font-size: .74rem; font-weight: 600; color: var(--fx-muted);
    text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem;
}
.fx .form-control, .fx .form-select {
    border: 1px solid var(--fx-line); border-radius: 12px;
    font-size: .86rem; color: var(--fx-ink); background-color: var(--fx-surface);
}
.fx .form-control:focus, .fx .form-select:focus {
    border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft);
}

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-brand   { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }

.fx-view-bar {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: .75rem; margin-bottom: 1rem;
}
.fx .nav-pills.fx-seg {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 12px; padding: .22rem; display: inline-flex; gap: .2rem;
}
.fx .nav-pills.fx-seg .nav-link {
    border-radius: 9px; font-size: .82rem; font-weight: 600;
    color: var(--fx-muted); padding: .4rem .85rem; border: 0;
}
.fx .nav-pills.fx-seg .nav-link:hover { color: var(--fx-ink); }
.fx .nav-pills.fx-seg .nav-link.active {
    background: var(--fx-brand); color: #fff;
}

.tt-matrix-table {
    border-collapse: separate;
    border-spacing: 0;
    min-width: 1080px;
    margin-bottom: 0;
}
.tt-matrix-table thead th {
    background: var(--fx-surface-soft);
    border-bottom: 1px solid var(--fx-line);
    padding: .75rem .65rem;
    font-size: .7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .06em;
    color: var(--fx-muted);
    vertical-align: middle;
}
.tt-matrix-table thead th.tt-time-col { width: 120px; text-align: center; }
.tt-matrix-table thead th.tt-today-col {
    background: var(--fx-brand-soft);
    color: var(--fx-brand);
    border-bottom-color: var(--fx-brand-line);
}
.tt-matrix-table tbody td {
    border-right: 1px solid var(--fx-line);
    border-bottom: 1px solid var(--fx-line);
    padding: .5rem;
    vertical-align: top;
    width: 13%;
    background: var(--fx-surface);
}
.tt-matrix-table tbody td:last-child { border-right: 0; }
.tt-matrix-table tbody tr:last-child td { border-bottom: 0; }
.tt-matrix-table tbody td.tt-today-col { background: var(--fx-brand-soft); }
.tt-matrix-table tbody td.tt-time-cell {
    width: 120px; min-width: 120px;
    background: var(--fx-surface-soft);
    font-weight: 700; font-size: .78rem; color: var(--fx-ink);
    vertical-align: middle; text-align: center;
    border-right: 1px solid var(--fx-line);
}
.tt-to-lbl { font-size: .65rem; font-weight: 500; color: var(--fx-muted); margin: .15rem 0; }
.tt-day-add {
    width: 26px; height: 26px; border-radius: 8px;
    display: inline-flex; align-items: center; justify-content: center;
    color: var(--fx-brand); text-decoration: none;
}
.tt-day-add:hover { background: var(--fx-brand-soft); color: var(--fx-brand-dark); }

.tt-slot-card {
    border-radius: 12px;
    padding: .55rem .65rem;
    margin-bottom: .4rem;
    border: 1px solid var(--fx-line);
    border-left: 3.5px solid var(--tt-accent, var(--fx-brand));
    background: var(--tt-bg, var(--fx-surface-soft));
    transition: transform .15s ease, box-shadow .15s ease;
    position: relative;
}
.tt-slot-card:last-child { margin-bottom: 0; }
.tt-slot-card:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(27, 27, 58, .08); }
.tt-slot-card.tt-inactive { opacity: .55; filter: grayscale(.35); }
.tt-slot-actions { opacity: 0; transition: opacity .15s ease; display: flex; gap: .35rem; }
.tt-slot-card:hover .tt-slot-actions,
.tt-slot-card:focus-within .tt-slot-actions { opacity: 1; }
.tt-slot-type { font-size: .65rem; }
.tt-slot-subj { font-size: .82rem; font-weight: 700; line-height: 1.25; margin-bottom: .25rem; }
.tt-slot-subj a { color: var(--fx-ink); text-decoration: none; }
.tt-slot-subj a:hover { color: var(--fx-brand); }
.tt-slot-meta { font-size: .72rem; color: var(--fx-muted); display: flex; flex-direction: column; gap: .12rem; }

.tt-empty-add {
    display: flex; align-items: center; justify-content: center;
    min-height: 58px; border-radius: 12px;
    border: 1px dashed transparent; color: transparent;
    text-decoration: none; font-size: .78rem; font-weight: 600;
    transition: all .15s ease;
}
.tt-matrix-table tbody td:hover .tt-empty-add {
    border-color: var(--fx-line); color: var(--fx-muted);
}
.tt-empty-add:hover {
    background: var(--fx-brand-soft);
    border-color: var(--fx-brand-line) !important;
    color: var(--fx-brand) !important;
}

.fx-day-card { height: 100%; overflow: hidden; }
.fx-day-card.tt-day-today { border-color: var(--fx-brand-line); box-shadow: 0 0 0 1px var(--fx-brand-line); }

.fx-empty { padding: 3rem 1.25rem; text-align: center; }
.fx-empty-ico {
    width: 56px; height: 56px; border-radius: 18px; margin: 0 auto 1rem;
    background: var(--fx-brand-soft); color: var(--fx-brand);
    display: inline-flex; align-items: center; justify-content: center; font-size: 1.35rem;
}
.fx-empty h5 { font-weight: 700; color: var(--fx-ink); margin-bottom: .35rem; }
.fx-empty p { color: var(--fx-muted); font-size: .9rem; margin-bottom: 1.25rem; max-width: 480px; margin-left: auto; margin-right: auto; }

@media print {
    .crm-sidebar, .crm-topbar, .tt-no-print, .tt-slot-actions, .tt-empty-add, .breadcrumb {
        display: none !important;
    }
    .crm-main { padding: 0 !important; }
    .fx-card { box-shadow: none !important; border: 1px solid var(--fx-line) !important; }
    .tt-matrix-table { min-width: 100% !important; font-size: 11px !important; }
}
</style>

<div class="fx timetable-weekly-page">
    <div class="fx-head tt-no-print">
        <div>
            <div class="fx-eyebrow">Timetable</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">View, filter, create, and update weekly coaching class schedules across batches and faculty.</p>
        </div>
        <div class="fx-actions">
            <button type="button" class="btn btn-ghost" onclick="window.print()">
                <i class="fa-solid fa-print" aria-hidden="true"></i> Print
            </button>
            <?= Html::a('<i class="fa-solid fa-table-list" aria-hidden="true"></i> All Slots', array_merge(['list'], $contextParams), [
                'class' => 'btn btn-ghost',
            ]) ?>
            <?php if ($canManage): ?>
                <?= Html::a('<i class="fa-solid fa-calendar-week" aria-hidden="true"></i> Weekly Builder', array_merge(['builder'], $contextParams), [
                    'class' => 'btn btn-ghost',
                ]) ?>
                <?= Html::a('<i class="fa-solid fa-plus" aria-hidden="true"></i> Add Class Slot', array_merge(['create'], $contextParams), [
                    'class' => 'btn btn-primary',
                ]) ?>
            <?php endif; ?>
        </div>
    </div>

<!-- KPI Strip -->
    <div class="fx-kpis tt-no-print">
        <div class="fx-kpi">
            <div class="fx-kpi-ico fx-tone-brand"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></div>
            <div>
                <div class="fx-kpi-lbl">Weekly Classes</div>
                <div class="fx-kpi-val"><?= (int) $stats['totalClasses'] ?></div>
            </div>
        </div>
        <div class="fx-kpi">
            <div class="fx-kpi-ico fx-tone-ok"><i class="fa-solid fa-clock" aria-hidden="true"></i></div>
            <div>
                <div class="fx-kpi-lbl">Scheduled Hours</div>
                <div class="fx-kpi-val"><?= Html::encode((string) $stats['totalHours']) ?> <span class="fx-kpi-unit">hrs/wk</span></div>
            </div>
        </div>
        <div class="fx-kpi">
            <div class="fx-kpi-ico fx-tone-info"><i class="fa-solid fa-chalkboard-user" aria-hidden="true"></i></div>
            <div>
                <div class="fx-kpi-lbl">Active Faculty</div>
                <div class="fx-kpi-val"><?= (int) $stats['uniqueTeachers'] ?></div>
            </div>
        </div>
        <div class="fx-kpi">
            <div class="fx-kpi-ico fx-tone-warn"><i class="fa-solid fa-book-open" aria-hidden="true"></i></div>
            <div>
                <div class="fx-kpi-lbl">Subjects Covered</div>
                <div class="fx-kpi-val"><?= (int) $stats['uniqueSubjects'] ?></div>
            </div>
        </div>
    </div>

    <!-- Filter Panel -->
    <div class="fx-card mb-4 tt-no-print">
        <div class="fx-card-b">
            <?= Html::beginForm(['index'], 'get', ['class' => 'row g-3 align-items-end']) ?>
                <div class="col-md-2">
                    <label class="form-label">Session</label>
                    <?php if (!empty($lists['academic_session'])): ?>
                        <?= Html::dropDownList('academic_session_id', $searchModel->academic_session_id, $lists['academic_session'], [
                            'class' => 'form-select form-select-sm',
                            'prompt' => 'All Sessions',
                        ]) ?>
                    <?php else: ?>
                        <?= Html::input('number', 'academic_session_id', $searchModel->academic_session_id, [
                            'class' => 'form-control form-control-sm',
                            'placeholder' => 'e.g. ' . date('Y'),
                            'min' => 1,
                        ]) ?>
                    <?php endif; ?>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Course</label>
                    <?= Html::dropDownList('course_id', $searchModel->course_id, $lists['course'], [
                        'id' => 'tt-filter-course',
                        'class' => 'form-select form-select-sm',
                        'prompt' => 'All Courses',
                    ]) ?>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Batch</label>
                    <?= Html::dropDownList('batch_id', $searchModel->batch_id, $lists['batch'], [
                        'id' => 'tt-filter-batch',
                        'class' => 'form-select form-select-sm',
                        'prompt' => 'All Batches',
                    ]) ?>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Section</label>
                    <?= Html::dropDownList('section_id', $searchModel->section_id, $lists['section'], [
                        'id' => 'tt-filter-section',
                        'class' => 'form-select form-select-sm',
                        'prompt' => 'All Sections',
                    ]) ?>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Class Type</label>
                    <?= Html::dropDownList('class_type', $searchModel->class_type, CoachingTimetable::classTypeOptions(), [
                        'class' => 'form-select form-select-sm',
                        'prompt' => 'All Types',
                    ]) ?>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Teacher / Faculty</label>
                    <?= Html::dropDownList('employee_id', $searchModel->employee_id, $lists['employee'], [
                        'class' => 'form-select form-select-sm',
                        'prompt' => 'All Faculty',
                    ]) ?>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Room</label>
                    <?php if (!empty($lists['room'])): ?>
                        <?= Html::dropDownList('room_id', $searchModel->room_id, $lists['room'], [
                            'class' => 'form-select form-select-sm',
                            'prompt' => 'All Rooms',
                        ]) ?>
                    <?php else: ?>
                        <?= Html::input('number', 'room_id', $searchModel->room_id, [
                            'class' => 'form-control form-control-sm',
                            'placeholder' => 'Room #',
                            'min' => 1,
                        ]) ?>
                    <?php endif; ?>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Effective On Date</label>
                    <?= Html::input('date', 'effective_on', $searchModel->effective_on, [
                        'class' => 'form-control form-control-sm',
                    ]) ?>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <?= Html::dropDownList('status', (string) $searchModel->status, [
                        '1' => 'Active Only',
                        '0' => 'Inactive Only',
                        'all' => 'All Statuses',
                    ], ['class' => 'form-select form-select-sm']) ?>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <?= Html::submitButton('<i class="fa-solid fa-filter" aria-hidden="true"></i> Apply Filter', [
                        'class' => 'btn btn-primary btn-sm flex-grow-1 justify-content-center',
                    ]) ?>
                    <?= Html::a('Reset', ['index'], [
                        'class' => 'btn btn-ghost btn-sm',
                    ]) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>

    <!-- Layout Mode Tabs + Legend -->
    <div class="fx-view-bar tt-no-print">
        <ul class="nav nav-pills fx-seg" id="ttViewTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="matrix-tab" data-bs-toggle="pill" data-bs-target="#tt-matrix-pane" type="button" role="tab">
                    <i class="fa-solid fa-table-cells me-1" aria-hidden="true"></i> Weekly Grid
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="daycards-tab" data-bs-toggle="pill" data-bs-target="#tt-daycards-pane" type="button" role="tab">
                    <i class="fa-solid fa-grip-vertical me-1" aria-hidden="true"></i> Day-wise Schedule
                </button>
            </li>
        </ul>

        <div class="d-flex align-items-center gap-2 flex-wrap small">
            <?php foreach (CoachingTimetable::classTypeOptions() as $typeLabel): ?>
                <?php $meta = CoachingTimetable::classTypeMeta($typeLabel); ?>
                <span class="badge border <?= $meta['badge'] ?> fw-medium px-2 py-1">
                    <i class="fa-solid <?= $meta['icon'] ?> me-1" aria-hidden="true"></i><?= Html::encode($typeLabel) ?>
                </span>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (empty($weeklyData['records'])): ?>
        <div class="fx-card">
            <div class="fx-empty">
                <div class="fx-empty-ico"><i class="fa-regular fa-calendar-plus" aria-hidden="true"></i></div>
                <h5>No Weekly Timetable Slots Found</h5>
                <p>No classes match the selected filters yet. Start by building a batch's weekly timetable or adding a class slot.</p>
                <?php if ($canManage): ?>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <?= Html::a('<i class="fa-solid fa-calendar-week" aria-hidden="true"></i> Open Weekly Builder', array_merge(['builder'], $contextParams), [
                            'class' => 'btn btn-primary',
                        ]) ?>
                        <?= Html::a('<i class="fa-solid fa-plus" aria-hidden="true"></i> Add Single/Recurring Slot', array_merge(['create'], $contextParams), [
                            'class' => 'btn btn-ghost',
                        ]) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="tab-content">
            <!-- TAB 1: TIME-SLOT × DAY WEEKLY MATRIX -->
            <div class="tab-pane fade show active" id="tt-matrix-pane" role="tabpanel">
                <div class="fx-card overflow-hidden">
                    <div class="table-responsive">
                        <table class="table tt-matrix-table">
                            <thead>
                                <tr>
                                    <th class="tt-time-col">
                                        <i class="fa-regular fa-clock me-1" aria-hidden="true"></i> Time
                                    </th>
                                    <?php foreach ($days as $dayNum => $dayName): ?>
                                        <?php $isToday = ($dayNum === $todayIsoDay); ?>
                                        <th class="<?= $isToday ? 'tt-today-col' : '' ?>">
                                            <div class="d-flex justify-content-between align-items-center gap-1">
                                                <span>
                                                    <?= Html::encode($dayName) ?>
                                                    <?php if ($isToday): ?>
                                                        <span class="fx-pill fx-pill-brand ms-1">Today</span>
                                                    <?php endif; ?>
                                                </span>
                                                <?php if ($canManage): ?>
                                                    <a href="<?= Url::to(array_merge(['create', 'day_of_week' => $dayNum], $contextParams)) ?>"
                                                       class="tt-day-add tt-no-print"
                                                       aria-label="Add class on <?= Html::encode($dayName) ?>"
                                                       title="Add class on <?= Html::encode($dayName) ?>">
                                                        <i class="fa-solid fa-circle-plus" aria-hidden="true"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($slots as $slotKey => $slotInfo): ?>
                                    <tr>
                                        <td class="tt-time-cell">
                                            <div><?= Html::encode(CoachingTimetable::formatTimeLabel($slotInfo['start'])) ?></div>
                                            <div class="tt-to-lbl">to</div>
                                            <div><?= Html::encode(CoachingTimetable::formatTimeLabel($slotInfo['end'])) ?></div>
                                        </td>
                                        <?php foreach ($days as $dayNum => $dayName): ?>
                                            <?php
                                            $isToday = ($dayNum === $todayIsoDay);
                                            $cellItems = $grid[$slotKey][$dayNum] ?? [];
                                            ?>
                                            <td class="<?= $isToday ? 'tt-today-col' : '' ?>">
                                                <?php if (!empty($cellItems)): ?>
                                                    <?php foreach ($cellItems as $item): ?>
                                                        <?php
                                                        $meta = CoachingTimetable::classTypeMeta($item->class_type);
                                                        $subjectName = $item->subject ? $item->subject->name : $labelOf('subject', $item->subject_id, 'Subject');
                                                        $batchName = $item->batch ? $item->batch->name : $labelOf('batch', $item->batch_id, 'Batch');
                                                        $sectionName = $item->section ? $item->section->name : null;
                                                        $roomText = $item->room_id ? $labelOf('room', $item->room_id, 'Room') : null;
                                                        ?>
                                                        <div class="tt-slot-card <?= (int) $item->status === CoachingTimetable::STATUS_INACTIVE ? 'tt-inactive' : '' ?>"
                                                             style="--tt-bg: <?= Html::encode($meta['softBg']) ?>; --tt-accent: <?= Html::encode($meta['accent']) ?>;">
                                                            <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
                                                                <span class="badge border <?= $meta['badge'] ?> tt-slot-type">
                                                                    <i class="fa-solid <?= $meta['icon'] ?> me-1" aria-hidden="true"></i><?= Html::encode($item->class_type) ?>
                                                                </span>
                                                                <?php if ($canManage): ?>
                                                                    <div class="tt-slot-actions">
                                                                        <a href="<?= Url::to(['update', 'id' => $item->id]) ?>"
                                                                           class="text-secondary small" aria-label="Update slot" title="Update slot">
                                                                            <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>
                                                                        </a>
                                                                        <?= Html::a('<i class="fa-solid fa-trash-can" aria-hidden="true"></i>', ['delete', 'id' => $item->id], [
                                                                            'class' => 'text-danger small ms-1',
                                                                            'aria-label' => 'Delete slot',
                                                                            'title' => 'Delete slot',
                                                                            'data-confirm' => 'Delete this timetable slot?',
                                                                            'data-method' => 'post',
                                                                        ]) ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>

                                                            <div class="tt-slot-subj">
                                                                <a href="<?= Url::to(['view', 'id' => $item->id]) ?>">
                                                                    <?= Html::encode($subjectName) ?>
                                                                </a>
                                                            </div>

                                                            <div class="tt-slot-meta">
                                                                <div class="text-truncate" title="<?= Html::encode($item->getTeacherDisplayName()) ?>">
                                                                    <i class="fa-solid fa-chalkboard-user me-1 opacity-75" aria-hidden="true"></i><?= Html::encode($item->getTeacherDisplayName()) ?>
                                                                </div>
                                                                <div class="text-truncate" title="<?= Html::encode($batchName . ($sectionName ? ' · ' . $sectionName : '')) ?>">
                                                                    <i class="fa-solid fa-layer-group me-1 opacity-75" aria-hidden="true"></i><?= Html::encode($batchName) ?><?= $sectionName ? ' · ' . Html::encode($sectionName) : '' ?>
                                                                </div>
                                                                <?php if ($roomText): ?>
                                                                    <div>
                                                                        <i class="fa-solid fa-door-open me-1 opacity-75" aria-hidden="true"></i><?= Html::encode($roomText) ?>
                                                                    </div>
                                                                <?php endif; ?>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php elseif ($canManage): ?>
                                                    <a class="tt-empty-add"
                                                       href="<?= Url::to(array_merge([
                                                           'create',
                                                           'day_of_week' => $dayNum,
                                                           'start_time' => substr($slotInfo['start'], 0, 5),
                                                           'end_time' => substr($slotInfo['end'], 0, 5),
                                                       ], $contextParams)) ?>"
                                                       title="Schedule class on <?= Html::encode($dayName) ?> (<?= Html::encode($slotInfo['label']) ?>)">
                                                        <i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Add
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 2: DAY-WISE SCHEDULE CARDS -->
            <div class="tab-pane fade" id="tt-daycards-pane" role="tabpanel">
                <div class="row g-3">
                    <?php foreach ($days as $dayNum => $dayName): ?>
                        <?php
                        $dayItems = $byDay[$dayNum] ?? [];
                        $isToday = ($dayNum === $todayIsoDay);
                        ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="fx-card fx-day-card <?= $isToday ? 'tt-day-today' : '' ?>">
                                <div class="fx-card-h">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fx-card-t"><?= Html::encode($dayName) ?></span>
                                        <?php if ($isToday): ?>
                                            <span class="fx-pill fx-pill-brand">Today</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fx-pill fx-pill-neutral"><?= count($dayItems) ?> classes</span>
                                        <?php if ($canManage): ?>
                                            <a href="<?= Url::to(array_merge(['create', 'day_of_week' => $dayNum], $contextParams)) ?>"
                                               class="btn btn-ghost btn-sm" aria-label="Add slot on <?= Html::encode($dayName) ?>" title="Add slot on <?= Html::encode($dayName) ?>">
                                                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="fx-card-b">
                                    <?php if (empty($dayItems)): ?>
                                        <div class="text-muted small text-center py-4">No classes scheduled on <?= Html::encode($dayName) ?>.</div>
                                    <?php else: ?>
                                        <?php foreach ($dayItems as $item): ?>
                                            <?php
                                            $meta = CoachingTimetable::classTypeMeta($item->class_type);
                                            $subjectName = $item->subject ? $item->subject->name : $labelOf('subject', $item->subject_id, 'Subject');
                                            $batchName = $item->batch ? $item->batch->name : $labelOf('batch', $item->batch_id, 'Batch');
                                            $sectionName = $item->section ? $item->section->name : null;
                                            ?>
                                            <div class="tt-slot-card mb-2" style="--tt-bg: <?= Html::encode($meta['softBg']) ?>; --tt-accent: <?= Html::encode($meta['accent']) ?>;">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="fw-semibold small">
                                                        <i class="fa-regular fa-clock me-1" aria-hidden="true"></i><?= Html::encode($item->getFormattedTimeRange()) ?>
                                                    </span>
                                                    <span class="badge border <?= $meta['badge'] ?> tt-slot-type">
                                                        <?= Html::encode($item->class_type) ?>
                                                    </span>
                                                </div>
                                                <div class="tt-slot-subj"><?= Html::encode($subjectName) ?></div>
                                                <div class="small text-muted d-flex justify-content-between align-items-center">
                                                    <span>
                                                        <?= Html::encode($item->getTeacherDisplayName()) ?> · <?= Html::encode($batchName) ?><?= $sectionName ? '/' . Html::encode($sectionName) : '' ?>
                                                    </span>
                                                    <?php if ($canManage): ?>
                                                        <a href="<?= Url::to(['update', 'id' => $item->id]) ?>" class="btn btn-ghost btn-sm">Edit</a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const meta = <?= json_encode($placementMeta) ?>;
    const courseEl = document.getElementById('tt-filter-course');
    const batchEl = document.getElementById('tt-filter-batch');
    const sectionEl = document.getElementById('tt-filter-section');

    function syncFilterDropdowns() {
        const cId = courseEl && courseEl.value ? parseInt(courseEl.value, 10) : null;
        const bId = batchEl && batchEl.value ? parseInt(batchEl.value, 10) : null;

        if (batchEl && Object.keys(meta.batchByCourse || {}).length > 0) {
            Array.from(batchEl.options).forEach(function (opt) {
                if (!opt.value) return;
                const match = !cId || meta.batchByCourse[opt.value] === cId;
                opt.hidden = !match;
            });
            if (bId && cId && meta.batchByCourse[bId] !== cId) {
                batchEl.value = '';
            }
        }

        const activeBatchId = batchEl && batchEl.value ? parseInt(batchEl.value, 10) : null;
        if (sectionEl && Object.keys(meta.sectionByCourseAndBatch || {}).length > 0) {
            Array.from(sectionEl.options).forEach(function (opt) {
                if (!opt.value) return;
                const pair = meta.sectionByCourseAndBatch[opt.value];
                const matchCourse = !cId || (pair && pair[0] === cId);
                const matchBatch = !activeBatchId || (pair && pair[1] === activeBatchId);
                opt.hidden = !(matchCourse && matchBatch);
            });
            if (sectionEl.value) {
                const pair = meta.sectionByCourseAndBatch[sectionEl.value];
                if ((cId && (!pair || pair[0] !== cId)) || (activeBatchId && (!pair || pair[1] !== activeBatchId))) {
                    sectionEl.value = '';
                }
            }
        }
    }

    if (courseEl) courseEl.addEventListener('change', syncFilterDropdowns);
    if (batchEl) batchEl.addEventListener('change', syncFilterDropdowns);
    syncFilterDropdowns();
});
</script>
