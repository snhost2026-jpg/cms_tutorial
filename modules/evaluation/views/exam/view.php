<?php

use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $exam \app\modules\evaluation\models\EvalMaster */
/* @var $tab string */
/* @var $papers \app\modules\evaluation\models\EvalExamPaper[] */
/* @var $paperRows array */
/* @var $progress array */
/* @var $activeStudentCount int */
/* @var $courseSubjects array */
/* @var $teachingStaff array */
/* @var $publishPreview ?array */
/* @var $resultsData array */
/* @var $examSections array */
/* @var $sectionFilter ?int */

$this->title = $exam->title;
$this->params['breadcrumbs'][] = ['label' => 'Offline Exams', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$courseName = $exam->course ? $exam->course->name : ('Course #' . $exam->course_id);
$batchName = $exam->batch ? $exam->batch->name : ('Batch #' . $exam->batch_id);
$examEnum = $exam->getStatusEnum();
$typeEnum = $exam->getExamTypeEnum();

// Determine first ENTERED paper for Verify primary action during MARKS_ENTRY
$nextVerifyPaper = null;
foreach ($papers as $p) {
    if ((int) $p->entry_status === PaperEntryStatus::ENTERED->value) {
        $nextVerifyPaper = $p;
        break;
    }
}

// Build map of teachers currently holding papers for "Select all papers of teacher X"
$holderTeachers = [];
foreach ($paperRows as $pr) {
    $tids = $pr['assignment']['teacher_ids'] ?? [];
    foreach ($tids as $tid) {
        if (!isset($holderTeachers[$tid])) {
            $holderTeachers[$tid] = $teachingStaff[$tid] ?? ('User #' . $tid);
        }
    }
}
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
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .52rem .95rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .34rem .68rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    --bs-btn-active-bg: var(--fx-brand-dark); --bs-btn-active-border-color: var(--fx-brand-dark);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .9rem; display: flex; flex-wrap: wrap; gap: .35rem .85rem; }
.fx-actions { display: flex; flex-wrap: wrap; gap: .5rem; align-items: center; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand-dark); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }

