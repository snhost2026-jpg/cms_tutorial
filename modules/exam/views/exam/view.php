<?php

use app\modules\exam\models\Exam;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\exam\models\Exam */
/* @var $assignedQuestions app\modules\exam\models\ExamQuestion[] */
/* @var $attemptCount int */
/* @var $submittedCount int */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Online Exams', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$totalMarks = 0;
foreach ($assignedQuestions as $q) {
    $totalMarks += (float) $q->marks;
}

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
    --fx-info: #0284c7; --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .75rem; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; margin-bottom: 1.25rem; }
.fx-kpi { padding: 1.15rem 1.25rem; }
.fx-kpi-label { color: var(--fx-muted); font-size: .78rem; font-weight: 600; }
.fx-kpi-val { margin-top: .35rem; font-size: 1.45rem; font-weight: 700; letter-spacing: -.02em; }
.fx-card-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; padding: .95rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
.fx-card-body { padding: 1.25rem; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-q-item { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-q-item:last-child { border-bottom: 0; }
</style>

<div class="fx exam-view">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Online Examination · Overview</div>
            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                <h1 class="fx-title mb-0"><?= Html::encode($model->title) ?></h1>
                <?php
                $statusLabel = Exam::statusOptions()[$model->status] ?? ucfirst($model->status);
                $stTone = $model->status === Exam::STATUS_PUBLISHED ? 'ok' : ($model->status === Exam::STATUS_DRAFT ? 'info' : 'neutral');
                $stIcon = $model->status === Exam::STATUS_PUBLISHED ? 'fa-circle-check' : ($model->status === Exam::STATUS_DRAFT ? 'fa-hourglass-half' : 'fa-lock');
                ?>
                <span class="fx-pill fx-tone-<?= $stTone ?>">
                    <i class="fa-solid <?= $stIcon ?>" aria-hidden="true"></i><?= Html::encode($statusLabel) ?>
                </span>
            </div>
            <p class="fx-sub"><?= $model->description ? Html::encode($model->description) : 'No custom description provided.' ?></p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back', ['index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-pen me-1" aria-hidden="true"></i> Edit', ['update', 'id' => $model->id], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-chart-column me-1" aria-hidden="true"></i> Results (' . $submittedCount . ')', ['results', 'id' => $model->id], ['class' => 'btn btn-ghost']) ?>
            <?php if ($model->status !== Exam::STATUS_PUBLISHED): ?>
                <?= Html::a('<i class="fa-solid fa-rocket me-1" aria-hidden="true"></i> Publish', ['set-status', 'id' => $model->id, 'status' => Exam::STATUS_PUBLISHED], [
                    'class' => 'btn btn-ghost',
                    'data' => ['method' => 'post', 'confirm' => 'Publish this exam so eligible students can see and take it?'],
                ]) ?>
            <?php else: ?>
                <?= Html::a('<i class="fa-solid fa-lock me-1" aria-hidden="true"></i> Close Exam', ['set-status', 'id' => $model->id, 'status' => Exam::STATUS_CLOSED], [
                    'class' => 'btn btn-ghost',
                    'data' => ['method' => 'post', 'confirm' => 'Close this exam? Students will no longer be able to start it.'],
                ]) ?>
            <?php endif; ?>
            <?= Html::a('<i class="fa-solid fa-list-check me-1" aria-hidden="true"></i> Questions (' . count($assignedQuestions) . ')', ['questions', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

<!-- Summary KPI Row -->
    <div class="fx-kpis">
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Questions &amp; Marks</div>
            <div class="fx-kpi-val"><?= count($assignedQuestions) ?> Qs <span class="fs-6 text-muted fw-normal">/ <?= rtrim(rtrim(number_format($totalMarks, 2), '0'), '.') ?> marks</span></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Duration</div>
            <div class="fx-kpi-val"><?= $model->duration_minutes ? ($model->duration_minutes . ' min') : 'Untimed' ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Pass Percentage</div>
            <div class="fx-kpi-val"><?= $model->pass_percentage !== null ? (rtrim(rtrim(number_format((float) $model->pass_percentage, 2), '0'), '.') . '%') : 'None' ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Student Attempts</div>
            <div class="fx-kpi-val" style="color:var(--fx-brand)"><?= $submittedCount ?> <span class="fs-6 text-muted fw-normal">submitted / <?= $attemptCount ?> total</span></div>
        </div>
    </div>

    <!-- Configuration Details -->
    <div class="fx-card mb-4">
        <div class="fx-card-head">
            <h2><i class="fa-solid fa-sliders me-2" style="color:var(--fx-brand)" aria-hidden="true"></i>Exam Configuration</h2>
        </div>
        <div class="fx-card-body">
            <div class="row g-3">
                <div class="col-md-3"><span class="text-muted small d-block">Course</span><strong><?= $model->course ? Html::encode($model->course->name) : 'All Courses' ?></strong></div>
                <div class="col-md-3"><span class="text-muted small d-block">Batch</span><strong><?= $model->batch ? Html::encode($model->batch->name) : 'All Batches' ?></strong></div>
                <div class="col-md-3"><span class="text-muted small d-block">Section</span><strong><?= $model->section ? Html::encode($model->section->name) : 'All Sections' ?></strong></div>
                <div class="col-md-3"><span class="text-muted small d-block">Subject</span><strong><?= $model->subject ? Html::encode($model->subject->name) : 'Any Subject' ?></strong></div>
                <div class="col-md-3"><span class="text-muted small d-block">Start Date &amp; Time</span><strong><?= $model->start_time ? Yii::$app->formatter->asDatetime($model->start_time) : 'No start restriction' ?></strong></div>
                <div class="col-md-3"><span class="text-muted small d-block">End Date &amp; Time</span><strong><?= $model->end_time ? Yii::$app->formatter->asDatetime($model->end_time) : 'No end restriction' ?></strong></div>
                <div class="col-md-3"><span class="text-muted small d-block">Shuffle Questions</span><strong><?= $model->shuffle_questions ? '<span style="color:var(--fx-ok-ink)">Enabled</span>' : '<span class="text-muted">Disabled</span>' ?></strong></div>
                <div class="col-md-3"><span class="text-muted small d-block">Show Result Immediately</span><strong><?= $model->show_result ? '<span style="color:var(--fx-ok-ink)">Enabled</span>' : '<span class="text-muted">Disabled</span>' ?></strong></div>
            </div>
        </div>
    </div>

    <!-- Assigned Questions Preview -->
    <div class="fx-card">
        <div class="fx-card-head">
            <h2><i class="fa-solid fa-list-ol me-2" style="color:var(--fx-brand)" aria-hidden="true"></i>Assigned Questions (<?= count($assignedQuestions) ?>)</h2>
            <?= Html::a('<i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i> Select / Add Questions', ['questions', 'id' => $model->id], ['class' => 'btn btn-sm btn-ghost']) ?>
        </div>
        <div>
            <?php if (empty($assignedQuestions)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-circle-exclamation fa-2x mb-2 d-block" aria-hidden="true"></i>
                    No questions assigned yet. Click <strong>Select / Add Questions</strong> before publishing.
                </div>
            <?php else: ?>
                <?php foreach ($assignedQuestions as $idx => $q): ?>
                    <div class="fx-q-item">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="fw-semibold">
                                <span class="fx-pill fx-tone-neutral me-2">Q<?= $idx + 1 ?></span>
                                <?= Html::encode($q->question_text) ?>
                            </div>
                            <span class="fx-pill fx-tone-brand flex-shrink-0"><?= rtrim(rtrim(number_format((float) $q->marks, 2), '0'), '.') ?> mark(s)</span>
                        </div>
                        <div class="row g-2 mt-2 small">
                            <?php foreach ($q->getAvailableOptions() as $optKey => $optVal): ?>
                                <div class="col-md-6">
                                    <span class="fx-pill <?= $optKey === $q->correct_option ? 'fx-tone-ok' : 'fx-tone-neutral' ?> me-1"><?= $optKey ?></span>
                                    <span class="<?= $optKey === $q->correct_option ? 'fw-semibold' : 'text-muted' ?>"><?= Html::encode($optVal) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
