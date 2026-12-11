<?php

use app\modules\admission\models\AdmissionEnquiry;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\admission\models\AdmissionEnquirySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $lists array */
/* @var $counts array */

$this->title = 'Admission Enquiries';
$this->params['breadcrumbs'][] = ['label' => 'Admissions', 'url' => ['/admission/application/index']];
$this->params['breadcrumbs'][] = $this->title;

$enquiryPill = static function (string $status): array {
    switch ($status) {
        case AdmissionEnquiry::STATUS_CONVERTED:
            return ['ok', 'fa-circle-check'];
        case AdmissionEnquiry::STATUS_NEW:
            return ['info', 'fa-hourglass-half'];
        case AdmissionEnquiry::STATUS_CONTACTED:
            return ['warn', 'fa-phone-volume'];
        case AdmissionEnquiry::STATUS_CLOSED:
            return ['neutral', 'fa-box-archive'];
        default:
            return ['neutral', 'fa-circle-dot'];
    }
};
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
    --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
    --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .65rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    --bs-btn-active-bg: var(--fx-brand-dark); --bs-btn-active-border-color: var(--fx-brand-dark);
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 4px 16px rgba(27, 27, 58, .03); }
.fx-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.25rem; }
.fx-kpi { padding: 1.1rem 1.25rem; }
.fx-kpi-label { color: var(--fx-muted); font-size: .78rem; font-weight: 600; }
.fx-kpi-val { margin-top: .35rem; font-size: 1.5rem; font-weight: 700; letter-spacing: -.02em; }
.fx-kpi-val.is-brand { color: var(--fx-brand); }
.fx-kpi-val.is-warn { color: var(--fx-warn-ink); }
.fx-kpi-val.is-ok { color: var(--fx-ok-ink); }
.fx-toolbar { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); background: #fcfbfe; }
.fx-toolbar .form-label { color: var(--fx-muted); font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem; }
.fx-chips { display: flex; flex-wrap: wrap; align-items: center; gap: .45rem; margin-top: .75rem; padding-top: .75rem; border-top: 1px dashed var(--fx-line); }
.fx-chip { display: inline-flex; align-items: center; gap: .35rem; padding: .2rem .6rem; border-radius: 999px; background: var(--fx-brand-soft); color: var(--fx-brand); font-size: .74rem; font-weight: 600; border: 1px solid var(--fx-brand-line); text-decoration: none; }
.fx-chip:hover { background: var(--fx-brand); color: #fff; border-color: var(--fx-brand); }
.fx-table-card { overflow: hidden; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem .85rem; border-bottom: 1px solid var(--fx-line); background: var(--fx-surface-soft, #f8f7fc); color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table thead th a { color: inherit; text-decoration: none; }
.fx-table tbody td { padding: .85rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-col-no { width: 140px; }
.fx-col-act { width: 160px; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .78rem; font-weight: 600; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-pager-wrap { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; color: var(--fx-muted); font-size: .825rem; }
.fx .pagination { margin: 0; gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx admission-enquiry-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Admissions · Enquiries</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Track public &amp; walk-in admission enquiries, log follow-ups, and convert leads into applications.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-up-right-from-square me-1" aria-hidden="true"></i> Public Form', ['public'], ['class' => 'btn btn-ghost', 'target' => '_blank']) ?>
            <?= Html::a('<i class="fa-solid fa-folder-open me-1" aria-hidden="true"></i> Applications', ['/admission/application/index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Add Enquiry', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <!-- KPI Row -->
    <div class="fx-kpis">
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Total Enquiries</div>
            <div class="fx-kpi-val"><?= $counts['total'] ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">New Leads</div>
            <div class="fx-kpi-val is-brand"><?= $counts['new'] ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Contacted</div>
            <div class="fx-kpi-val is-warn"><?= $counts['contacted'] ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Converted</div>
            <div class="fx-kpi-val is-ok"><?= $counts['converted'] ?></div>
        </div>
    </div>

    <?php
    $activeChips = [];
    if ($searchModel->q !== null && $searchModel->q !== '') {
        $activeChips[] = 'Search: "' . $searchModel->q . '"';
    }
    if ($searchModel->course_id && isset($lists['course'][$searchModel->course_id])) {
        $activeChips[] = 'Course: ' . $lists['course'][$searchModel->course_id];
    }
    if ($searchModel->status && isset(AdmissionEnquiry::statusOptions()[$searchModel->status])) {
        $activeChips[] = 'Status: ' . AdmissionEnquiry::statusOptions()[$searchModel->status];
    }
    ?>

    <!-- Enquiries Table Card -->
    <div class="fx-card fx-table-card">
        <div class="fx-toolbar">
            <form method="get" action="<?= Url::to(['index']) ?>" class="row g-2 align-items-end">
                <div class="col-md-4 col-sm-6">
                    <label class="form-label" for="enq-q">Search</label>
                    <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Enquiry no, name, phone, email...', 'id' => 'enq-q']) ?>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="enq-course">Course</label>
                    <?= Html::activeDropDownList($searchModel, 'course_id', $lists['course'], ['prompt' => 'All Courses', 'class' => 'form-select form-select-sm', 'id' => 'enq-course']) ?>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="enq-status">Status</label>
                    <?= Html::activeDropDownList($searchModel, 'status', AdmissionEnquiry::statusOptions(), ['prompt' => 'All Statuses', 'class' => 'form-select form-select-sm', 'id' => 'enq-status']) ?>
                </div>
                <div class="col-md-2 col-sm-6 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="fa-solid fa-filter me-1" aria-hidden="true"></i> Filter</button>
                    <a href="<?= Url::to(['index']) ?>" class="btn btn-sm btn-ghost" title="Reset" aria-label="Reset filters"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></a>
                </div>
            </form>
            <?php if ($activeChips): ?>
                <div class="fx-chips">
                    <span class="text-muted small fw-semibold me-1">Active:</span>
                    <?php foreach ($activeChips as $chip): ?>
                        <span class="fx-chip"><?= Html::encode($chip) ?></span>
                    <?php endforeach; ?>
                    <a href="<?= Url::to(['index']) ?>" class="small text-decoration-none ms-auto fw-semibold" style="color:var(--fx-brand)">Clear all</a>
                </div>
            <?php endif; ?>
        </div>
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover align-middle fx-table'],
                'layout' => "{items}\n<div class='fx-pager-wrap'>{summary}{pager}</div>",
                'emptyText' => '<div class="text-center py-5 text-muted"><i class="fa-solid fa-inbox fa-2x mb-2 d-block" aria-hidden="true"></i>No enquiries found yet.</div>',
                'columns' => [
                    [
                        'attribute' => 'enquiry_no',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'fx-col-no'],
                        'value' => function (AdmissionEnquiry $m) {
                            return Html::a('<span class="fx-pill fx-tone-neutral fx-mono">' . Html::encode($m->enquiry_no ?: ('#' . $m->id)) . '</span>', ['view', 'id' => $m->id], ['class' => 'text-decoration-none']);
                        },
                    ],
                    [
                        'attribute' => 'student_name',
                        'label' => 'Applicant',
                        'format' => 'raw',
                        'value' => function (AdmissionEnquiry $m) {
                            $sub = $m->guardian_name ? ('Guardian: ' . Html::encode($m->guardian_name)) : '';
                            return '<div class="fw-semibold">' . Html::encode($m->student_name) . '</div>'
                                . ($sub ? '<small class="text-muted">' . $sub . '</small>' : '');
                        },
                    ],
                    [
                        'attribute' => 'phone',
                        'label' => 'Contact',
                        'format' => 'raw',
                        'value' => function (AdmissionEnquiry $m) {
                            return '<div><i class="fa-solid fa-phone text-muted me-1 small" aria-hidden="true"></i>' . Html::encode($m->phone) . '</div>'
                                . ($m->email ? '<small class="text-muted">' . Html::encode($m->email) . '</small>' : '');
                        },
                    ],
                    [
                        'attribute' => 'course_id',
                        'label' => 'Course',
                        'value' => function (AdmissionEnquiry $m) {
                            return $m->course ? $m->course->name : '—';
                        },
                    ],
                    [
                        'attribute' => 'follow_up_date',
                        'value' => function (AdmissionEnquiry $m) {
                            return $m->follow_up_date ? Yii::$app->formatter->asDate($m->follow_up_date) : '—';
                        },
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function (AdmissionEnquiry $m) use ($enquiryPill) {
                            $label = AdmissionEnquiry::statusOptions()[$m->status] ?? ucfirst($m->status);
                            [$tone, $icon] = $enquiryPill((string) $m->status);
                            return '<span class="fx-pill fx-tone-' . $tone . '"><i class="fa-solid ' . $icon . '" aria-hidden="true"></i>' . Html::encode($label) . '</span>';
                        },
                    ],
                    [
                        'label' => 'Actions',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'text-end fx-col-act'],
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'value' => function (AdmissionEnquiry $m) {
                            $btns = Html::a('<i class="fa-solid fa-eye" aria-hidden="true"></i>', ['view', 'id' => $m->id], [
                                'class' => 'btn btn-sm btn-ghost me-1',
                                'title' => 'View & Follow-up',
                                'aria-label' => 'View enquiry',
                            ]);
                            if ($m->status !== AdmissionEnquiry::STATUS_CONVERTED) {
                                $btns .= Html::a('<i class="fa-solid fa-file-circle-plus" aria-hidden="true"></i>', ['/admission/application/create', 'enquiry_id' => $m->id], [
                                    'class' => 'btn btn-sm btn-ghost me-1',
                                    'title' => 'Convert to Admission',
                                    'aria-label' => 'Convert enquiry to admission',
                                ]);
                            }
                            $btns .= Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i>', ['delete', 'id' => $m->id], [
                                'class' => 'btn btn-sm btn-ghost text-danger',
                                'title' => 'Delete',
                                'aria-label' => 'Delete enquiry',
                                'data' => ['method' => 'post', 'confirm' => 'Delete this enquiry?'],
                            ]);
                            return $btns;
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
