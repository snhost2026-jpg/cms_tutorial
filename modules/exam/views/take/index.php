<?php

use app\modules\exam\models\ExamAttempt;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $exams app\modules\exam\models\Exam[] */
/* @var $attempts app\modules\exam\models\ExamAttempt[] */
/* @var $student app\modules\student\models\StuMaster|null */
/* @var $isAdmin bool */

$this->title = 'My Exams';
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
    --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .6rem 1rem; min-height: 42px; display: inline-flex; align-items: center; justify-content: center; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); }
.fx-exam-card { padding: 1.35rem; height: 100%; display: flex; flex-direction: column; }
.fx-pill { display: inline-flex; align-items: center; gap: .3rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-win-box { padding: .6rem .8rem; border-radius: 12px; background: var(--fx-surface-soft, #f8f7fc); border: 1px solid var(--fx-line); color: var(--fx-muted); font-size: .8rem; margin-bottom: 1rem; }
</style>

<div class="fx exam-take-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Online Examination · Portal</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">
                <?php if ($isAdmin): ?>
                    Showing all published exams (Admin/Staff preview mode).
                <?php else: ?>
                    View your upcoming, active, and completed online exams.
                <?php endif; ?>
            </p>
        </div>
        <?php if ($isAdmin): ?>
            <div>
                <?= Html::a('<i class="fa-solid fa-sliders me-1" aria-hidden="true"></i> Manage Exams', ['/exam/exam/index'], ['class' => 'btn btn-ghost']) ?>
            </div>
        <?php endif; ?>
    </div>

<?php if (empty($exams)): ?>
        <div class="fx-card text-center py-5 px-3 text-muted">
            <i class="fa-solid fa-calendar-check fa-3x mb-3 d-block" style="color:var(--fx-brand-line)" aria-hidden="true"></i>
            <h2 class="h5 fw-semibold" style="color:var(--fx-ink)">No Published Exams Available</h2>
            <p class="small mb-0">When your instructor publishes an exam for your class, it will appear here automatically.</p>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($exams as $exam): ?>
                <?php
                $attempt = $attempts[$exam->id] ?? null;
                $state = $exam->getAvailabilityState();
                $qCount = $exam->getQuestionCount();
                $totalMarks = rtrim(rtrim(number_format($exam->getTotalMarks(), 2), '0'), '.');
                ?>
                <div class="col-md-6 col-xl-4">
                    <div class="fx-card fx-exam-card">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h2 class="h5 fw-bold mb-0"><?= Html::encode($exam->title) ?></h2>
                            <?php if ($attempt && $attempt->status === ExamAttempt::STATUS_SUBMITTED): ?>
                                <span class="fx-pill fx-tone-ok flex-shrink-0"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Completed</span>
                            <?php elseif ($attempt && $attempt->status === ExamAttempt::STATUS_IN_PROGRESS): ?>
                                <span class="fx-pill fx-tone-warn flex-shrink-0"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>In Progress</span>
                            <?php elseif ($state === 'open'): ?>
                                <span class="fx-pill fx-tone-brand flex-shrink-0"><i class="fa-solid fa-circle-play" aria-hidden="true"></i>Available</span>
                            <?php elseif ($state === 'upcoming'): ?>
                                <span class="fx-pill fx-tone-info flex-shrink-0"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>Upcoming</span>
                            <?php else: ?>
                                <span class="fx-pill fx-tone-neutral flex-shrink-0">Ended</span>
                            <?php endif; ?>
                        </div>

                        <div class="small text-muted mb-3">
                            <?php
                            $tags = [];
                            if ($exam->course) $tags[] = $exam->course->name;
                            if ($exam->batch) $tags[] = $exam->batch->name;
                            if ($exam->section) $tags[] = 'Sec ' . $exam->section->name;
                            if ($exam->subject) $tags[] = $exam->subject->name;
                            echo $tags ? Html::encode(implode(' • ', $tags)) : 'General Exam';
                            ?>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="fx-pill fx-tone-neutral"><i class="fa-solid fa-list-ol" aria-hidden="true"></i><?= $qCount ?> Questions</span>
                            <span class="fx-pill fx-tone-neutral"><i class="fa-solid fa-star" aria-hidden="true"></i><?= $totalMarks ?> Marks</span>
                            <span class="fx-pill fx-tone-neutral"><i class="fa-regular fa-clock" aria-hidden="true"></i><?= $exam->duration_minutes ? ($exam->duration_minutes . ' min') : 'Untimed' ?></span>
                        </div>

                        <?php if ($exam->start_time || $exam->end_time): ?>
                            <div class="fx-win-box">
                                <?php if ($exam->start_time): ?>
                                    <div><i class="fa-regular fa-calendar me-1" aria-hidden="true"></i> Starts: <?= Yii::$app->formatter->asDatetime($exam->start_time, 'php:M d, Y h:i A') ?></div>
                                <?php endif; ?>
                                <?php if ($exam->end_time): ?>
                                    <div><i class="fa-regular fa-calendar-xmark me-1" aria-hidden="true"></i> Ends: <?= Yii::$app->formatter->asDatetime($exam->end_time, 'php:M d, Y h:i A') ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="mt-auto pt-2">
                            <?php if ($attempt && $attempt->status === ExamAttempt::STATUS_SUBMITTED): ?>
                                <?= Html::a('<i class="fa-solid fa-award me-1" aria-hidden="true"></i> View Result', ['result', 'attempt_id' => $attempt->id], ['class' => 'btn btn-ghost w-100']) ?>
                            <?php elseif ($attempt && $attempt->status === ExamAttempt::STATUS_IN_PROGRESS): ?>
                                <?= Html::a('<i class="fa-solid fa-play me-1" aria-hidden="true"></i> Resume Exam', ['paper', 'attempt_id' => $attempt->id], ['class' => 'btn btn-primary w-100']) ?>
                            <?php elseif ($state === 'open'): ?>
                                <?= Html::a('<i class="fa-solid fa-arrow-right me-1" aria-hidden="true"></i> Start Exam', ['instructions', 'id' => $exam->id], ['class' => 'btn btn-primary w-100']) ?>
                            <?php elseif ($state === 'upcoming'): ?>
                                <button class="btn btn-ghost w-100 text-muted" disabled>Not Started Yet</button>
                            <?php else: ?>
                                <button class="btn btn-ghost w-100 text-muted" disabled>Exam Window Closed</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
