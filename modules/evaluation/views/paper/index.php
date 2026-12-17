<?php

use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $papers array */
/* @var $isAdmin bool */

$this->title = 'My Papers';
$this->params['breadcrumbs'][] = ['label' => 'Evaluation'];
$this->params['breadcrumbs'][] = $this->title;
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
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .38rem .75rem; }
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
.fx-paper-list { display: grid; gap: .85rem; }
.fx-paper-row {
    display: grid; grid-template-columns: minmax(220px, 1.8fr) minmax(140px, 1fr) minmax(170px, 1fr) auto;
    gap: 1rem; align-items: center; padding: 1.1rem 1.25rem;
    background: #fff; border: 1px solid var(--fx-line); border-radius: 16px;
    box-shadow: 0 1px 2px rgba(27,27,58,.04); transition: border-color .15s ease, box-shadow .15s ease;
}
.fx-paper-row:hover { border-color: var(--fx-brand-line); box-shadow: 0 4px 14px rgba(91,63,217,.06); }
.fx-paper-row.is-urgent { border-left: 4px solid var(--fx-bad); }
.fx-paper-row.is-soon { border-left: 4px solid var(--fx-warn); }
.fx-paper-subj { font-size: 1rem; font-weight: 700; color: var(--fx-ink); margin-bottom: .15rem; }
.fx-paper-meta { color: var(--fx-muted); font-size: .825rem; display: flex; flex-wrap: wrap; gap: .4rem .85rem; align-items: center; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand-dark); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-prog-wrap { min-width: 150px; }
.fx-prog-top { display: flex; justify-content: space-between; font-size: .78rem; font-weight: 600; margin-bottom: .3rem; }
.fx-prog-bar { height: 7px; border-radius: 999px; background: var(--fx-line); overflow: hidden; }
.fx-prog-fill { height: 100%; border-radius: 999px; background: var(--fx-brand); transition: width .2s ease; }
.fx-prog-fill.is-done { background: var(--fx-ok); }
.fx-remark-note { margin-top: .45rem; padding: .4rem .65rem; border-radius: 10px; background: var(--fx-warn-soft); color: var(--fx-warn-ink); font-size: .78rem; display: inline-flex; align-items: center; gap: .4rem; }
.fx-empty { text-align: center; padding: 3.5rem 1.5rem; color: var(--fx-muted); }
.fx-empty-ico { width: 56px; height: 56px; border-radius: 16px; background: var(--fx-brand-soft); color: var(--fx-brand); display: inline-flex; align-items: center; justify-content: center; font-size: 1.4rem; margin-bottom: .85rem; }
.fx-empty h3 { font-size: 1.05rem; font-weight: 700; color: var(--fx-ink); margin: 0 0 .35rem; }
.fx-empty p { margin: 0; font-size: .88rem; }
@media (max-width: 900px) {
    .fx-paper-row { grid-template-columns: 1fr; gap: .75rem; }
}
@media (prefers-reduced-motion: reduce) {
    .fx .btn, .fx-paper-row, .fx-prog-fill { transition: none; }
}
</style>