.fx-nav-tabs { display: flex; flex-wrap: wrap; gap: .4rem; border-bottom: 1px solid var(--fx-line); margin-bottom: 1.25rem; padding-bottom: .15rem; }
.fx-nav-tab {
    display: inline-flex; align-items: center; gap: .45rem;
    padding: .6rem 1rem; border-radius: 12px 12px 0 0;
    color: var(--fx-muted); font-weight: 600; font-size: .9rem; text-decoration: none;
    border-bottom: 2px solid transparent; margin-bottom: -2px;
}
.fx-nav-tab:hover { color: var(--fx-brand); background: var(--fx-brand-soft); }
.fx-nav-tab.is-active { color: var(--fx-brand); border-bottom-color: var(--fx-brand); background: #fff; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); overflow: hidden; }
.fx-card-head { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); background: #fcfbfe; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem .85rem; border-bottom: 1px solid var(--fx-line); background: var(--fx-surface-soft); color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .85rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; vertical-align: middle; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-row-holdup td { background: #fffbeb; }
.fx-reassign-bar { padding: .85rem 1.25rem; background: #fcfbfe; border-top: 1px solid var(--fx-line); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; }
.fx-empty { text-align: center; padding: 3rem 1.5rem; color: var(--fx-muted); }
</style>

<div class="fx eval-exam-view">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">
                <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Offline Exams', ['index'], ['style' => 'color:var(--fx-brand);text-decoration:none;']) ?>
                &nbsp;·&nbsp; <?= Html::encode($typeEnum->label()) ?>
            </div>
            <h1 class="fx-title"><?= Html::encode($exam->title) ?></h1>
            <div class="fx-sub">
                <span><i class="fa-solid fa-graduation-cap me-1" aria-hidden="true"></i><?= Html::encode($courseName . ' · ' . $batchName) ?></span>
                <span><i class="fa-solid fa-users me-1" aria-hidden="true"></i><?= $activeStudentCount ?> active student(s)</span>
                <?php if ($exam->start_date || $exam->end_date): ?>
                    <span><i class="fa-regular fa-calendar me-1" aria-hidden="true"></i><?= Html::encode(trim(($exam->start_date ?: '?') . ' to ' . ($exam->end_date ?: '?'))) ?></span>
                <?php endif; ?>
                <span class="fx-pill fx-tone-<?= $examEnum->tone() ?>">
                    <i class="fa-solid <?= $examEnum->icon() ?>" aria-hidden="true"></i> <?= Html::encode($examEnum->label()) ?>
                </span>
            </div>
        </div>

        <div class="fx-actions">
            <?php if (!$exam->isLocked()): ?>
                <?= Html::a('<i class="fa-solid fa-pen me-1" aria-hidden="true"></i> Edit exam', ['update', 'id' => $exam->id], ['class' => 'btn btn-ghost']) ?>
            <?php endif; ?>

            <?php if ($exam->isMarksEntry()): ?>
                <?= Html::beginForm(['sync-students', 'id' => $exam->id], 'post', ['class' => 'd-inline']) ?>
                    <button type="submit" class="btn btn-ghost" title="Add rows for any students admitted after marks entry started">
                        <i class="fa-solid fa-user-plus me-1" aria-hidden="true"></i> Sync late students
                    </button>
                <?= Html::endForm() ?>
            <?php endif; ?>

            <?php /* Single primary lifecycle action per stage */ ?>
            <?php if ($exam->isDraft()): ?>
                <?php
                $canStart = count($papers) > 0 && $activeStudentCount > 0;
                $startWhy = count($papers) === 0
                    ? 'Add at least one subject paper first.'
                    : ($activeStudentCount === 0 ? 'No active students found in this course and batch.' : '');
                ?>
                <span title="<?= Html::encode($startWhy) ?>">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#startEntryModal" <?= $canStart ? '' : 'disabled' ?>>
                        <i class="fa-solid fa-play me-1" aria-hidden="true"></i> Start marks entry
                    </button>
                </span>
            <?php elseif ($exam->isMarksEntry()): ?>
                <?php if ($nextVerifyPaper !== null): ?>
                    <?= Html::a('<i class="fa-solid fa-clipboard-check me-1" aria-hidden="true"></i> Verify paper', ['verify', 'paper_id' => $nextVerifyPaper->id], ['class' => 'btn btn-primary']) ?>
                <?php else: ?>
                    <span title="Waiting for teachers to submit entered papers for verification.">
                        <button type="button" class="btn btn-primary" disabled>
                            <i class="fa-solid fa-clipboard-check me-1" aria-hidden="true"></i> Verify
                        </button>
                    </span>
                <?php endif; ?>
            <?php elseif ($exam->isVerified()): ?>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#publishModal">
                    <i class="fa-solid fa-bullhorn me-1" aria-hidden="true"></i> Publish results
                </button>
            <?php elseif ($exam->isPublished()): ?>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#lockModal">
                    <i class="fa-solid fa-lock me-1" aria-hidden="true"></i> Lock exam
                </button>
            <?php elseif ($exam->isLocked()): ?>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#unlockModal">
                    <i class="fa-solid fa-unlock me-1" aria-hidden="true"></i> Unlock exam
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($exam->isLocked() && !empty($exam->remarks)): ?>
        <div class="alert alert-light border mb-3" style="border-radius:14px;">
            <i class="fa-solid fa-circle-info me-1 text-muted" aria-hidden="true"></i>
            <span class="small text-muted"><?= Html::encode($exam->remarks) ?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($exam->unlock_reason)): ?>
        <div class="alert border mb-3" style="border-radius:14px;background:var(--fx-warn-soft);border-color:#fcd34d;color:var(--fx-warn-ink);">
            <i class="fa-solid fa-unlock me-1" aria-hidden="true"></i>
            <span class="small fw-semibold">Last unlocked reason: <?= Html::encode($exam->unlock_reason) ?></span>
        </div>
    <?php endif; ?>

    <nav class="fx-nav-tabs" aria-label="Exam sections">
        <?= Html::a('<i class="fa-solid fa-book-open" aria-hidden="true"></i> Papers (' . count($papers) . ')', ['view', 'id' => $exam->id, 'tab' => 'papers'], ['class' => 'fx-nav-tab' . ($tab === 'papers' ? ' is-active' : '')]) ?>
        <?= Html::a('<i class="fa-solid fa-list-check" aria-hidden="true"></i> Progress (' . $progress['verified_papers'] . '/' . $progress['total_papers'] . ')', ['view', 'id' => $exam->id, 'tab' => 'progress'], ['class' => 'fx-nav-tab' . ($tab === 'progress' ? ' is-active' : '')]) ?>
        <?= Html::a('<i class="fa-solid fa-ranking-star" aria-hidden="true"></i> Results', ['view', 'id' => $exam->id, 'tab' => 'results'], ['class' => 'fx-nav-tab' . ($tab === 'results' ? ' is-active' : '')]) ?>
    </nav>

    <?php if ($tab === 'papers'): ?>
        <div class="fx-card">
            <div class="fx-card-head">
                <div>
                    <h2 class="h6 fw-bold mb-0">Exam Papers &amp; Teacher Assignment</h2>
                    <div class="small text-muted">
                        Teachers mapped in Subject Assignment see their paper automatically unless overridden below.
                    </div>
                </div>
                <?php if (!$exam->isPublished() && !$exam->isLocked()): ?>
                    <button type="button" class="btn btn-sm btn-primary" id="btnOpenAddPaper">
                        <i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Add paper
                    </button>
                <?php endif; ?>
            </div>

            <?php if (empty($paperRows)): ?>
                <div class="fx-empty">
                    <p class="fw-bold mb-1" style="color:var(--fx-ink);">No subject papers added yet.</p>
                    <p class="small mb-3">Add each subject paper with its max marks and pass marks before starting marks entry.</p>
                    <?php if (!$exam->isPublished() && !$exam->isLocked()): ?>
                        <button type="button" class="btn btn-primary btn-sm" id="btnEmptyAddPaper">
                            <i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Add first paper
                        </button>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <?= Html::beginForm(['reassign', 'exam_id' => $exam->id], 'post', ['id' => 'reassignForm']) ?>
                <div class="table-responsive">
                    <table class="table fx-table align-middle">
                        <thead>
                            <tr>
                                <?php if (!$exam->isLocked()): ?>
                                    <th style="width:40px;"><input type="checkbox" class="form-check-input" id="selectAllPapers" aria-label="Select all papers"></th>
                                <?php endif; ?>
                                <th>Subject</th>
                                <th>Date &amp; Marks</th>
                                <th>Assigned Teacher</th>
                                <th>Progress</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($paperRows as $pr): ?>
                                <?php
                                /** @var \app\modules\evaluation\models\EvalExamPaper $p */
                                $p = $pr['paper'];
                                $assign = $pr['assignment'];
                                $cnt = $pr['counts'];
                                $entryEnum = $p->getEntryStatusEnum();
                                $subName = $p->subject ? $p->subject->name : ('Subject #' . $p->subject_id);
                                $subCode = $p->subject && !empty($p->subject->code) ? $p->subject->code : null;
                                $maxF = rtrim(rtrim(number_format((float) $p->max_marks, 2), '0'), '.');
                                $passF = $p->pass_marks !== null ? rtrim(rtrim(number_format((float) $p->pass_marks, 2), '0'), '.') : null;
                                $teacherIdsAttr = implode(',', $assign['teacher_ids'] ?? []);
                                $paperDataJson = Json::htmlEncode([
                                    'id' => (int) $p->id,
                                    'subject_id' => (int) $p->subject_id,
                                    'exam_date' => $p->exam_date,
                                    'start_time' => $p->start_time ? substr($p->start_time, 0, 5) : '',
                                    'end_time' => $p->end_time ? substr($p->end_time, 0, 5) : '',
                                    'max_marks' => (float) $p->max_marks,
                                    'pass_marks' => $p->pass_marks !== null ? (float) $p->pass_marks : '',
                                    'counts_in_total' => (int) $p->counts_in_total,
                                ]);
                                ?>
                                <tr>
                                    <?php if (!$exam->isLocked()): ?>
                                        <td>
                                            <input type="checkbox" class="form-check-input paper-cb" name="paper_ids[]" value="<?= (int) $p->id ?>" data-teachers="<?= Html::encode($teacherIdsAttr) ?>" aria-label="Select <?= Html::encode($subName) ?>">
                                        </td>
                                    <?php endif; ?>
                                    <td>
                                        <div class="fw-bold"><?= Html::encode($subName) ?></div>
                                        <?php if ($subCode !== null): ?>
                                            <div class="small text-muted"><?= Html::encode($subCode) ?></div>
                                        <?php endif; ?>
                                        <?php if ((int) $p->counts_in_total === 0): ?>
                                            <span class="fx-pill fx-tone-neutral mt-1">Excluded from total</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">Max <?= $maxF ?><?= $passF !== null ? (' · Pass ' . $passF) : '' ?></div>
                                        <div class="small text-muted">
                                            <?= $p->exam_date ? Html::encode(Yii::$app->formatter->asDate($p->exam_date, 'php:d M Y')) : 'Date not set' ?>
                                            <?php if ($p->start_time): ?>
                                                · <?= Html::encode(substr($p->start_time, 0, 5)) ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= Html::encode($assign['label']) ?></div>
                                        <div class="small text-muted">
                                            <?php if ($assign['is_override']): ?>
                                                <span class="fx-pill fx-tone-info">Admin override</span>
                                            <?php else: ?>
                                                <span><?= Html::encode($assign['detail']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($exam->isDraft()): ?>
                                            <span class="small text-muted">Not started</span>
                                        <?php else: ?>
                                            <span class="fw-semibold"><?= (int) $cnt['entered'] ?> / <?= (int) $cnt['total'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="fx-pill fx-tone-<?= $entryEnum->tone() ?>">
                                            <i class="fa-solid <?= $entryEnum->icon() ?>" aria-hidden="true"></i> <?= Html::encode($entryEnum->label()) ?>
                                        </span>
                                    </td>
                                    <td class="text-end" style="white-space:nowrap;">
                                        <div class="d-inline-flex gap-1">
                                            <?php if (!$exam->isDraft()): ?>
                                                <?= Html::a('<i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i> Marks', ['/evaluation/marks/entry', 'paper_id' => $p->id], ['class' => 'btn btn-sm btn-ghost']) ?>
                                                <?= Html::a(
                                                    '<i class="fa-solid fa-clipboard-check me-1" aria-hidden="true"></i> ' . ($entryEnum === PaperEntryStatus::VERIFIED ? 'Review' : 'Verify'),
                                                    ['verify', 'paper_id' => $p->id],
                                                    ['class' => 'btn btn-sm ' . ($entryEnum === PaperEntryStatus::ENTERED ? 'btn-primary' : 'btn-ghost')]
                                                ) ?>
                                            <?php endif; ?>
                                            <?php if (!$exam->isLocked()): ?>
                                                <button type="button" class="btn btn-sm btn-ghost btn-single-reassign" data-paper-id="<?= (int) $p->id ?>" title="Reassign teacher">
                                                    <i class="fa-solid fa-user-pen" aria-hidden="true"></i> Reassign
                                                </button>
                                            <?php endif; ?>
                                            <?php if (!$exam->isPublished() && !$exam->isLocked()): ?>
                                                <button type="button" class="btn btn-sm btn-ghost btn-edit-paper" data-paper='<?= $paperDataJson ?>' title="Edit paper" aria-label="Edit paper">
                                                    <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if ($exam->isDraft()): ?>
                                                <?= Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i>', ['delete-paper', 'id' => $p->id], [
                                                    'class' => 'btn btn-sm btn-ghost text-danger',
                                                    'title' => 'Remove paper',
                                                    'aria-label' => 'Remove paper',
                                                    'data' => ['method' => 'post', 'confirm' => 'Remove this paper from the exam?'],
                                                ]) ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!$exam->isLocked()): ?>
                    <div class="fx-reassign-bar">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="small fw-bold text-muted text-uppercase">Bulk Reassign:</span>
                            <?php if (!empty($holderTeachers)): ?>
                                <select id="selectByTeacherFilter" class="form-select form-select-sm" style="width:auto;" aria-label="Select all papers of a teacher">
                                    <option value="">Select all papers of teacher...</option>
                                    <?php foreach ($holderTeachers as $tid => $tname): ?>
                                        <option value="<?= (int) $tid ?>"><?= Html::encode($tname) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <select name="assigned_teacher_id" class="form-select form-select-sm" style="width:auto;min-width:210px;" aria-label="New assigned teaching staff">
                                <option value="">Choose teaching staff...</option>
                                <?php foreach ($teachingStaff as $tid => $tname): ?>
                                    <option value="<?= (int) $tid ?>"><?= Html::encode($tname) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary">Reassign selected</button>
                            <button type="submit" name="reset_default" value="1" class="btn btn-sm btn-ghost">Reset to default</button>
                        </div>
                    </div>
                <?php endif; ?>
                <?= Html::endForm() ?>
            <?php endif; ?>
        </div>

    <?php elseif ($tab === 'progress'): ?>
        <div class="fx-card">
            <div class="fx-card-head">
                <div>
                    <h2 class="h6 fw-bold mb-0">Submission &amp; Verification Progress Matrix</h2>
                    <div class="small text-muted">Highlighted rows have not been submitted for verification yet.</div>
                </div>
            </div>
            <?php if (empty($paperRows)): ?>
                <div class="fx-empty"><p class="mb-0">Add papers on the Papers tab to track progress.</p></div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table fx-table align-middle">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Assigned Teacher</th>
                                <th>Marks Entered</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($paperRows as $pr): ?>
                                <?php
                                $p = $pr['paper'];
                                $cnt = $pr['counts'];
                                $assign = $pr['assignment'];
                                $entryEnum = $p->getEntryStatusEnum();
                                $isHoldUp = !$exam->isDraft() && $entryEnum === PaperEntryStatus::PENDING;
                                $subName = $p->subject ? $p->subject->name : ('Subject #' . $p->subject_id);
                                ?>
                                <tr class="<?= $isHoldUp ? 'fx-row-holdup' : '' ?>">
                                    <td class="fw-bold"><?= Html::encode($subName) ?></td>
                                    <td><?= Html::encode($assign['label']) ?></td>
                                    <td>
                                        <?php if ($exam->isDraft()): ?>
                                            <span class="text-muted small">Not started</span>
                                        <?php else: ?>
                                            <span class="fw-semibold"><?= (int) $cnt['entered'] ?> / <?= (int) $cnt['total'] ?></span>
                                            <?php if ((int) $cnt['pending'] > 0): ?>
                                                <span class="small text-muted ms-1">(<?= (int) $cnt['pending'] ?> pending)</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="fx-pill fx-tone-<?= $entryEnum->tone() ?>">
                                            <i class="fa-solid <?= $entryEnum->icon() ?>" aria-hidden="true"></i> <?= Html::encode($entryEnum->label()) ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <?php if (!$exam->isDraft()): ?>
                                            <?= Html::a(
                                                $entryEnum === PaperEntryStatus::PENDING ? 'Open Marks' : 'Verify / Review',
                                                $entryEnum === PaperEntryStatus::PENDING ? ['/evaluation/marks/entry', 'paper_id' => $p->id] : ['verify', 'paper_id' => $p->id],
                                                ['class' => 'btn btn-sm ' . ($entryEnum === PaperEntryStatus::ENTERED ? 'btn-primary' : 'btn-ghost')]
                                            ) ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    <?php else: /* results tab */ ?>
        <div class="fx-card">
            <div class="fx-card-head">
                <div>
                    <h2 class="h6 fw-bold mb-0">Published Results &amp; Subject Breakdown</h2>
                    <div class="small text-muted">Competition ranking (1, 2, 2, 4) across section and batch. Absent students in counted papers do not receive a pass rank.</div>
                </div>
                <?php if ($exam->isPublished() || $exam->isLocked()): ?>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <?php if (!empty($examSections)): ?>
                            <form method="get" action="<?= Url::to(['view']) ?>" class="d-inline-flex align-items-center gap-2">
                                <input type="hidden" name="id" value="<?= (int) $exam->id ?>">
                                <input type="hidden" name="tab" value="results">
                                <select name="section_id" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Filter results by section">
                                    <option value="">All sections</option>
                                    <?php foreach ($examSections as $sid => $sname): ?>
                                        <option value="<?= (int) $sid ?>" <?= ((int) $sectionFilter === (int) $sid) ? 'selected' : '' ?>><?= Html::encode($sname) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </form>
                        <?php endif; ?>
                        <?= Html::a('<i class="fa-solid fa-file-csv me-1" aria-hidden="true"></i> Export CSV', ['export-csv', 'id' => $exam->id, 'section_id' => $sectionFilter], ['class' => 'btn btn-sm btn-ghost']) ?>
                        <?= Html::a('<i class="fa-solid fa-print me-1" aria-hidden="true"></i> Printable view', ['print-results', 'id' => $exam->id, 'section_id' => $sectionFilter], ['class' => 'btn btn-sm btn-primary', 'target' => '_blank']) ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if (!$exam->isPublished() && !$exam->isLocked()): ?>
                <div class="fx-empty">
                    <div class="mb-2" style="font-size:1.5rem;color:var(--fx-brand);"><i class="fa-solid fa-ranking-star" aria-hidden="true"></i></div>
                    <p class="fw-bold mb-1" style="color:var(--fx-ink);">Results are not published yet.</p>
                    <p class="small mb-0">Once all papers are verified, click <strong>Publish results</strong> in the header to calculate totals, percentages, and ranks.</p>
                </div>
            <?php elseif (empty($resultsData)): ?>
                <div class="fx-empty"><p class="mb-0">No student results found for this filter.</p></div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table fx-table align-middle">
                        <thead>
                            <tr>
                                <th>Roll No.</th>
                                <th>Student</th>
                                <th>Section</th>
                                <?php foreach ($papers as $p): ?>
                                    <?php $maxF = rtrim(rtrim(number_format((float) $p->max_marks, 2), '0'), '.'); ?>
                                    <th class="text-end">
                                        <?= Html::encode($p->subject ? $p->subject->name : ('Subject #' . $p->subject_id)) ?>
                                        <span class="d-block" style="font-weight:500;opacity:.75;">/ <?= $maxF ?></span>
                                    </th>
                                <?php endforeach; ?>
                                <th class="text-end">Total</th>
                                <th class="text-end">%</th>
                                <th>Result</th>
                                <th class="text-center">Sec Rank</th>
                                <th class="text-center">Batch Rank</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultsData as $row): ?>
                                <?php
                                /** @var \app\modules\evaluation\models\EvalResult $res */
                                $res = $row['result'];
                                $rEnum = $res->getResultStatusEnum();
                                ?>
                                <tr>
                                    <td class="text-muted fw-semibold"><?= Html::encode($row['roll_no']) ?></td>
                                    <td class="fw-bold"><?= Html::encode($row['name']) ?></td>
                                    <td><?= Html::encode($row['section_name']) ?></td>
                                    <?php foreach ($papers as $p): ?>
                                        <?php
                                        /** @var \app\modules\evaluation\models\EvalMark|null $m */
                                        $m = $row['marks'][(int) $p->id] ?? null;
                                        $cellText = '-';
                                        $cellStyle = '';
                                        if ($m) {
                                            $mst = (int) $m->mark_status;
                                            if ($mst !== MarkStatus::PRESENT->value) {
                                                $cellText = (MarkStatus::tryFrom($mst) ?? MarkStatus::PENDING)->shortLabel();
                                                $cellStyle = $mst === MarkStatus::ABSENT->value ? 'color:var(--fx-bad-ink);font-weight:600;' : 'color:var(--fx-muted);';
                                            } else {
                                                $tot = (float) ($m->marks_obtained ?? 0) + (float) $m->grace_marks;
                                                $cellText = rtrim(rtrim(number_format($tot, 2), '0'), '.');
                                                if ((float) $m->grace_marks > 0) {
                                                    $cellText .= '+';
                                                }
                                                if ($m->is_pass === 0) {
                                                    $cellStyle = 'color:var(--fx-bad-ink);font-weight:700;';
                                                }
                                            }
                                        }
                                        ?>
                                        <td class="text-end" style="<?= $cellStyle ?>"><?= Html::encode($cellText) ?></td>
                                    <?php endforeach; ?>
                                    <td class="text-end fw-bold">
                                        <?= $res->total_obtained !== null ? rtrim(rtrim(number_format((float) $res->total_obtained, 2), '0'), '.') : '-' ?>
                                        <span class="small text-muted">/ <?= $res->total_max !== null ? rtrim(rtrim(number_format((float) $res->total_max, 2), '0'), '.') : '-' ?></span>
                                    </td>
                                    <td class="text-end fw-semibold">
                                        <?= $res->percentage !== null ? (number_format((float) $res->percentage, 2) . '%') : '-' ?>
                                    </td>
                                    <td>
                                        <span class="fx-pill fx-tone-<?= $rEnum->tone() ?>">
                                            <i class="fa-solid <?= $rEnum->icon() ?>" aria-hidden="true"></i> <?= Html::encode($rEnum->label()) ?>
                                        </span>
                                    </td>
                                    <td class="text-center fw-bold"><?= $res->rank_in_section !== null ? (int) $res->rank_in_section : '-' ?></td>
                                    <td class="text-center fw-bold"><?= $res->rank_in_batch !== null ? (int) $res->rank_in_batch : '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php if (!$exam->isPublished() && !$exam->isLocked()): ?>
