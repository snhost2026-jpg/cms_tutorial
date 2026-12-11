<?php

use app\modules\exam\models\Exam;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\exam\models\ExamSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $lists array */

$this->title = 'Online Exams';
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
    --fx-ok: #0e9f6e;   --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
    --fx-warn: #d97706; --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-bad: #e11d48;  --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
    --fx-info: #0284c7; --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 4px 16px rgba(27, 27, 58, .03); }
.fx-toolbar { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); background: #fcfbfe; }
.fx-toolbar .form-label { color: var(--fx-muted); font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem; }
.fx-chips { display: flex; flex-wrap: wrap; align-items: center; gap: .45rem; margin-top: .75rem; padding-top: .75rem; border-top: 1px dashed var(--fx-line); }
.fx-chip { display: inline-flex; align-items: center; gap: .35rem; padding: .2rem .6rem; border-radius: 999px; background: var(--fx-brand-soft); color: var(--fx-brand); font-size: .74rem; font-weight: 600; border: 1px solid var(--fx-brand-line); }
.fx-clear-link { font-size: .78rem; font-weight: 600; color: var(--fx-brand); text-decoration: none; margin-left: auto; }
.fx-clear-link:hover { text-decoration: underline; }
.fx-table-card { overflow: hidden; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem .85rem; border-bottom: 1px solid var(--fx-line); background: var(--fx-surface-soft, #f8f7fc); color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table thead th a { color: inherit; text-decoration: none; }
.fx-table tbody td { padding: .85rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-col-serial { width: 55px; text-align: center; color: var(--fx-muted); }
.fx-col-qs { width: 115px; text-align: center; }
.fx-col-status { width: 120px; text-align: center; }
.fx-col-act { width: 220px; }
.fx-link { color: var(--fx-ink); font-weight: 600; text-decoration: none; display: block; }
.fx-link:hover { color: var(--fx-brand); text-decoration: underline; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-pager-wrap { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; color: var(--fx-muted); font-size: .825rem; }
.fx .pagination { margin: 0; gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx exam-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Online Examination</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Create exams, assign questions from the Question Bank, publish, and track student results.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-circle-question me-1" aria-hidden="true"></i> Question Bank', ['/exam/question/index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-laptop-file me-1" aria-hidden="true"></i> My Exams', ['/exam/take/index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Create Exam', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <?php
    $activeChips = [];
    if ($searchModel->q !== null && $searchModel->q !== '') {
        $activeChips[] = 'Title: "' . $searchModel->q . '"';
    }
    if ($searchModel->course_id && isset($lists['course'][$searchModel->course_id])) {
        $activeChips[] = 'Course: ' . $lists['course'][$searchModel->course_id];
    }
    if ($searchModel->batch_id && isset($lists['batch'][$searchModel->batch_id])) {
        $activeChips[] = 'Batch: ' . $lists['batch'][$searchModel->batch_id];
    }
    if ($searchModel->status !== null && $searchModel->status !== '' && isset(Exam::statusOptions()[$searchModel->status])) {
        $activeChips[] = 'Status: ' . Exam::statusOptions()[$searchModel->status];
    }
    ?>

    <!-- Exams Table Card -->
    <div class="fx-card fx-table-card">
        <div class="fx-toolbar">
            <form method="get" action="<?= Url::to(['index']) ?>" class="row g-2 align-items-end">
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="exam-q">Search Title</label>
                    <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Exam title...', 'id' => 'exam-q']) ?>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="exam-course">Course</label>
                    <?= Html::activeDropDownList($searchModel, 'course_id', $lists['course'], ['prompt' => 'All Courses', 'class' => 'form-select form-select-sm', 'id' => 'exam-course']) ?>
                </div>
                <div class="col-md-2 col-sm-4">
                    <label class="form-label" for="exam-batch">Batch</label>
                    <?= Html::activeDropDownList($searchModel, 'batch_id', $lists['batch'], ['prompt' => 'All Batches', 'class' => 'form-select form-select-sm', 'id' => 'exam-batch']) ?>
                </div>
                <div class="col-md-2 col-sm-4">
                    <label class="form-label" for="exam-status">Status</label>
                    <?= Html::activeDropDownList($searchModel, 'status', Exam::statusOptions(), ['prompt' => 'All Statuses', 'class' => 'form-select form-select-sm', 'id' => 'exam-status']) ?>
                </div>
                <div class="col-md-2 col-sm-4 d-flex gap-1">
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
                    <a href="<?= Url::to(['index']) ?>" class="fx-clear-link">Clear all</a>
                </div>
            <?php endif; ?>
        </div>
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover align-middle fx-table'],
                'layout' => "{items}\n<div class='fx-pager-wrap'>{summary}{pager}</div>",
                'emptyText' => '<div class="text-center py-5 text-muted"><i class="fa-solid fa-file-circle-plus fa-2x mb-2 d-block" aria-hidden="true"></i>No exams created yet. Click <strong>Create Exam</strong> to get started.</div>',
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'headerOptions' => ['class' => 'fx-col-serial'],
                        'contentOptions' => ['class' => 'fx-col-serial'],
                    ],
                    [
                        'attribute' => 'title',
                        'format' => 'raw',
                        'value' => function (Exam $m) {
                            $parts = [];
                            if ($m->course) $parts[] = $m->course->name;
                            if ($m->batch) $parts[] = $m->batch->name;
                            if ($m->section) $parts[] = 'Sec ' . $m->section->name;
                            if ($m->subject) $parts[] = $m->subject->name;
                            $sub = $parts ? implode(' • ', array_map([Html::class, 'encode'], $parts)) : 'General (All Students)';
                            return Html::a(Html::encode($m->title), ['view', 'id' => $m->id], ['class' => 'fx-link'])
                                . '<small class="text-muted">' . $sub . '</small>';
                        },
                    ],
                    [
                        'label' => 'Questions',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'fx-col-qs'],
                        'contentOptions' => ['class' => 'fx-col-qs'],
                        'value' => function (Exam $m) {
                            $cnt = $m->getQuestionCount();
                            $marks = rtrim(rtrim(number_format($m->getTotalMarks(), 2), '0'), '.');
                            return '<span class="fw-semibold">' . $cnt . '</span> <small class="text-muted">(' . $marks . 'm)</small>';
                        },
                    ],
                    [
                        'label' => 'Schedule & Time',
                        'format' => 'raw',
                        'value' => function (Exam $m) {
                            $dur = $m->duration_minutes ? ($m->duration_minutes . ' min') : 'Untimed';
                            if ($m->start_time || $m->end_time) {
                                $s = $m->start_time ? Yii::$app->formatter->asDatetime($m->start_time, 'php:M d, h:i A') : 'Anytime';
                                $e = $m->end_time ? Yii::$app->formatter->asDatetime($m->end_time, 'php:M d, h:i A') : 'No End';
                                $win = '<div class="small text-muted mt-1">' . $s . ' → ' . $e . '</div>';
                            } else {
                                $win = '<div class="small text-muted mt-1">Always open when published</div>';
                            }
                            return '<span class="fx-pill fx-tone-neutral"><i class="fa-regular fa-clock" aria-hidden="true"></i>' . $dur . '</span>' . $win;
                        },
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'fx-col-status'],
                        'contentOptions' => ['class' => 'fx-col-status'],
                        'value' => function (Exam $m) {
                            $label = Exam::statusOptions()[$m->status] ?? ucfirst($m->status);
                            if ($m->status === Exam::STATUS_PUBLISHED) {
                                return '<span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>' . Html::encode($label) . '</span>';
                            }
                            if ($m->status === Exam::STATUS_DRAFT) {
                                return '<span class="fx-pill fx-tone-info"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>' . Html::encode($label) . '</span>';
                            }
                            return '<span class="fx-pill fx-tone-neutral">' . Html::encode($label) . '</span>';
                        },
                    ],
                    [
                        'label' => 'Actions',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'text-end fx-col-act'],
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'value' => function (Exam $m) {
                            return Html::a('<i class="fa-solid fa-eye" aria-hidden="true"></i>', ['view', 'id' => $m->id], ['class' => 'btn btn-sm btn-ghost me-1', 'title' => 'Overview', 'aria-label' => 'Exam overview'])
                                . Html::a('<i class="fa-solid fa-list-check" aria-hidden="true"></i>', ['questions', 'id' => $m->id], ['class' => 'btn btn-sm btn-ghost me-1', 'title' => 'Manage Questions', 'aria-label' => 'Manage questions'])
                                . Html::a('<i class="fa-solid fa-chart-column" aria-hidden="true"></i>', ['results', 'id' => $m->id], ['class' => 'btn btn-sm btn-ghost me-1', 'title' => 'Results', 'aria-label' => 'Exam results'])
                                . Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i>', ['update', 'id' => $m->id], ['class' => 'btn btn-sm btn-ghost me-1', 'title' => 'Edit', 'aria-label' => 'Edit exam'])
                                . Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i>', ['delete', 'id' => $m->id], [
                                    'class' => 'btn btn-sm btn-ghost text-danger',
                                    'title' => 'Delete',
                                    'aria-label' => 'Delete exam',
                                    'data' => ['method' => 'post', 'confirm' => 'Delete this exam and all its attempts?'],
                                ]);
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
