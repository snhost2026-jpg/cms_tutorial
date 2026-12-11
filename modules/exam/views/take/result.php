<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $attempt app\modules\exam\models\ExamAttempt */
/* @var $exam app\modules\exam\models\Exam */
/* @var $showResult bool */
/* @var $questionIds int[] */
/* @var $questions app\modules\exam\models\ExamQuestion[] */
/* @var $answers app\modules\exam\models\ExamAttemptAnswer[] */

$this->title = 'Result: ' . $exam->title;
$this->params['breadcrumbs'][] = ['label' => 'My Exams', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Result';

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
    --fx-ok: #0e9f6e; --fx-ok-soft: #e6f7ef; --fx-ok-ink: #046c4e;
    --fx-bad: #e11d48; --fx-bad-soft: #ffe9ee; --fx-bad-ink: #9f1239;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); padding: 1.35rem; }
.fx-card.is-ok { border-left: 4px solid var(--fx-ok); }
.fx-card.is-bad { border-left: 4px solid var(--fx-bad); }
.fx-card.is-neutral { border-left: 4px solid var(--fx-muted); }
.fx-stat-box { padding: .9rem; border: 1px solid var(--fx-line); border-radius: 12px; background: var(--fx-surface-soft, #f8f7fc); text-align: center; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .65rem; border-radius: 999px; font-size: .78rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-opt { padding: .6rem .85rem; border: 1px solid var(--fx-line); border-radius: 10px; background: var(--fx-surface-soft, #f8f7fc); font-size: .85rem; }
.fx-opt.is-correct { background: var(--fx-ok-soft); border-color: #b7e6d1; color: var(--fx-ok-ink); font-weight: 600; }
.fx-opt.is-wrong { background: var(--fx-bad-soft); border-color: #fbc3d0; color: var(--fx-bad-ink); }
</style>

<div class="fx exam-take-result">

<?php if (!$showResult): ?>
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="fx-card text-center p-5">
                    <div class="mb-3"><i class="fa-solid fa-circle-check fa-4x" style="color:var(--fx-ok)" aria-hidden="true"></i></div>
                    <h1 class="h3 fw-bold mb-2">Exam Submitted Successfully!</h1>
                    <p class="text-muted mb-4">
                        Your responses for <strong><?= Html::encode($exam->title) ?></strong> have been recorded.
                        Results will be shared by your instructor.
                    </p>
                    <div>
                        <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to My Exams', ['index'], ['class' => 'btn btn-primary']) ?>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Score Card -->
        <div class="fx-card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h1 class="h4 fw-bold mb-1"><?= Html::encode($exam->title) ?></h1>
                    <p class="text-muted small mb-0">Submitted on <?= Yii::$app->formatter->asDatetime($attempt->submitted_at) ?> &bull; Time taken: <?= Html::encode($attempt->getFormattedDuration()) ?></p>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <?php if ($attempt->is_passed === 1): ?>
                        <span class="fx-pill fx-tone-ok"><i class="fa-solid fa-trophy" aria-hidden="true"></i> PASSED</span>
                    <?php elseif ($attempt->is_passed === 0): ?>
                        <span class="fx-pill fx-tone-bad"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i> NOT PASSED</span>
                    <?php else: ?>
                        <span class="fx-pill fx-tone-brand"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> COMPLETED</span>
                    <?php endif; ?>
                    <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> My Exams', ['index'], ['class' => 'btn btn-ghost']) ?>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="fx-stat-box">
                        <div class="text-muted small">Score</div>
                        <div class="fs-4 fw-bold" style="color:var(--fx-brand)">
                            <?= rtrim(rtrim(number_format((float) $attempt->obtained_marks, 2), '0'), '.') ?> / <?= rtrim(rtrim(number_format((float) $attempt->total_marks, 2), '0'), '.') ?>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fx-stat-box">
                        <div class="text-muted small">Percentage</div>
                        <div class="fs-4 fw-bold"><?= number_format((float) $attempt->percentage, 1) ?>%</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fx-stat-box">
                        <div class="text-muted small">Correct Answers</div>
                        <div class="fs-4 fw-bold" style="color:var(--fx-ok-ink)"><?= $attempt->correct_count ?> / <?= $attempt->total_questions ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fx-stat-box">
                        <div class="text-muted small">Answered</div>
                        <div class="fs-4 fw-bold"><?= $attempt->answered_count ?> / <?= $attempt->total_questions ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Answer Review -->
        <h2 class="h5 fw-bold mb-3"><i class="fa-solid fa-list-check me-2" style="color:var(--fx-brand)" aria-hidden="true"></i>Answer Review</h2>
        <div class="d-flex flex-column gap-3">
            <?php $n = 1; foreach ($questionIds as $qid): ?>
                <?php if (!isset($questions[$qid])) continue; $q = $questions[$qid]; $ans = $answers[$qid] ?? null; ?>
                <?php
                $selected = $ans ? $ans->selected_option : null;
                $isCorrect = $selected && strtoupper($selected) === strtoupper($q->correct_option);
                $cardTone = !$selected ? 'is-neutral' : ($isCorrect ? 'is-ok' : 'is-bad');
                ?>
                <div class="fx-card <?= $cardTone ?>">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div class="fw-semibold">
                            <span class="fx-pill fx-tone-neutral me-2">Q<?= $n++ ?></span>
                            <?= Html::encode($q->question_text) ?>
                        </div>
                        <div class="flex-shrink-0">
                            <?php if (!$selected): ?>
                                <span class="fx-pill fx-tone-neutral">Unanswered</span>
                            <?php elseif ($isCorrect): ?>
                                <span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Correct</span>
                            <?php else: ?>
                                <span class="fx-pill fx-tone-bad"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>Incorrect</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row g-2">
                        <?php foreach ($q->getAvailableOptions() as $key => $val): ?>
                            <?php
                            $cls = '';
                            if ($key === $q->correct_option) {
                                $cls = 'is-correct';
                            } elseif ($key === $selected && !$isCorrect) {
                                $cls = 'is-wrong';
                            }
                            ?>
                            <div class="col-md-6">
                                <div class="fx-opt <?= $cls ?>">
                                    <strong><?= $key ?>.</strong> <?= Html::encode($val) ?>
                                    <?php if ($key === $selected): ?><span class="fx-pill fx-tone-neutral ms-1">Your Answer</span><?php endif; ?>
                                    <?php if ($key === $q->correct_option): ?><span class="fx-pill fx-tone-ok ms-1">Correct</span><?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
