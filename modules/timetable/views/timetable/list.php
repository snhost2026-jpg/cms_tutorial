<?php

use app\modules\timetable\models\CoachingTimetable;
use app\modules\timetable\models\CoachingTimetableSearch;
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var CoachingTimetableSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var array $lists */
/** @var bool $canManage */

$this->title = 'All Timetable Entries';
$this->params['breadcrumbs'][] = ['label' => 'Weekly Timetable', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$flashIcons = [
    'success' => 'fa-circle-check',
    'danger' => 'fa-circle-exclamation',
    'warning' => 'fa-triangle-exclamation',
    'info' => 'fa-circle-info',
];
?>

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok-soft: #e6f7ef; --fx-ok-ink: #046c4e;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .65rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-summary { padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); color: var(--fx-muted); font-size: .825rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem .85rem; border-bottom: 1px solid var(--fx-line); background: var(--fx-surface-soft, #f8f7fc); color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table thead th a { color: inherit; text-decoration: none; }
.fx-table tbody td { padding: .85rem; border-bottom: 1px solid var(--fx-line); font-size: .85rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-pill { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .55rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx .pagination { margin: 0; padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx timetable-list-page">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Timetable · Directory</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Search, filter, activate/deactivate, or edit individual coaching timetable records.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-calendar-days me-1" aria-hidden="true"></i> Weekly Grid View', ['index'], ['class' => 'btn btn-ghost']) ?>
            <?php if ($canManage): ?>
                <?= Html::a('<i class="fa-solid fa-calendar-week me-1" aria-hidden="true"></i> Weekly Builder', ['builder'], ['class' => 'btn btn-ghost']) ?>
                <?= Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Add Slot', ['create'], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>
    </div>

<div class="fx-card">
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-hover align-middle fx-table'],
                'summaryOptions' => ['class' => 'fx-summary'],
                'columns' => [
                    [
                        'attribute' => 'day_of_week',
                        'label' => 'Day',
                        'filter' => CoachingTimetable::dayOptions(),
                        'format' => 'raw',
                        'value' => static function (CoachingTimetable $m): string {
                            return '<span class="fw-semibold">' . Html::encode($m->getDayLabel()) . '</span>';
                        },
                    ],
                    [
                        'attribute' => 'start_time',
                        'label' => 'Timing',
                        'filter' => false,
                        'value' => static function (CoachingTimetable $m): string {
                            return $m->getFormattedTimeRange();
                        },
                    ],
                    [
                        'attribute' => 'course_id',
                        'label' => 'Course / Batch',
                        'filter' => !empty($lists['course']) ? $lists['course'] : null,
                        'format' => 'raw',
                        'value' => static function (CoachingTimetable $m) use ($lists): string {
                            $course = $m->course ? $m->course->name : ($lists['course'][$m->course_id] ?? ('Course #' . $m->course_id));
                            $batch = $m->batch ? $m->batch->name : ($lists['batch'][$m->batch_id] ?? ('Batch #' . $m->batch_id));
                            $sec = $m->section ? (' · ' . $m->section->name) : '';
                            return '<div class="fw-semibold">' . Html::encode($batch . $sec) . '</div>'
                                . '<div class="text-muted small">' . Html::encode($course) . '</div>';
                        },
                    ],
                    [
                        'attribute' => 'subject_id',
                        'label' => 'Subject',
                        'filter' => !empty($lists['subject']) ? $lists['subject'] : null,
                        'value' => static function (CoachingTimetable $m) use ($lists): string {
                            return $m->subject ? $m->subject->name : ($lists['subject'][$m->subject_id] ?? ('Subject #' . $m->subject_id));
                        },
                    ],
                    [
                        'attribute' => 'employee_id',
                        'label' => 'Teacher',
                        'filter' => !empty($lists['employee']) ? $lists['employee'] : null,
                        'value' => static function (CoachingTimetable $m): string {
                            return $m->getTeacherDisplayName();
                        },
                    ],
                    [
                        'attribute' => 'class_type',
                        'label' => 'Type',
                        'filter' => CoachingTimetable::classTypeOptions(),
                        'format' => 'raw',
                        'value' => static function (CoachingTimetable $m): string {
                            return '<span class="fx-pill fx-tone-brand">' . Html::encode($m->class_type) . '</span>';
                        },
                    ],
                    [
                        'attribute' => 'effective_from',
                        'label' => 'Effective Period',
                        'filter' => false,
                        'format' => 'raw',
                        'value' => static function (CoachingTimetable $m): string {
                            $to = $m->effective_to ?: 'Ongoing';
                            return '<span class="small text-muted">' . Html::encode($m->effective_from) . ' → ' . Html::encode($to) . '</span>';
                        },
                    ],
                    [
                        'attribute' => 'status',
                        'filter' => CoachingTimetable::statusOptions(),
                        'format' => 'raw',
                        'value' => static function (CoachingTimetable $m): string {
                            return (int) $m->status === CoachingTimetable::STATUS_ACTIVE
                                ? '<span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Active</span>'
                                : '<span class="fx-pill fx-tone-neutral">Inactive</span>';
                        },
                    ],
                    [
                        'header' => 'Actions',
                        'headerOptions' => ['class' => 'text-end'],
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'format' => 'raw',
                        'value' => static function (CoachingTimetable $m) use ($canManage): string {
                            $btns = [
                                Html::a('<i class="fa-regular fa-eye" aria-hidden="true"></i>', ['view', 'id' => $m->id], [
                                    'class' => 'btn btn-sm btn-ghost',
                                    'title' => 'View',
                                    'aria-label' => 'View timetable slot',
                                ]),
                            ];
                            if ($canManage) {
                                $btns[] = Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i>', ['update', 'id' => $m->id], [
                                    'class' => 'btn btn-sm btn-ghost',
                                    'title' => 'Update',
                                    'aria-label' => 'Edit timetable slot',
                                ]);
                                $btns[] = Html::a(
                                    (int) $m->status === CoachingTimetable::STATUS_ACTIVE
                                        ? '<i class="fa-solid fa-pause" aria-hidden="true"></i>'
                                        : '<i class="fa-solid fa-play" aria-hidden="true"></i>',
                                    ['toggle-status', 'id' => $m->id],
                                    [
                                        'class' => 'btn btn-sm btn-ghost',
                                        'title' => (int) $m->status === CoachingTimetable::STATUS_ACTIVE ? 'Deactivate' : 'Activate',
                                        'aria-label' => (int) $m->status === CoachingTimetable::STATUS_ACTIVE ? 'Deactivate slot' : 'Activate slot',
                                        'data-method' => 'post',
                                    ]
                                );
                                $btns[] = Html::a('<i class="fa-solid fa-trash-can" aria-hidden="true"></i>', ['delete', 'id' => $m->id], [
                                    'class' => 'btn btn-sm btn-ghost text-danger',
                                    'title' => 'Delete',
                                    'aria-label' => 'Delete timetable slot',
                                    'data-confirm' => 'Delete this timetable slot?',
                                    'data-method' => 'post',
                                ]);
                            }
                            return implode(' ', $btns);
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
