<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $exam app\modules\exam\models\Exam */
/* @var $attempt app\modules\exam\models\ExamAttempt|null */
/* @var $questionCount int */
/* @var $totalMarks float */

$this->title = 'Instructions: ' . $exam->title;
$this->params['breadcrumbs'][] = ['label' => 'My Exams', 'url' => ['index']];
$this->params['breadcrumbs'][] = $exam->title;

$isOpen = $exam->isOpenNow();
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
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .6rem 1.1rem; min-height: 44px; display: inline-flex; align-items: center; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-hero-head { padding: 1.5rem 1.75rem; background: var(--fx-brand); color: #fff; }
.fx-stat-box { padding: .9rem; border: 1px solid var(--fx-line); border-radius: 12px; background: var(--fx-surface-soft, #f8f7fc); text-align: center; }
.fx-actions-bar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; padding-top: 1rem; border-top: 1px solid var(--fx-line); }
</style>

<div class="fx exam-take-instructions">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="fx-card">
                <div class="fx-hero-head">
                    <h1 class="h4 fw-bold mb-1"><?= Html::encode($exam->title) ?></h1>
                    <div class="small" style="opacity:.85;">
                        <?php
                        $parts = [];
                        if ($exam->course) $parts[] = $exam->course->name;
                        if ($exam->batch) $parts[] = $exam->batch->name;
                        if ($exam->section) $parts[] = 'Section ' . $exam->section->name;
                        if ($exam->subject) $parts[] = $exam->subject->name;
                        echo $parts ? Html::encode(implode(' • ', $parts)) : 'Online Examination';
                        ?>
                    </div>
                </div>
                <div class="p-4">

<div class="row g-3 mb-4">
                        <div class="col-4">
                            <div class="fx-stat-box">
                                <div class="text-muted small">Questions</div>
                                <div class="fs-5 fw-bold"><?= $questionCount ?></div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="fx-stat-box">
                                <div class="text-muted small">Total Marks</div>
                                <div class="fs-5 fw-bold"><?= rtrim(rtrim(number_format($totalMarks, 2), '0'), '.') ?></div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="fx-stat-box">
                                <div class="text-muted small">Duration</div>
                                <div class="fs-5 fw-bold"><?= $exam->duration_minutes ? ($exam->duration_minutes . ' min') : 'Untimed' ?></div>
                            </div>
                        </div>
                    </div>

                    <?php if ($exam->description): ?>
                        <div class="mb-4">
                            <h2 class="h6 fw-bold">Exam Notes</h2>
                            <p class="text-muted mb-0"><?= nl2br(Html::encode($exam->description)) ?></p>
                        </div>
                    <?php endif; ?>

                    <h2 class="h6 fw-bold mb-2"><i class="fa-solid fa-circle-info me-1" style="color:var(--fx-brand)" aria-hidden="true"></i> General Instructions</h2>
                    <ul class="text-muted small mb-4">
                        <li>Your answers are saved automatically as soon as you select an option.</li>
                        <li>You can navigate freely between questions using the Question Palette or Next/Previous buttons.</li>
                        <li>Use <strong>Mark for Review</strong> to flag any question you want to revisit before submitting.</li>
                        <?php if ($exam->duration_minutes): ?>
                            <li>Once started, the timer runs continuously for <strong><?= $exam->duration_minutes ?> minutes</strong> and will auto-submit when time expires.</li>
                        <?php endif; ?>
                        <?php if ($exam->pass_percentage !== null): ?>
                            <li>Minimum passing score is <strong><?= rtrim(rtrim(number_format((float) $exam->pass_percentage, 2), '0'), '.') ?>%</strong>.</li>
                        <?php endif; ?>
                        <li>You can only submit this exam once.</li>
                    </ul>

                    <div class="fx-actions-bar">
                        <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to My Exams', ['index'], ['class' => 'btn btn-ghost']) ?>
                        <?php if ($attempt): ?>
                            <?= Html::a('<i class="fa-solid fa-play me-1" aria-hidden="true"></i> Resume Exam', ['paper', 'attempt_id' => $attempt->id], ['class' => 'btn btn-primary']) ?>
                        <?php elseif ($isOpen && $questionCount > 0): ?>
                            <?= Html::beginForm(['start', 'id' => $exam->id], 'post', ['class' => 'd-inline']) ?>
                                <?= Html::submitButton('<i class="fa-solid fa-play me-1" aria-hidden="true"></i> Begin Exam Now', ['class' => 'btn btn-primary']) ?>
                            <?= Html::endForm() ?>
                        <?php else: ?>
                            <button class="btn btn-ghost text-muted" disabled>Not Available</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
