<?php

use app\modules\admission\models\AdmissionApplication;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\admission\models\AdmissionApplicationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $lists array */
/* @var $counts array */

$this->title = 'Admission Applications';
$this->params['breadcrumbs'][] = $this->title;

$statusPill = static function (string $status): array {
    switch ($status) {
        case AdmissionApplication::STATUS_ENROLLED:
            return ['ok', 'fa-circle-check'];
        case AdmissionApplication::STATUS_APPROVED:
            return ['info', 'fa-circle-check'];
        case AdmissionApplication::STATUS_PENDING:
            return ['warn', 'fa-hourglass-half'];
        case AdmissionApplication::STATUS_REJECTED:
            return ['bad', 'fa-circle-xmark'];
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
    --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); }
.fx-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.25rem; }
.fx-kpi { padding: 1.1rem 1.25rem; }
.fx-kpi-label { color: var(--fx-muted); font-size: .78rem; font-weight: 600; }
.fx-kpi-val { margin-top: .35rem; font-size: 1.5rem; font-weight: 700; letter-spacing: -.02em; }
.fx-filter { padding: 1.1rem 1.25rem; margin-bottom: 1.25rem; }
.fx-filter .form-label { color: var(--fx-muted); font-size: .75rem; font-weight: 600; margin-bottom: .3rem; }
.fx-table-card { overflow: hidden; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem .85rem; border-bottom: 1px solid var(--fx-line); background: var(--fx-surface-soft, #f8f7fc); color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table thead th a { color: inherit; text-decoration: none; }
.fx-table tbody td { padding: .85rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-col-no { width: 145px; }
.fx-col-act { width: 155px; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .78rem; font-weight: 600; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-pager-wrap { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; color: var(--fx-muted); font-size: .825rem; }
.fx .pagination { margin: 0; gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx admission-application-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Admissions · Applications</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Review admission forms, approve candidates, and enroll students directly into the Student module.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-inbox me-1" aria-hidden="true"></i> Enquiries', ['/admission/enquiry/index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-up-right-from-square me-1" aria-hidden="true"></i> Public Enquiry Page', ['/admission/enquiry/public'], ['class' => 'btn btn-ghost', 'target' => '_blank']) ?>
            <?= Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> New Admission', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <!-- KPI Row -->
    <div class="fx-kpis">
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Total Applications</div>
            <div class="fx-kpi-val"><?= $counts['total'] ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Pending Review</div>
            <div class="fx-kpi-val" style="color:var(--fx-warn-ink)"><?= $counts['pending'] ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Approved</div>
            <div class="fx-kpi-val" style="color:var(--fx-info-ink)"><?= $counts['approved'] ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Enrolled Students</div>
            <div class="fx-kpi-val" style="color:var(--fx-ok-ink)"><?= $counts['enrolled'] ?></div>
        </div>
    </div>

    <!-- Applications Table with Integrated Toolbar -->
    <div class="fx-card fx-table-card">
        <div class="p-3 border-bottom" style="border-color:var(--fx-line) !important;">
            <form method="get" action="<?= Url::to(['index']) ?>" class="row g-2 align-items-end">
                <div class="col-md-4 col-sm-6">
                    <label class="form-label" for="adm-q">Search</label>
                    <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Application no, name, phone, email...', 'id' => 'adm-q']) ?>
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="form-label" for="adm-course">Course</label>
                    <?= Html::activeDropDownList($searchModel, 'course_id', $lists['course'], ['prompt' => 'All Courses', 'class' => 'form-select form-select-sm', 'id' => 'adm-course']) ?>
                </div>
                <div class="col-md-2 col-sm-4">
                    <label class="form-label" for="adm-batch">Batch</label>
                    <?= Html::activeDropDownList($searchModel, 'batch_id', $lists['batch'], ['prompt' => 'All Batches', 'class' => 'form-select form-select-sm', 'id' => 'adm-batch']) ?>
                </div>
                <div class="col-md-2 col-sm-4">
                    <label class="form-label" for="adm-status">Status</label>
                    <?= Html::activeDropDownList($searchModel, 'status', AdmissionApplication::statusOptions(), ['prompt' => 'All Statuses', 'class' => 'form-select form-select-sm', 'id' => 'adm-status']) ?>
                </div>
                <div class="col-md-2 col-sm-4 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="fa-solid fa-filter me-1" aria-hidden="true"></i> Filter</button>
                    <a href="<?= Url::to(['index']) ?>" class="btn btn-sm btn-ghost" title="Reset" aria-label="Reset filters"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></a>
                </div>
            </form>
        </div>
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover align-middle fx-table'],
                'layout' => "{items}\n<div class='fx-pager-wrap'>{summary}{pager}</div>",
                'emptyText' => '<div class="text-center py-5 text-muted"><i class="fa-solid fa-folder-open fa-2x mb-2 d-block" aria-hidden="true"></i>No admission applications yet. Click <strong>New Admission</strong> or convert an enquiry.</div>',
                'columns' => [
                    [
                        'attribute' => 'application_no',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'fx-col-no'],
                        'value' => function (AdmissionApplication $m) {
                            return Html::a('<span class="fx-pill fx-tone-neutral fx-mono">' . Html::encode($m->application_no ?: ('#' . $m->id)) . '</span>', ['view', 'id' => $m->id], ['class' => 'text-decoration-none']);
                        },
                    ],
                    [
                        'label' => 'Applicant',
                        'format' => 'raw',
                        'value' => function (AdmissionApplication $m) {
                            return '<div class="fw-semibold">' . Html::encode($m->getFullName()) . '</div>'
                                . '<small class="text-muted">' . Html::encode($m->phone) . ($m->email ? ' • ' . Html::encode($m->email) : '') . '</small>';
                        },
                    ],
                    [
                        'label' => 'Class Placement',
                        'format' => 'raw',
                        'value' => function (AdmissionApplication $m) {
                            $parts = [];
                            if ($m->course) $parts[] = $m->course->name;
                            if ($m->batch) $parts[] = $m->batch->name;
                            if ($m->section) $parts[] = 'Sec ' . $m->section->name;
                            return $parts ? Html::encode(implode(' • ', $parts)) : '<span class="text-muted">Not assigned</span>';
                        },
                    ],
                    [
                        'attribute' => 'admission_date',
                        'value' => function (AdmissionApplication $m) {
                            return $m->admission_date ? Yii::$app->formatter->asDate($m->admission_date) : '—';
                        },
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function (AdmissionApplication $m) use ($statusPill) {
                            $label = AdmissionApplication::statusOptions()[$m->status] ?? ucfirst($m->status);
                            [$tone, $icon] = $statusPill((string) $m->status);
                            $html = '<span class="fx-pill fx-tone-' . $tone . '"><i class="fa-solid ' . $icon . '" aria-hidden="true"></i>' . Html::encode($label) . '</span>';
                            if ($m->student && $m->student->info && $m->student->info->stu_unique_id) {
                                $html .= '<div class="small text-muted fx-mono mt-1">' . Html::encode($m->student->info->stu_unique_id) . '</div>';
                            }
                            return $html;
                        },
                    ],
                    [
                        'label' => 'Actions',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'text-end fx-col-act'],
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'value' => function (AdmissionApplication $m) {
                            $btns = Html::a('<i class="fa-solid fa-eye" aria-hidden="true"></i>', ['view', 'id' => $m->id], ['class' => 'btn btn-sm btn-ghost me-1', 'title' => 'View', 'aria-label' => 'View application']);
                            $btns .= Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i>', ['update', 'id' => $m->id], ['class' => 'btn btn-sm btn-ghost me-1', 'title' => 'Edit', 'aria-label' => 'Edit application']);
                            $btns .= Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i>', ['delete', 'id' => $m->id], [
                                'class' => 'btn btn-sm btn-ghost text-danger',
                                'title' => 'Delete',
                                'aria-label' => 'Delete application',
                                'data' => ['method' => 'post', 'confirm' => 'Delete this admission application?'],
                            ]);
                            return $btns;
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
