<?php

use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\ExamType;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\evaluation\models\EvalMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $lists array */

$this->title = 'Offline Exams';
$this->params['breadcrumbs'][] = ['label' => 'Evaluation'];
$this->params['breadcrumbs'][] = $this->title;

$hasFilters = ($searchModel->q !== null && $searchModel->q !== '')
    || !empty($searchModel->course_id)
    || !empty($searchModel->batch_id)
    || ($searchModel->status !== null && $searchModel->status !== '')
    || !empty($searchModel->exam_type);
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
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; transition: all .15s ease; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .7rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    --bs-btn-active-bg: var(--fx-brand-dark); --bs-btn-active-border-color: var(--fx-brand-dark);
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
.fx-link { color: var(--fx-ink); font-weight: 700; text-decoration: none; display: block; }
.fx-link:hover { color: var(--fx-brand); text-decoration: underline; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand-dark); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-prog { width: 120px; height: 6px; border-radius: 999px; background: var(--fx-line); overflow: hidden; margin-top: .25rem; }
.fx-prog-fill { height: 100%; border-radius: 999px; background: var(--fx-brand); }
.fx-prog-fill.is-done { background: var(--fx-ok); }
.fx-pager-wrap { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; color: var(--fx-muted); font-size: .825rem; }
.fx .pagination { margin: 0; gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx-empty { text-align: center; padding: 3rem 1.5rem; color: var(--fx-muted); }
@media (prefers-reduced-motion: reduce) {
    .fx .btn { transition: none; }
}
</style>

<div class="fx eval-exam-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Evaluation</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Create offline exams, track paper mark-entry progress across teachers, verify marks, and publish results.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i> My Papers', ['/evaluation/paper/index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Create exam', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="fx-card">
        <div class="fx-toolbar">
            <?php $form = ActiveForm::begin([
                'action' => ['index'],
                'method' => 'get',
                'options' => ['class' => 'row g-2 align-items-end'],
            ]); ?>
                <div class="col-12 col-md-3">
                    <label class="form-label" for="q">Exam title</label>
                    <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Search exam title...', 'id' => 'q']) ?>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="course_id">Course</label>
                    <?= Html::activeDropDownList($searchModel, 'course_id', $lists['course'] ?? [], ['prompt' => 'All courses', 'class' => 'form-select form-select-sm', 'id' => 'course_id']) ?>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="batch_id">Batch</label>
                    <?= Html::activeDropDownList($searchModel, 'batch_id', $lists['batch'] ?? [], ['prompt' => 'All batches', 'class' => 'form-select form-select-sm', 'id' => 'batch_id']) ?>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="exam_type">Type</label>
                    <?= Html::activeDropDownList($searchModel, 'exam_type', ExamType::options(), ['prompt' => 'All types', 'class' => 'form-select form-select-sm', 'id' => 'exam_type']) ?>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="status">Status</label>
                    <?= Html::activeDropDownList($searchModel, 'status', ExamStatus::options(), ['prompt' => 'All statuses', 'class' => 'form-select form-select-sm', 'id' => 'status']) ?>
                </div>
                <div class="col-12 col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100" title="Filter">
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
                . '<div class="mb-2" style="font-size:1.5rem;color:var(--fx-brand);"><i class="fa-solid fa-clipboard-list" aria-hidden="true"></i></div>'
                . '<p class="fw-bold mb-1" style="color:var(--fx-ink);">' . ($hasFilters ? 'No exams match these filters.' : 'No offline exams created yet.') . '</p>'
                . '<p class="small mb-3">' . ($hasFilters ? 'Adjust or clear your filters to see all exams.' : 'Create your first offline exam to add subject papers and open marks entry.') . '</p>'
                . ($hasFilters ? Html::a('Clear filters', ['index'], ['class' => 'btn btn-ghost btn-sm']) : Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Create exam', ['create'], ['class' => 'btn btn-primary btn-sm']))
                . '</div>',
            'emptyTextOptions' => ['tag' => 'div'],
            'columns' => [
                [
                    'attribute' => 'title',
                    'format' => 'raw',
                    'value' => function ($model) {
                        /** @var \app\modules\evaluation\models\EvalMaster $model */
                        $dates = '';
                        if ($model->start_date || $model->end_date) {
                            $dates = trim(($model->start_date ?: '?') . ' to ' . ($model->end_date ?: '?'));
                        }
                        return Html::a(Html::encode($model->title), ['view', 'id' => $model->id], ['class' => 'fx-link'])
                            . ($dates !== '' ? '<div class="small text-muted">' . Html::encode($dates) . '</div>' : '');
                    },
                ],
                [
                    'label' => 'Course & Batch',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $c = $model->course ? $model->course->name : ('Course #' . $model->course_id);
                        $b = $model->batch ? $model->batch->name : ('Batch #' . $model->batch_id);
                        return '<div class="fw-semibold">' . Html::encode($c) . '</div>'
                            . '<div class="small text-muted">' . Html::encode($b) . '</div>';
                    },
                ],
                [
                    'attribute' => 'exam_type',
                    'label' => 'Type',
                    'format' => 'raw',
                    'value' => function ($model) {
                        /** @var \app\modules\evaluation\models\EvalMaster $model */
                        return '<span class="fx-pill fx-tone-neutral">' . Html::encode($model->getExamTypeEnum()->label()) . '</span>';
                    },
                ],
                [
                    'attribute' => 'status',
                    'label' => 'Status',
                    'format' => 'raw',
                    'value' => function ($model) {
                        /** @var \app\modules\evaluation\models\EvalMaster $model */
                        $st = $model->getStatusEnum();
                        return '<span class="fx-pill fx-tone-' . $st->tone() . '"><i class="fa-solid ' . $st->icon() . '" aria-hidden="true"></i> ' . Html::encode($st->label()) . '</span>';
                    },
                ],
                [
                    'label' => 'Overall Progress',
                    'format' => 'raw',
                    'value' => function ($model) {
                        /** @var \app\modules\evaluation\models\EvalMaster $model */
                        $sum = $model->getProgressSummary();
                        $tp = (int) $sum['total_papers'];
                        $vp = (int) $sum['verified_papers'];
                        if ($tp === 0) {
                            return '<span class="small text-muted">No papers yet</span>';
                        }
                        $tm = (int) $sum['total_marks'];
                        $em = (int) $sum['entered_marks'];
                        $pct = $tm > 0 ? min(100, (int) round(($em / $tm) * 100)) : 0;
                        $done = ($vp === $tp) || ($tm > 0 && $em === $tm);
                        $label = $tm > 0 ? "{$em}/{$tm} marks · {$vp}/{$tp} verified" : "{$tp} paper(s) configured";
                        return '<div class="small fw-semibold">' . Html::encode($label) . '</div>'
                            . '<div class="fx-prog"><div class="fx-prog-fill ' . ($done ? 'is-done' : '') . '" style="width:' . $pct . '%;"></div></div>';
                    },
                ],
                [
                    'label' => '',
                    'format' => 'raw',
                    'contentOptions' => ['class' => 'text-end', 'style' => 'white-space:nowrap;'],
                    'value' => function ($model) {
                        $btns = [
                            Html::a('<i class="fa-solid fa-folder-open me-1" aria-hidden="true"></i> Open', ['view', 'id' => $model->id], ['class' => 'btn btn-sm btn-ghost']),
                        ];
                        if (!$model->isLocked()) {
                            $btns[] = Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i>', ['update', 'id' => $model->id], ['class' => 'btn btn-sm btn-ghost', 'title' => 'Edit exam', 'aria-label' => 'Edit exam']);
                        }
                        return '<div class="d-inline-flex gap-1">' . implode('', $btns) . '</div>';
                    },
                ],
            ],
        ]) ?>
    </div>
</div>
