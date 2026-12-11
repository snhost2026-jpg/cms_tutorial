<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $attempt app\modules\exam\models\ExamAttempt */
/* @var $exam app\modules\exam\models\Exam */
/* @var $questionIds int[] */
/* @var $questions app\modules\exam\models\ExamQuestion[] */
/* @var $answers app\modules\exam\models\ExamAttemptAnswer[] */

$this->title = 'Answer Sheet: ' . $attempt->getStudentDisplayName();
$this->params['breadcrumbs'][] = ['label' => 'Online Exams', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $exam->title, 'url' => ['results', 'id' => $exam->id]];
$this->params['breadcrumbs'][] = $attempt->getStudentDisplayName();
?>

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-brand: #5b3fd9;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e; --fx-ok-soft: #e6f7ef; --fx-ok-ink: #046c4e;
    --fx-bad: #e11d48; --fx-bad-soft: #ffe9ee; --fx-bad-ink: #9f1239;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); padding: 1.25rem; }
.fx-card.is-ok { border-left: 4px solid var(--fx-ok); }
.fx-card.is-bad { border-left: 4px solid var(--fx-bad); }
.fx-card.is-neutral { border-left: 4px solid var(--fx-muted); }
.fx-pill { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .55rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-opt { padding: .6rem .85rem; border: 1px solid var(--fx-line); border-radius: 12px; background: var(--fx-surface-soft, #f8f7fc); font-size: .85rem; }
.fx-opt.is-correct { background: var(--fx-ok-soft); border-color: #b7e6d1; color: var(--fx-ok-ink); font-weight: 600; }
.fx-opt.is-wrong { background: var(--fx-bad-soft); border-color: #fbc3d0; color: var(--fx-bad-ink); }
</style>

<div class="fx exam-attempt-view">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Online Examination · Answer Sheet</div>
            <h1 class="fx-title"><?= Html::encode($attempt->getStudentDisplayName()) ?></h1>
            <p class="fx-sub">
                <?= Html::encode($exam->title) ?> &bull; Score: <strong><?= rtrim(rtrim(number_format((float) $attempt->obtained_marks, 2), '0'), '.') ?> / <?= rtrim(rtrim(number_format((float) $attempt->total_marks, 2), '0'), '.') ?></strong> (<?= number_format((float) $attempt->percentage, 1) ?>%)
            </p>
        </div>
        <div>
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to Results', ['results', 'id' => $exam->id], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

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
                            <span class="fx-pill fx-tone-neutral">Unanswered (0/<?= rtrim(rtrim(number_format((float) $q->marks, 2), '0'), '.') ?>)</span>
                        <?php elseif ($isCorrect): ?>
                            <span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Correct (+<?= rtrim(rtrim(number_format((float) $q->marks, 2), '0'), '.') ?>)</span>
                        <?php else: ?>
                            <span class="fx-pill fx-tone-bad"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>Incorrect (0/<?= rtrim(rtrim(number_format((float) $q->marks, 2), '0'), '.') ?>)</span>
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
                                <?php if ($key === $selected): ?><span class="fx-pill fx-tone-neutral ms-1">Selected</span><?php endif; ?>
                                <?php if ($key === $q->correct_option): ?><span class="fx-pill fx-tone-ok ms-1">Correct</span><?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