<div class="fx eval-paper-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Evaluation</div>
            <h1 class="fx-title">My Papers</h1>
            <p class="fx-sub">Enter and submit offline exam marks for the papers assigned to you. Due and overdue papers appear first.</p>
        </div>
        <div class="fx-actions">
            <?php if ($isAdmin): ?>
                <?= Html::a('<i class="fa-solid fa-sliders me-1" aria-hidden="true"></i> Manage Offline Exams', ['/evaluation/exam/index'], ['class' => 'btn btn-ghost']) ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($papers)): ?>
        <div class="fx-card">
            <div class="fx-empty">
                <div class="fx-empty-ico"><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></div>
                <h3>No papers assigned to you right now.</h3>
                <p>When an administrator starts marks entry for an exam covering your assigned subjects, your papers will appear here automatically.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="fx-paper-list">
            <?php foreach ($papers as $row): ?>
                <?php
                /** @var \app\modules\evaluation\models\EvalExamPaper $paper */
                $paper = $row['paper'];
                $exam = $paper->exam;
                $subjectName = $paper->subject ? $paper->subject->name : ('Subject #' . $paper->subject_id);
                $subjectCode = $paper->subject && !empty($paper->subject->code) ? $paper->subject->code : null;
                $courseName = $exam && $exam->course ? $exam->course->name : '';
                $batchName = $exam && $exam->batch ? $exam->batch->name : '';
                $classText = trim($courseName . ($batchName !== '' ? ' · ' . $batchName : ''));
                if (!empty($row['section_labels'])) {
                    $classText .= ' · Section ' . implode(', ', $row['section_labels']);
                }
                $entered = (int) $row['entered'];
                $total = (int) $row['total'];
                $pct = $total > 0 ? min(100, (int) round(($entered / $total) * 100)) : 0;
                $entryEnum = $paper->getEntryStatusEnum();
                $examEnum = $exam ? $exam->getStatusEnum() : ExamStatus::MARKS_ENTRY;

                $rowClass = 'fx-paper-row';
                if ($row['is_overdue']) {
                    $rowClass .= ' is-urgent';
                } elseif ($row['is_due_soon']) {
                    $rowClass .= ' is-soon';
                }

                if ($row['can_edit']) {
                    $ctaLabel = $entered > 0 ? 'Continue' : 'Enter marks';
                    $ctaClass = 'btn btn-primary';
                    $ctaIcon = 'fa-pen-to-square';
                } else {
                    $ctaLabel = 'View';
                    $ctaClass = 'btn btn-ghost';
                    $ctaIcon = 'fa-eye';
                }
                ?>
                <div class="<?= $rowClass ?>">
                    <div>
                        <div class="fx-paper-subj">
                            <?= Html::encode($subjectName) ?>
                            <?php if ($subjectCode !== null): ?>
                                <span style="font-weight:500;color:var(--fx-muted);font-size:.85rem;">(<?= Html::encode($subjectCode) ?>)</span>
                            <?php endif; ?>
                        </div>
                        <div class="fx-paper-meta">
                            <span><i class="fa-solid fa-file-lines me-1" aria-hidden="true"></i><?= Html::encode($exam ? $exam->title : 'Exam') ?></span>
                            <?php if ($classText !== ''): ?>
                                <span><i class="fa-solid fa-graduation-cap me-1" aria-hidden="true"></i><?= Html::encode($classText) ?></span>
                            <?php endif; ?>
                            <span>
                                <i class="fa-regular fa-calendar me-1" aria-hidden="true"></i>
                                <?= $paper->exam_date ? Html::encode(Yii::$app->formatter->asDate($paper->exam_date, 'php:d M Y')) : 'Date not set' ?>
                            </span>
                            <span>Max <?= rtrim(rtrim(number_format((float) $paper->max_marks, 2), '0'), '.') ?></span>
                        </div>
                        <?php if (!empty($paper->remark) && $entryEnum === PaperEntryStatus::PENDING): ?>
                            <div class="fx-remark-note">
                                <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                                <span>Returned for revision: <?= Html::encode($paper->remark) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex flex-wrap gap-1 align-items-center">
                        <span class="fx-pill fx-tone-<?= $entryEnum->tone() ?>">
                            <i class="fa-solid <?= $entryEnum->icon() ?>" aria-hidden="true"></i>
                            <?= Html::encode($entryEnum->label()) ?>
                        </span>
                        <?php if ($examEnum === ExamStatus::LOCKED): ?>
                            <span class="fx-pill fx-tone-neutral">
                                <i class="fa-solid <?= $examEnum->icon() ?>" aria-hidden="true"></i> Locked
                            </span>
                        <?php elseif ($row['is_overdue']): ?>
                            <span class="fx-pill fx-tone-bad">
                                <i class="fa-solid fa-clock" aria-hidden="true"></i> Overdue
                            </span>
                        <?php elseif ($row['is_due_soon']): ?>
                            <span class="fx-pill fx-tone-warn">
                                <i class="fa-solid fa-clock" aria-hidden="true"></i> Due soon
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="fx-prog-wrap">
                        <div class="fx-prog-top">
                            <span>Entered</span>
                            <span><?= $entered ?> / <?= $total ?></span>
                        </div>
                        <div class="fx-prog-bar" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Marks entered progress">
                            <div class="fx-prog-fill <?= ($total > 0 && $entered === $total) ? 'is-done' : '' ?>" style="width: <?= $pct ?>%;"></div>
                        </div>
                    </div>

                    <div class="text-md-end">
                        <?= Html::a(
                            '<i class="fa-solid ' . $ctaIcon . ' me-1" aria-hidden="true"></i> ' . Html::encode($ctaLabel),
                            ['/evaluation/marks/entry', 'paper_id' => $paper->id],
                            ['class' => $ctaClass]
                        ) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