<!-- Add / Edit Paper Modal -->
<div class="modal fade" id="paperModal" tabindex="-1" aria-labelledby="paperModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:18px;border:1px solid #e8e6f0;">
            <?= Html::beginForm(['save-paper', 'exam_id' => $exam->id], 'post', ['id' => 'paperForm']) ?>
            <input type="hidden" name="paper_id" id="pfPaperId" value="">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" id="paperModalTitle">Add Subject Paper</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold small" for="pfSubjectId">Subject</label>
                        <select name="EvalExamPaper[subject_id]" id="pfSubjectId" class="form-select" required>
                            <option value="">Select subject</option>
                            <?php foreach ($courseSubjects as $sid => $sname): ?>
                                <option value="<?= (int) $sid ?>"><?= Html::encode($sname) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-semibold small" for="pfMaxMarks">Max Marks</label>
                        <input type="number" step="0.01" min="1" name="EvalExamPaper[max_marks]" id="pfMaxMarks" class="form-control" required value="100">
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-semibold small" for="pfPassMarks">Pass Marks (optional)</label>
                        <input type="number" step="0.01" min="0" name="EvalExamPaper[pass_marks]" id="pfPassMarks" class="form-control" placeholder="Leave blank if no pass/fail">
                    </div>
                    <div class="col-12 col-sm-4">
                        <label class="form-label fw-semibold small" for="pfExamDate">Exam Date</label>
                        <input type="date" name="EvalExamPaper[exam_date]" id="pfExamDate" class="form-control">
                    </div>
                    <div class="col-6 col-sm-4">
                        <label class="form-label fw-semibold small" for="pfStartTime">Start Time</label>
                        <input type="time" name="EvalExamPaper[start_time]" id="pfStartTime" class="form-control">
                    </div>
                    <div class="col-6 col-sm-4">
                        <label class="form-label fw-semibold small" for="pfEndTime">End Time</label>
                        <input type="time" name="EvalExamPaper[end_time]" id="pfEndTime" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-check form-switch d-flex align-items-center gap-2">
                            <input type="hidden" name="EvalExamPaper[counts_in_total]" value="0">
                            <input type="checkbox" class="form-check-input m-0" name="EvalExamPaper[counts_in_total]" id="pfCountsInTotal" value="1" checked>
                            <span class="small fw-semibold">Include this paper in exam total and pass/fail result</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background:#5b3fd9;border-color:#5b3fd9;">Save paper</button>
            </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($exam->isDraft()): ?>
