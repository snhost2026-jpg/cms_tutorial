<?php

use app\modules\academic\models\Holiday;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\modules\academic\models\HolidaySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var bool $canManage */
/** @var array $stats */

$this->title = 'Academic Holidays';
$this->params['breadcrumbs'][] = ['label' => 'Academic', 'url' => ['/academic/attendance/index']];
$this->params['breadcrumbs'][] = $this->title;

$hasFilters = ($searchModel->q !== null && $searchModel->q !== '')
    || ($searchModel->year !== null && $searchModel->year !== '')
    || ($searchModel->month !== null && $searchModel->month !== '')
    || ($searchModel->holiday_type !== null && $searchModel->holiday_type !== '')
    || ($searchModel->is_active !== null && $searchModel->is_active !== '');

$months = [
    1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
    5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
    9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
];

/** @var Holiday|null $nextHoliday */
$nextHoliday = $stats['nextHoliday'] ?? null;
?>
<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface-soft: #f8f7fc;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;   --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
    --fx-warn: #d97706; --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-bad: #e11d48;  --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
    --fx-info: #0284c7; --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .52rem .95rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .68rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: .85rem; margin-bottom: 1.25rem; }
.fx-kpi { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; padding: 1rem 1.15rem; display: flex; align-items: center; gap: .9rem; box-shadow: 0 1px 2px rgba(27,27,58,.04); }
.fx-kpi-ico { width: 42px; height: 42px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
.fx-kpi-lbl { color: var(--fx-muted); font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; }
.fx-kpi-val { font-size: 1.25rem; font-weight: 700; line-height: 1.25; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); overflow: hidden; }
.fx-toolbar { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); background: #fcfbfe; }
.fx-toolbar .form-label { color: var(--fx-muted); font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .72rem .85rem; border-bottom: 1px solid var(--fx-line); background: var(--fx-surface-soft); color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table thead th a { color: inherit; text-decoration: none; }
.fx-table tbody td { padding: .85rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; vertical-align: middle; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand-dark); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-pager-wrap { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; color: var(--fx-muted); font-size: .825rem; }
.fx .pagination { margin: 0; gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx-empty { text-align: center; padding: 3rem 1.5rem; color: var(--fx-muted); }
</style>

<div class="fx academic-holiday-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Academic</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Institution holiday calendar shared across Student and Employee dashboards.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <?php if ($canManage): ?>
                <?= Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Add holiday', ['create'], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="fx-kpis">
        <div class="fx-kpi">
            <div class="fx-kpi-ico fx-tone-brand"><i class="fa-regular fa-calendar" aria-hidden="true"></i></div>
            <div>
                <div class="fx-kpi-lbl">Holidays in <?= date('Y') ?></div>
                <div class="fx-kpi-val"><?= (int) ($stats['totalYear'] ?? 0) ?></div>
            </div>
        </div>
        <div class="fx-kpi">
            <div class="fx-kpi-ico fx-tone-ok"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></div>
            <div>
                <div class="fx-kpi-lbl">Remaining This Year</div>
                <div class="fx-kpi-val"><?= (int) ($stats['upcomingCount'] ?? 0) ?></div>
            </div>
        </div>
        <div class="fx-kpi">
            <div class="fx-kpi-ico fx-tone-info"><i class="fa-solid fa-clock" aria-hidden="true"></i></div>
            <div>
                <div class="fx-kpi-lbl">Next Upcoming Holiday</div>
                <div class="fx-kpi-val" style="font-size:1rem;">
                    <?php if ($nextHoliday): ?>
                        <?= Html::encode($nextHoliday->title) ?>
                        <div class="small text-muted fw-normal"><?= Html::encode(Yii::$app->formatter->asDate($nextHoliday->holiday_date, 'php:d M Y')) ?></div>
                    <?php else: ?>
                        <span class="text-muted fw-normal">None upcoming</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="fx-card">
        <div class="fx-toolbar">
            <?php $form = ActiveForm::begin([
                'action' => ['index'],
                'method' => 'get',
                'options' => ['class' => 'row g-2 align-items-end'],
            ]); ?>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="q">Search</label>
                    <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Holiday title or description...', 'id' => 'q']) ?>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="year">Year</label>
                    <?= Html::activeDropDownList($searchModel, 'year', $stats['availableYears'] ?? [], ['prompt' => 'All years', 'class' => 'form-select form-select-sm', 'id' => 'year']) ?>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="month">Month</label>
                    <?= Html::activeDropDownList($searchModel, 'month', $months, ['prompt' => 'All months', 'class' => 'form-select form-select-sm', 'id' => 'month']) ?>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="holiday_type">Category</label>
                    <?= Html::activeDropDownList($searchModel, 'holiday_type', Holiday::typeOptions(), ['prompt' => 'All categories', 'class' => 'form-select form-select-sm', 'id' => 'holiday_type']) ?>
                </div>
                <?php if ($canManage): ?>
                    <div class="col-6 col-md-1">
                        <label class="form-label" for="is_active">Status</label>
                        <?= Html::activeDropDownList($searchModel, 'is_active', [1 => 'Active', 0 => 'Inactive'], ['prompt' => 'All', 'class' => 'form-select form-select-sm', 'id' => 'is_active']) ?>
                    </div>
                <?php endif; ?>
                <div class="col-12 col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100" title="Filter" aria-label="Filter">
                        <i class="fa-solid fa-filter" aria-hidden="true"></i>
                    </button>
                    <?php if ($hasFilters): ?>
                        <?= Html::a('<i class="fa-solid fa-xmark" aria-hidden="true"></i>', ['index'], ['class' => 'btn btn-sm btn-ghost', 'title' => 'Clear filters', 'aria-label' => 'Clear filters']) ?>
                    <?php endif; ?>
                </div>
            <?php ActiveForm::end(); ?>
        </div>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover fx-table align-middle'],
            'options' => ['class' => 'table-responsive'],
            'layout' => "{items}\n<div class=\"fx-pager-wrap\"><div>{summary}</div><div>{pager}</div></div>",
            'pager' => [
                'options' => ['class' => 'pagination pagination-sm'],
                'linkContainerOptions' => ['class' => 'page-item'],
                'linkOptions' => ['class' => 'page-link'],
                'disabledListItemSubTagOptions' => ['tag' => 'span', 'class' => 'page-link'],
            ],
            'emptyText' => '<div class="fx-empty">'
                . '<div class="mb-2" style="font-size:1.5rem;color:var(--fx-brand);"><i class="fa-regular fa-calendar" aria-hidden="true"></i></div>'
                . '<p class="fw-bold mb-1" style="color:var(--fx-ink);">' . ($hasFilters ? 'No holidays match these filters.' : 'No holidays added yet.') . '</p>'
                . '<p class="small mb-3">' . ($hasFilters ? 'Adjust or clear your filters to view all holidays.' : ($canManage ? 'Add institutional holidays so students and staff see them on their calendars.' : 'Upcoming holidays configured by administration will appear here.')) . '</p>'
                . ($hasFilters ? Html::a('Clear filters', ['index'], ['class' => 'btn btn-ghost btn-sm']) : ($canManage ? Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Add holiday', ['create'], ['class' => 'btn btn-primary btn-sm']) : ''))
                . '</div>',
            'emptyTextOptions' => ['tag' => 'div'],
            'columns' => [
                [
                    'attribute' => 'holiday_date',
                    'label' => 'Date',
                    'format' => 'raw',
                    'value' => function (Holiday $m) {
                        $startStr = Yii::$app->formatter->asDate($m->holiday_date, 'php:d M Y');
                        $dayStr = date('l', strtotime($m->holiday_date));
                        $rangeStr = '';
                        if (!empty($m->end_date) && $m->end_date !== $m->holiday_date) {
                            $rangeStr = ' to ' . Yii::$app->formatter->asDate($m->end_date, 'php:d M Y');
                            $dayStr = date('D', strtotime($m->holiday_date)) . ' – ' . date('D', strtotime($m->end_date));
                        }
                        return '<div class="fw-bold">' . Html::encode($startStr . $rangeStr) . '</div>'
                            . '<div class="small text-muted">' . Html::encode($dayStr) . '</div>';
                    },
                ],
                [
                    'attribute' => 'title',
                    'label' => 'Holiday',
                    'format' => 'raw',
                    'value' => function (Holiday $m) {
                        return '<div class="fw-semibold">' . Html::encode($m->title) . '</div>'
                            . (!empty($m->description) ? '<div class="small text-muted">' . Html::encode($m->description) . '</div>' : '');
                    },
                ],
                [
                    'attribute' => 'holiday_type',
                    'label' => 'Category',
                    'format' => 'raw',
                    'value' => function (Holiday $m) {
                        return '<span class="fx-pill fx-tone-' . $m->typeTone() . '">'
                            . '<i class="fa-solid ' . $m->typeIcon() . '" aria-hidden="true"></i> '
                            . Html::encode($m->typeLabel())
                            . '</span>';
                    },
                ],
                [
                    'attribute' => 'is_active',
                    'label' => 'Status',
                    'format' => 'raw',
                    'visible' => $canManage,
                    'value' => function (Holiday $m) {
                        return (int) $m->is_active === 1
                            ? '<span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Active</span>'
                            : '<span class="fx-pill fx-tone-neutral"><i class="fa-solid fa-circle-minus" aria-hidden="true"></i> Inactive</span>';
                    },
                ],
                [
                    'label' => '',
                    'format' => 'raw',
                    'visible' => $canManage,
                    'contentOptions' => ['class' => 'text-end', 'style' => 'white-space:nowrap;'],
                    'value' => function (Holiday $m) {
                        return '<div class="d-inline-flex gap-1">'
                            . Html::a('<i class="fa-solid fa-pen me-1" aria-hidden="true"></i> Edit', ['update', 'id' => $m->id], ['class' => 'btn btn-sm btn-ghost'])
                            . Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i>', ['delete', 'id' => $m->id], [
                                'class' => 'btn btn-sm btn-ghost text-danger',
                                'title' => 'Delete holiday',
                                'aria-label' => 'Delete holiday',
                                'data' => ['method' => 'post', 'confirm' => 'Delete "' . $m->title . '" from the holiday calendar?'],
                            ])
                            . '</div>';
                    },
                ],
            ],
        ]) ?>
    </div>
</div>
