<?php

use app\modules\exam\models\ExamQuestion;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\exam\models\ExamQuestionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $lists array */

$this->title = 'Question Bank';
$this->params['breadcrumbs'][] = ['label' => 'Online Exams', 'url' => ['/exam/exam/index']];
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
    --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
    --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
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
.fx-col-ans { width: 90px; text-align: center; }
.fx-col-marks { width: 85px; text-align: center; }
.fx-col-diff { width: 110px; text-align: center; }
.fx-col-act { width: 120px; }
.fx-pill { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .55rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-pager-wrap { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; color: var(--fx-muted); font-size: .825rem; }
.fx .pagination { margin: 0; gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx exam-question-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Online Examination · Question Bank</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Create reusable MCQ questions and attach them to any exam.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-file-signature me-1" aria-hidden="true"></i> Manage Exams', ['/exam/exam/index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Add Question', ['create'], ['class' => 'btn btn-primary']) ?>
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
    if ($searchModel->subject_id && isset($lists['subject'][$searchModel->subject_id])) {
        $activeChips[] = 'Subject: ' . $lists['subject'][$searchModel->subject_id];
    }
    if ($searchModel->difficulty && isset(ExamQuestion::difficultyOptions()[$searchModel->difficulty])) {
        $activeChips[] = 'Difficulty: ' . ExamQuestion::difficultyOptions()[$searchModel->difficulty];
    }
    ?>

    <!-- Questions Table Card -->
    <div class="fx-card fx-table-card">
        <div class="fx-toolbar">
            <form method="get" action="<?= Url::to(['index']) ?>" class="row g-2 align-items-end">
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="qb-q">Search</label>
                    <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Search question text...', 'id' => 'qb-q']) ?>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="qb-course">Course</label>
                    <?= Html::activeDropDownList($searchModel, 'course_id', $lists['course'], ['prompt' => 'All Courses', 'class' => 'form-select form-select-sm', 'id' => 'qb-course']) ?>
                </div>
                <div class="col-md-2 col-sm-4">
                    <label class="form-label" for="qb-subject">Subject</label>
                    <?= Html::activeDropDownList($searchModel, 'subject_id', $lists['subject'], ['prompt' => 'All Subjects', 'class' => 'form-select form-select-sm', 'id' => 'qb-subject']) ?>
                </div>
                <div class="col-md-2 col-sm-4">
                    <label class="form-label" for="qb-diff">Difficulty</label>
                    <?= Html::activeDropDownList($searchModel, 'difficulty', ExamQuestion::difficultyOptions(), ['prompt' => 'All Levels', 'class' => 'form-select form-select-sm', 'id' => 'qb-diff']) ?>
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
                'emptyText' => '<div class="text-center py-5 text-muted"><i class="fa-solid fa-inbox fa-2x mb-2 d-block" aria-hidden="true"></i>No questions found. Click <strong>Add Question</strong> to create your first MCQ.</div>',
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'headerOptions' => ['class' => 'fx-col-serial'],
                        'contentOptions' => ['class' => 'fx-col-serial'],
                    ],
                    [
                        'attribute' => 'question_text',
                        'label' => 'Question',
                        'format' => 'raw',
                        'value' => function (ExamQuestion $m) {
                            $text = Html::encode(mb_strimwidth($m->question_text, 0, 120, '...'));
                            $meta = [];
                            if ($m->course) {
                                $meta[] = '<span class="fx-pill fx-tone-neutral">' . Html::encode($m->course->name) . '</span>';
                            }
                            if ($m->subject) {
                                $meta[] = '<span class="fx-pill fx-tone-brand">' . Html::encode($m->subject->name) . '</span>';
                            }
                            return '<div class="fw-semibold">' . $text . '</div>'
                                . ($meta ? '<div class="mt-1 d-flex gap-1 flex-wrap">' . implode('', $meta) . '</div>' : '');
                        },
                    ],
                    [
                        'attribute' => 'correct_option',
                        'label' => 'Answer',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'fx-col-ans'],
                        'contentOptions' => ['class' => 'fx-col-ans'],
                        'value' => function (ExamQuestion $m) {
                            return '<span class="fx-pill fx-tone-ok">' . Html::encode($m->correct_option) . '</span>';
                        },
                    ],
                    [
                        'attribute' => 'marks',
                        'headerOptions' => ['class' => 'fx-col-marks'],
                        'contentOptions' => ['class' => 'fx-col-marks'],
                        'value' => function (ExamQuestion $m) {
                            return rtrim(rtrim(number_format((float) $m->marks, 2), '0'), '.');
                        },
                    ],
                    [
                        'attribute' => 'difficulty',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'fx-col-diff'],
                        'contentOptions' => ['class' => 'fx-col-diff'],
                        'value' => function (ExamQuestion $m) {
                            $tone = $m->difficulty === 'hard' ? 'bad' : ($m->difficulty === 'easy' ? 'ok' : 'warn');
                            return '<span class="fx-pill fx-tone-' . $tone . '">' . ucfirst(Html::encode($m->difficulty)) . '</span>';
                        },
                    ],
                    [
                        'label' => 'Actions',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'text-end fx-col-act'],
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'value' => function (ExamQuestion $m) {
                            return Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i>', ['update', 'id' => $m->id], [
                                'class' => 'btn btn-sm btn-ghost me-1',
                                'title' => 'Edit',
                                'aria-label' => 'Edit question',
                            ]) . Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i>', ['delete', 'id' => $m->id], [
                                'class' => 'btn btn-sm btn-ghost text-danger',
                                'title' => 'Delete',
                                'aria-label' => 'Delete question',
                                'data' => ['method' => 'post', 'confirm' => 'Delete this question? It will also be removed from any exams using it.'],
                            ]);
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