<div class="modal fade" id="startEntryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:18px;border:1px solid #e8e6f0;">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold">Start marks entry?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-muted">
                This will generate mark sheet rows for <strong class="text-dark"><?= $activeStudentCount ?> active student(s)</strong> across <strong class="text-dark"><?= count($papers) ?> paper(s)</strong> and make papers visible to mapped teachers.
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <?= Html::beginForm(['start-marks-entry', 'id' => $exam->id], 'post', ['class' => 'd-inline']) ?>
                    <button type="submit" class="btn btn-primary" style="background:#5b3fd9;border-color:#5b3fd9;">Generate mark sheet &amp; start</button>
                <?= Html::endForm() ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($exam->isVerified()): ?>
<div class="modal fade" id="publishModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:18px;border:1px solid #e8e6f0;">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold">Publish exam results?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-muted">
                <p>All <strong><?= count($papers) ?></strong> papers are verified. Publishing computes final totals, percentages, pass/fail outcomes, and section/batch ranks:</p>
                <?php if ($publishPreview !== null): ?>
                    <div class="row g-2 text-center my-2">
                        <div class="col-3"><div class="p-2 rounded bg-light"><div class="small text-muted">Total</div><div class="fw-bold text-dark"><?= (int) $publishPreview['total'] ?></div></div></div>
                        <div class="col-3"><div class="p-2 rounded" style="background:#e6f7ef;"><div class="small" style="color:#046c4e;">Pass</div><div class="fw-bold" style="color:#046c4e;"><?= (int) $publishPreview['pass'] ?></div></div></div>
                        <div class="col-3"><div class="p-2 rounded" style="background:#ffe9ee;"><div class="small" style="color:#9f1239;">Fail</div><div class="fw-bold" style="color:#9f1239;"><?= (int) $publishPreview['fail'] ?></div></div></div>
                        <div class="col-3"><div class="p-2 rounded" style="background:#fef3e2;"><div class="small" style="color:#92400e;">Abs/WH</div><div class="fw-bold" style="color:#92400e;"><?= (int) $publishPreview['absent'] + (int) $publishPreview['withheld'] ?></div></div></div>
                    </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <?= Html::beginForm(['publish', 'id' => $exam->id], 'post', ['class' => 'd-inline']) ?>
                    <button type="submit" class="btn btn-primary" style="background:#5b3fd9;border-color:#5b3fd9;">Confirm &amp; publish</button>
                <?= Html::endForm() ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($exam->isPublished()): ?>
<div class="modal fade" id="lockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:18px;border:1px solid #e8e6f0;">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold">Lock exam permanently?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-muted">
                Once locked, no marks, papers, or results can be altered by anyone until an administrator explicitly unlocks the exam with a recorded reason.
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <?= Html::beginForm(['lock', 'id' => $exam->id], 'post', ['class' => 'd-inline']) ?>
                    <button type="submit" class="btn btn-danger">Lock exam</button>
                <?= Html::endForm() ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($exam->isLocked()): ?>
<div class="modal fade" id="unlockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:18px;border:1px solid #e8e6f0;">
            <?= Html::beginForm(['unlock', 'id' => $exam->id], 'post') ?>
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold">Unlock exam?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">Unlocking returns this exam to Published status so administrators can apply corrections. A reason is required and logged.</p>
                <label class="form-label fw-semibold small" for="unlockReasonInput">Reason for unlocking</label>
                <textarea name="unlock_reason" id="unlockReasonInput" rows="2" maxlength="255" class="form-control" required placeholder="e.g., Grace marks correction approved by Principal"></textarea>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" style="background:#5b3fd9;border-color:#5b3fd9;">Unlock exam</button>
            </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
(function () {
    'use strict';
    var selectAll = document.getElementById('selectAllPapers');
    var checkboxes = document.querySelectorAll('.paper-cb');
    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(function (cb) { cb.checked = selectAll.checked; });
        });
    }

    var teacherFilter = document.getElementById('selectByTeacherFilter');
    if (teacherFilter) {
        teacherFilter.addEventListener('change', function () {
            var tid = this.value;
            if (!tid) return;
            checkboxes.forEach(function (cb) {
                var list = (cb.getAttribute('data-teachers') || '').split(',');
                cb.checked = list.indexOf(tid) !== -1;
            });
        });
    }

    document.querySelectorAll('.btn-single-reassign').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var pid = btn.getAttribute('data-paper-id');
            checkboxes.forEach(function (cb) { cb.checked = (cb.value === pid); });
            var sel = document.querySelector('#reassignForm select[name="assigned_teacher_id"]');
            if (sel) {
                sel.focus();
                sel.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    });

    var paperModalEl = document.getElementById('paperModal');
    if (paperModalEl) {
        var paperModal = null;
        function openModalWith(data) {
            if (!paperModal && window.bootstrap) paperModal = new window.bootstrap.Modal(paperModalEl);
            var form = document.getElementById('paperForm');
            var baseAction = <?= Json::htmlEncode(Url::to(['save-paper', 'exam_id' => $exam->id])) ?>;
            document.getElementById('paperModalTitle').textContent = data ? 'Edit Subject Paper' : 'Add Subject Paper';
            document.getElementById('pfPaperId').value = data ? data.id : '';
            form.action = data ? (baseAction + (baseAction.indexOf('?') === -1 ? '?' : '&') + 'paper_id=' + data.id) : baseAction;
            document.getElementById('pfSubjectId').value = data ? data.subject_id : '';
            document.getElementById('pfMaxMarks').value = data ? data.max_marks : '100';
            document.getElementById('pfPassMarks').value = data && data.pass_marks !== '' ? data.pass_marks : '';
            document.getElementById('pfExamDate').value = data && data.exam_date ? data.exam_date : '';
            document.getElementById('pfStartTime').value = data && data.start_time ? data.start_time : '';
            document.getElementById('pfEndTime').value = data && data.end_time ? data.end_time : '';
            document.getElementById('pfCountsInTotal').checked = data ? (Number(data.counts_in_total) === 1) : true;
            if (paperModal) paperModal.show();
        }
        var btnAdd = document.getElementById('btnOpenAddPaper');
        var btnEmptyAdd = document.getElementById('btnEmptyAddPaper');
        if (btnAdd) btnAdd.addEventListener('click', function () { openModalWith(null); });
        if (btnEmptyAdd) btnEmptyAdd.addEventListener('click', function () { openModalWith(null); });
        document.querySelectorAll('.btn-edit-paper').forEach(function (b) {
            b.addEventListener('click', function () {
                openModalWith(JSON.parse(b.getAttribute('data-paper')));
            });
        });
    }
})();
</script>
