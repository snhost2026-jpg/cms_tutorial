<?php

use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $paper \app\modules\evaluation\models\EvalExamPaper */
/* @var $exam \app\modules\evaluation\models\EvalMaster */
/* @var $isAdmin bool */
/* @var $canEdit bool */
/* @var $sections array */
/* @var $rowsPayload array */
/* @var $counts array */
/* @var $backRoute array */
/* @var $statusOptions array */

$subjectName = $paper->subject ? $paper->subject->name : ('Subject #' . $paper->subject_id);
$subjectCode = $paper->subject && !empty($paper->subject->code) ? $paper->subject->code : null;
$courseName = $exam && $exam->course ? $exam->course->name : '';
$batchName = $exam && $exam->batch ? $exam->batch->name : '';
$entryEnum = $paper->getEntryStatusEnum();
$examEnum = $exam->getStatusEnum();

$this->title = $subjectName . ' — Marks Entry';
$this->params['breadcrumbs'][] = ['label' => 'Evaluation', 'url' => $backRoute];
$this->params['breadcrumbs'][] = $this->title;

$maxMarks = (float) $paper->max_marks;
$passMarks = $paper->pass_marks !== null ? (float) $paper->pass_marks : null;
$maxFmt = rtrim(rtrim(number_format($maxMarks, 2), '0'), '.');
$passFmt = $passMarks !== null ? rtrim(rtrim(number_format($passMarks, 2), '0'), '.') : null;

$configJson = Json::htmlEncode([
    'paperId' => (int) $paper->id,
    'maxMarks' => $maxMarks,
    'passMarks' => $passMarks,
    'canEdit' => $canEdit,
    'isAdmin' => $isAdmin,
    'saveUrl' => Url::to(['/evaluation/marks/save-batch', 'paper_id' => $paper->id]),
    'absentUrl' => Url::to(['/evaluation/marks/mark-remaining-absent', 'paper_id' => $paper->id]),
    'csrfParam' => Yii::$app->request->csrfParam,
    'csrfToken' => Yii::$app->request->csrfToken,
    'statuses' => [
        'PENDING' => MarkStatus::PENDING->value,
        'PRESENT' => MarkStatus::PRESENT->value,
        'ABSENT' => MarkStatus::ABSENT->value,
        'EXEMPT' => MarkStatus::EXEMPT->value,
        'WITHHELD' => MarkStatus::WITHHELD->value,
        'MALPRACTICE' => MarkStatus::MALPRACTICE->value,
    ],
    'rows' => $rowsPayload,
    'counts' => $counts,
]);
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
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .5rem .95rem; transition: all .15s ease; }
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
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.55rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .9rem; display: flex; flex-wrap: wrap; gap: .35rem .85rem; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand-dark); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }

.fx-banner { padding: .8rem 1rem; border-radius: 14px; border: 1px solid; margin-bottom: 1rem; display: flex; align-items: flex-start; gap: .65rem; font-size: .875rem; }
.fx-banner-warn { background: var(--fx-warn-soft); border-color: #fcd34d; color: var(--fx-warn-ink); }
.fx-banner-bad { background: var(--fx-bad-soft); border-color: #fda4af; color: var(--fx-bad-ink); }
.fx-banner-info { background: var(--fx-info-soft); border-color: #bae6fd; color: var(--fx-info-ink); }

.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); overflow: hidden; }
.fx-entry-bar {
    position: sticky; top: 0; z-index: 25;
    background: #fcfbfe; border-bottom: 1px solid var(--fx-line);
    padding: .85rem 1.15rem;
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem 1.25rem;
}
.fx-stat-group { display: flex; flex-wrap: wrap; align-items: center; gap: .65rem 1rem; }
.fx-mini-prog { width: 110px; height: 7px; border-radius: 999px; background: var(--fx-line); overflow: hidden; }
.fx-mini-prog-fill { height: 100%; background: var(--fx-brand); border-radius: 999px; transition: width .2s ease; }
.fx-mini-prog-fill.is-done { background: var(--fx-ok); }
.fx-kbd-tip { padding: .55rem 1.15rem; background: #fff; border-bottom: 1px solid var(--fx-line); font-size: .78rem; color: var(--fx-muted); display: flex; flex-wrap: wrap; gap: .5rem 1.15rem; align-items: center; }
.fx-kbd { display: inline-block; padding: .1rem .38rem; border-radius: 5px; background: var(--fx-surface-soft); border: 1px solid var(--fx-line); color: var(--fx-ink); font-size: .72rem; font-weight: 700; }

.fx-grid-wrap { max-height: 66vh; overflow: auto; position: relative; }
.fx-entry-table { width: 100%; border-collapse: separate; border-spacing: 0; margin: 0; }
.fx-entry-table thead th {
    position: sticky; top: 0; z-index: 15;
    background: var(--fx-surface-soft); color: var(--fx-muted);
    font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em;
    padding: .68rem .75rem; border-bottom: 1px solid var(--fx-line); white-space: nowrap;
}
.fx-entry-table tbody td {
    padding: .5rem .75rem; border-bottom: 1px solid var(--fx-line);
    vertical-align: middle; background: #fff; font-size: .875rem;
}
.fx-entry-table tbody tr:hover td { background: #faf9ff; }
.fx-entry-table tbody tr.is-row-error td { background: #fff5f7; }
.fx-entry-table tbody tr.is-row-fail td.fx-cell-mark { background: #fffbeb; }

/* Sticky left student name column */
.fx-col-roll { width: 115px; white-space: nowrap; font-weight: 600; color: var(--fx-muted); }
.fx-col-stu {
    position: sticky; left: 0; z-index: 10;
    min-width: 195px; max-width: 260px;
    border-right: 1px solid var(--fx-line);
    box-shadow: 2px 0 6px rgba(27,27,58,.03);
}
.fx-entry-table thead th.fx-col-stu { z-index: 20; background: var(--fx-surface-soft); }
.fx-stu-name { font-weight: 600; color: var(--fx-ink); line-height: 1.25; }
.fx-stu-sec { font-size: .74rem; color: var(--fx-muted); }

.fx-cell-input {
    border-radius: 10px; border: 1px solid var(--fx-line);
    padding: .42rem .6rem; font-size: .875rem; color: var(--fx-ink); background: #fff;
    transition: border-color .12s ease, box-shadow .12s ease;
}
.fx-cell-input:focus { border-color: var(--fx-brand); box-shadow: 0 0 0 3px rgba(91,63,217,.14); outline: none; }
.fx-cell-input:disabled, .fx-cell-input[readonly] { background: #f3f2f8; color: var(--fx-muted); cursor: not-allowed; }
.fx-cell-input.is-invalid { border-color: var(--fx-bad); background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-cell-input.is-below-pass { border-color: var(--fx-warn); background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-status-select { width: 138px; font-weight: 600; }
.fx-mark-input { width: 105px; text-align: right; font-weight: 700; }
.fx-grace-input { width: 88px; text-align: right; }
.fx-remark-input { min-width: 170px; width: 100%; }
.fx-inline-msg { font-size: .72rem; margin-top: .2rem; line-height: 1.2; font-weight: 600; }
.fx-inline-msg.is-err { color: var(--fx-bad-ink); }
.fx-inline-msg.is-warn { color: var(--fx-warn-ink); }

.fx-footer-bar {
    position: sticky; bottom: 0; z-index: 24;
    background: #fff; border-top: 1px solid var(--fx-line);
    padding: .85rem 1.25rem;
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem;
    box-shadow: 0 -4px 16px rgba(27,27,58,.04);
}
.fx-audit-btn {
    border: 0; background: transparent; color: var(--fx-muted); padding: .25rem .4rem; border-radius: 8px;
}
.fx-audit-btn:hover { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-empty { text-align: center; padding: 3rem 1.5rem; color: var(--fx-muted); }
@media (prefers-reduced-motion: reduce) {
    .fx .btn, .fx-mini-prog-fill, .fx-cell-input { transition: none; }
}
</style>

<div class="fx eval-marks-entry" id="evalEntryRoot">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">
                <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back', $backRoute, ['style' => 'color:var(--fx-brand);text-decoration:none;']) ?>
                &nbsp;·&nbsp; <?= Html::encode($exam ? $exam->title : 'Evaluation') ?>
            </div>
            <h1 class="fx-title">
                <?= Html::encode($subjectName) ?>
                <?php if ($subjectCode !== null): ?>
                    <span style="font-weight:500;color:var(--fx-muted);font-size:1.1rem;">(<?= Html::encode($subjectCode) ?>)</span>
                <?php endif; ?>
            </h1>
            <div class="fx-sub">
                <span><i class="fa-solid fa-graduation-cap me-1" aria-hidden="true"></i><?= Html::encode(trim($courseName . ($batchName !== '' ? ' · ' . $batchName : ''))) ?></span>
                <span><i class="fa-solid fa-award me-1" aria-hidden="true"></i>Max Marks: <strong><?= $maxFmt ?></strong></span>
                <span>
                    <i class="fa-solid fa-check-double me-1" aria-hidden="true"></i>
                    Pass Marks: <strong><?= $passFmt !== null ? $passFmt : 'Not set (optional)' ?></strong>
                </span>
                <?php if ((int) $paper->counts_in_total === 0): ?>
                    <span class="fx-pill fx-tone-neutral">Excluded from exam total</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="fx-pill fx-tone-<?= $entryEnum->tone() ?>">
                <i class="fa-solid <?= $entryEnum->icon() ?>" aria-hidden="true"></i> Paper: <?= Html::encode($entryEnum->label()) ?>
            </span>
            <span class="fx-pill fx-tone-<?= $examEnum->tone() ?>">
                <i class="fa-solid <?= $examEnum->icon() ?>" aria-hidden="true"></i> Exam: <?= Html::encode($examEnum->label()) ?>
            </span>
            <?php if ($isAdmin && $entryEnum === PaperEntryStatus::ENTERED): ?>
                <?= Html::a('<i class="fa-solid fa-clipboard-check me-1" aria-hidden="true"></i> Open Verification Screen', ['/evaluation/exam/verify', 'paper_id' => $paper->id], ['class' => 'btn btn-ghost btn-sm']) ?>
            <?php endif; ?>
        </div>
    </div>

    <div id="evalReassignedAlert" class="fx-banner fx-banner-bad d-none" role="alert">
        <i class="fa-solid fa-circle-exclamation mt-1" aria-hidden="true"></i>
        <div>
            <strong id="evalReassignedMsg">This paper was reassigned or locked and can no longer be edited here.</strong>
            <div class="mt-1">
                <?= Html::a('Return to My Papers', ['/evaluation/paper/index'], ['class' => 'btn btn-sm btn-ghost']) ?>
            </div>
        </div>
    </div>

    <?php if (!empty($paper->remark) && $entryEnum === PaperEntryStatus::PENDING): ?>
        <div class="fx-banner fx-banner-warn" role="status">
            <i class="fa-solid fa-rotate-left mt-1" aria-hidden="true"></i>
            <div>
                <strong>Sent back for correction:</strong> <?= Html::encode($paper->remark) ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!$canEdit): ?>
        <div class="fx-banner fx-banner-info" role="status">
            <i class="fa-solid fa-lock mt-1" aria-hidden="true"></i>
            <div>
                <?php if ($exam->isLocked()): ?>
                    This exam is locked. Marks are strictly read-only.
                <?php elseif ($entryEnum !== PaperEntryStatus::PENDING && !$isAdmin): ?>
                    Marks have been submitted for verification and are now read-only until an administrator verifies or sends the paper back.
                <?php else: ?>
                    Viewing in read-only mode.
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="fx-card">
        <div class="fx-entry-bar">
            <div class="fx-stat-group">
                <div>
                    <div class="small text-muted fw-semibold">Progress</div>
                    <div class="fw-bold" id="evalProgressText">
                        <span id="evalEnteredCount"><?= (int) ($counts['entered'] ?? 0) ?></span> / <span id="evalTotalCount"><?= (int) ($counts['total'] ?? 0) ?></span> entered
                    </div>
                </div>
                <div class="fx-mini-prog" aria-hidden="true">
                    <?php
                    $cTotal = (int) ($counts['total'] ?? 0);
                    $cEnt = (int) ($counts['entered'] ?? 0);
                    $cPct = $cTotal > 0 ? min(100, (int) round(($cEnt / $cTotal) * 100)) : 0;
                    ?>
                    <div id="evalProgressFill" class="fx-mini-prog-fill <?= ($cTotal > 0 && $cEnt === $cTotal) ? 'is-done' : '' ?>" style="width: <?= $cPct ?>%;"></div>
                </div>
                <span class="fx-pill <?= ((int) ($counts['pending'] ?? 0) > 0) ? 'fx-tone-warn' : 'fx-tone-ok' ?>" id="evalPendingBadge">
                    <i class="fa-solid <?= ((int) ($counts['pending'] ?? 0) > 0) ? 'fa-hourglass-half' : 'fa-circle-check' ?>" aria-hidden="true"></i>
                    <span id="evalPendingCount"><?= (int) ($counts['pending'] ?? 0) ?></span> pending
                </span>
                <span class="fx-pill fx-tone-neutral" id="evalSaveStatus" aria-live="polite">
                    <i class="fa-solid fa-cloud-check" aria-hidden="true"></i>
                    <span id="evalSaveStatusText"><?= $canEdit ? 'Ready' : 'Read-only' ?></span>
                </span>
                <button type="button" id="evalRetryBtn" class="btn btn-sm btn-ghost d-none">
                    <i class="fa-solid fa-rotate-right me-1" aria-hidden="true"></i> Retry save
                </button>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <?php if (count($sections) > 1): ?>
                    <select id="evalSectionFilter" class="form-select form-select-sm" style="width:auto;min-width:145px;border-radius:10px;" aria-label="Filter by section">
                        <option value="">All sections (<?= count($sections) ?>)</option>
                        <?php foreach ($sections as $sid => $sname): ?>
                            <option value="<?= (int) $sid ?>"><?= Html::encode($sname) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>

                <label class="form-check form-switch mb-0 d-flex align-items-center gap-2 px-2 py-1" style="background:#fff;border:1px solid var(--fx-line);border-radius:10px;cursor:pointer;font-size:.82rem;font-weight:600;">
                    <input class="form-check-input m-0" type="checkbox" id="evalOnlyPending">
                    <span>Show only pending</span>
                </label>

                <?php if ($canEdit): ?>
                    <button type="button" id="evalMarkAbsentBtn" class="btn btn-sm btn-ghost" data-bs-toggle="modal" data-bs-target="#evalAbsentModal">
                        <i class="fa-solid fa-user-slash me-1" aria-hidden="true"></i> Mark remaining absent
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($canEdit): ?>
            <div class="fx-kbd-tip">
                <span><span class="fx-kbd">Enter</span> or <span class="fx-kbd">↓</span> Next student</span>
                <span><span class="fx-kbd">↑</span><span class="fx-kbd">↓</span><span class="fx-kbd">←</span><span class="fx-kbd">→</span> Move cells</span>
                <span>Shortcuts in mark box: <span class="fx-kbd">A</span> Absent · <span class="fx-kbd">E</span> Exempt · <span class="fx-kbd">W</span> Withheld · <span class="fx-kbd">M</span> Malpractice</span>
                <span><i class="fa-regular fa-clipboard me-1" aria-hidden="true"></i>Paste an Excel column directly into any marks field</span>
            </div>
        <?php endif; ?>

        <?php if (empty($rowsPayload)): ?>
            <div class="fx-empty">
                <p class="mb-0 fw-semibold" style="color:var(--fx-ink);">No student mark rows are visible for this paper.</p>
                <p class="small mb-0 mt-1">Verify that active students exist in this batch or ask an administrator to sync students.</p>
            </div>
        <?php else: ?>
            <div class="fx-grid-wrap">
                <table class="fx-entry-table" id="evalMarksTable">
                    <thead>
                        <tr>
                            <th class="fx-col-roll">Roll No.</th>
                            <th class="fx-col-stu">Student Name</th>
                            <th>Status</th>
                            <th class="text-end">Marks (max <?= $maxFmt ?>)</th>
                            <?php if ($isAdmin): ?>
                                <th class="text-end">Grace</th>
                            <?php endif; ?>
                            <th>Remarks</th>
                            <th class="text-center" style="width:52px;">Info</th>
                        </tr>
                    </thead>
                    <tbody id="evalTableBody"></tbody>
                </table>
            </div>
            <div id="evalEmptyFilter" class="fx-empty d-none">
                <p class="mb-0 fw-semibold" style="color:var(--fx-ink);">No rows match the current filter.</p>
                <p class="small mb-0 mt-1">Turn off "Show only pending" or choose "All sections" to see all students.</p>
            </div>
        <?php endif; ?>

        <?php if ($canEdit && !empty($rowsPayload) && $entryEnum === PaperEntryStatus::PENDING): ?>
            <div class="fx-footer-bar">
                <div class="small text-muted" id="evalSubmitReason">
                    Complete all pending student rows to submit for verification.
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="evalSubmitBtn" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#evalSubmitModal" disabled>
                        <i class="fa-solid fa-paper-plane me-1" aria-hidden="true"></i> Submit for verification
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($canEdit): ?>
<div class="modal fade" id="evalAbsentModal" tabindex="-1" aria-labelledby="evalAbsentModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:18px;border:1px solid #e8e6f0;">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" id="evalAbsentModalTitle">Mark remaining students as Absent?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-muted">
                This will set <strong id="evalAbsentModalCount" class="text-dark">0</strong> currently pending student row(s)
                <span id="evalAbsentModalScope"></span> to <strong>Absent</strong> and clear any mark value on those rows. Already entered students will not be affected.
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="evalConfirmAbsentBtn" class="btn btn-danger">Mark remaining absent</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="evalSubmitModal" tabindex="-1" aria-labelledby="evalSubmitModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:18px;border:1px solid #e8e6f0;">
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold" id="evalSubmitModalTitle">Submit marks for verification?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-muted">
                Once submitted, <strong class="text-dark"><?= Html::encode($subjectName) ?></strong> becomes read-only for you until an administrator verifies it or sends it back for changes.
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Keep editing</button>
                <?= Html::beginForm(['/evaluation/marks/submit', 'paper_id' => $paper->id], 'post', ['id' => 'evalSubmitForm', 'class' => 'd-inline']) ?>
                    <button type="submit" class="btn btn-primary" style="background:#5b3fd9;border-color:#5b3fd9;">Yes, submit for verification</button>
                <?= Html::endForm() ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
(function () {
    'use strict';
    var cfg = <?= $configJson ?>;
    var ST = cfg.statuses;
    var rows = cfg.rows || [];
    var rowMap = {};
    rows.forEach(function (r) { rowMap[r.id] = r; });

    var tbody = document.getElementById('evalTableBody');
    if (!tbody) return;

    var dirtyMap = {};
    var invalidSet = {};
    var inFlight = false;
    var retryCount = 0;
    var saveTimer = null;
    var retryTimer = null;

    var elOnlyPending = document.getElementById('evalOnlyPending');
    var elSectionFilter = document.getElementById('evalSectionFilter');
    var elEmptyFilter = document.getElementById('evalEmptyFilter');
    var elEnteredCount = document.getElementById('evalEnteredCount');
    var elTotalCount = document.getElementById('evalTotalCount');
    var elPendingCount = document.getElementById('evalPendingCount');
    var elPendingBadge = document.getElementById('evalPendingBadge');
    var elProgressFill = document.getElementById('evalProgressFill');
    var elSaveStatus = document.getElementById('evalSaveStatus');
    var elSaveText = document.getElementById('evalSaveStatusText');
    var elRetryBtn = document.getElementById('evalRetryBtn');
    var elSubmitBtn = document.getElementById('evalSubmitBtn');
    var elSubmitReason = document.getElementById('evalSubmitReason');
    var elReassignedAlert = document.getElementById('evalReassignedAlert');
    var elReassignedMsg = document.getElementById('evalReassignedMsg');

    var STATUS_CHOICES = [
        { val: ST.PENDING, label: 'Pending' },
        { val: ST.PRESENT, label: 'Present' },
        { val: ST.ABSENT, label: 'Absent' },
        { val: ST.EXEMPT, label: 'Exempt' },
        { val: ST.WITHHELD, label: 'Withheld' },
        { val: ST.MALPRACTICE, label: 'Malpractice' }
    ];

    function fmtNum(n) {
        if (n === null || n === undefined || n === '') return '';
        var num = Number(n);
        if (isNaN(num)) return '';
        return String(Math.round(num * 100) / 100);
    }

    function escapeHtml(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;')
            .replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function setSaveState(kind, text) {
        if (!elSaveStatus || !elSaveText) return;
        elSaveText.textContent = text;
        elSaveStatus.className = 'fx-pill ' + (
            kind === 'ok' ? 'fx-tone-ok' :
            kind === 'saving' ? 'fx-tone-info' :
            kind === 'err' ? 'fx-tone-bad' : 'fx-tone-neutral'
        );
        if (elRetryBtn) {
            elRetryBtn.classList.toggle('d-none', kind !== 'err');
        }
    }

    function validateRow(r) {
        if (Number(r.mark_status) !== ST.PRESENT) {
            delete invalidSet[r.id];
            return { err: null, belowPass: false };
        }
        var raw = r._markDraft !== undefined ? r._markDraft : (r.marks_obtained !== null ? String(r.marks_obtained) : '');
        raw = String(raw).trim();
        if (raw === '') {
            // Present but no mark typed yet: invalid for save/submit if manually chosen Present
            invalidSet[r.id] = 'Enter marks for a Present student.';
            return { err: 'Enter marks (0 to ' + cfg.maxMarks + ').', belowPass: false };
        }
        if (!/^-?\d+(\.\d{1,2})?$/.test(raw)) {
            invalidSet[r.id] = 'Enter a valid number.';
            return { err: 'Enter a valid number (up to 2 decimals).', belowPass: false };
        }
        var num = Number(raw);
        if (num < 0) {
            invalidSet[r.id] = 'Marks cannot be negative.';
            return { err: 'Marks cannot be less than 0.', belowPass: false };
        }
        if (num > cfg.maxMarks) {
            invalidSet[r.id] = 'Exceeds maximum marks.';
            return { err: 'Exceeds maximum marks of ' + cfg.maxMarks + '.', belowPass: false };
        }
        if (cfg.isAdmin && r._graceDraft !== undefined && String(r._graceDraft).trim() !== '') {
            var gr = Number(r._graceDraft);
            if (isNaN(gr) || gr < 0) {
                invalidSet[r.id] = 'Invalid grace marks.';
                return { err: 'Grace marks must be 0 or higher.', belowPass: false };
            }
        }
        delete invalidSet[r.id];
        var total = num + (cfg.isAdmin ? Number(r.grace_marks || 0) : 0);
        var below = cfg.passMarks !== null && total < cfg.passMarks;
        return { err: null, belowPass: below };
    }

    function recomputeCounts() {
        var total = rows.length;
        var entered = 0;
        var invalidCount = 0;
        rows.forEach(function (r) {
            if (invalidSet[r.id]) invalidCount++;
            if (Number(r.mark_status) !== ST.PENDING) {
                if (Number(r.mark_status) === ST.PRESENT) {
                    var v = r._markDraft !== undefined ? r._markDraft : r.marks_obtained;
                    if (v !== null && v !== '' && !invalidSet[r.id]) entered++;
                } else {
                    entered++;
                }
            }
        });
        var pending = Math.max(0, total - entered);
        var pct = total > 0 ? Math.min(100, Math.round((entered / total) * 100)) : 0;

        if (elEnteredCount) elEnteredCount.textContent = entered;
        if (elTotalCount) elTotalCount.textContent = total;
        if (elPendingCount) elPendingCount.textContent = pending;
        if (elProgressFill) {
            elProgressFill.style.width = pct + '%';
            elProgressFill.classList.toggle('is-done', total > 0 && pending === 0);
        }
        if (elPendingBadge) {
            elPendingBadge.className = 'fx-pill ' + (pending > 0 ? 'fx-tone-warn' : 'fx-tone-ok');
        }

        if (elSubmitBtn && elSubmitReason) {
            var dirtyLen = Object.keys(dirtyMap).length;
            if (invalidCount > 0) {
                elSubmitBtn.disabled = true;
                elSubmitReason.textContent = 'Fix ' + invalidCount + ' invalid mark value(s) before submitting.';
            } else if (pending > 0) {
                elSubmitBtn.disabled = true;
                elSubmitReason.textContent = 'Complete ' + pending + ' pending student(s) before submitting for verification.';
            } else if (dirtyLen > 0 || inFlight) {
                elSubmitBtn.disabled = true;
                elSubmitReason.textContent = 'Saving latest changes before submission...';
            } else {
                elSubmitBtn.disabled = false;
                elSubmitReason.textContent = 'All ' + total + ' students entered. Ready to submit for verification.';
            }
        }
    }

    function renderRowMsg(tr, v) {
        var markCell = tr.querySelector('.fx-cell-mark');
        var msgEl = tr.querySelector('.fx-inline-msg');
        var markInp = tr.querySelector('.fx-mark-input');
        tr.classList.toggle('is-row-error', !!v.err);
        tr.classList.toggle('is-row-fail', !v.err && v.belowPass);
        if (markInp) {
            markInp.classList.toggle('is-invalid', !!v.err);
            markInp.classList.toggle('is-below-pass', !v.err && v.belowPass);
        }
        if (msgEl) {
            if (v.err) {
                msgEl.textContent = v.err;
                msgEl.className = 'fx-inline-msg is-err';
            } else if (v.belowPass) {
                msgEl.textContent = 'Below pass marks (' + cfg.passMarks + ')';
                msgEl.className = 'fx-inline-msg is-warn';
            } else {
                msgEl.textContent = '';
                msgEl.className = 'fx-inline-msg';
            }
        }
    }

    function renderTable() {
        var onlyPend = elOnlyPending ? elOnlyPending.checked : false;
        var secVal = elSectionFilter ? elSectionFilter.value : '';
        var html = [];
        var visibleCount = 0;

        rows.forEach(function (r) {
            if (secVal !== '' && String(r.section_id) !== secVal) return;
            if (onlyPend && Number(r.mark_status) !== ST.PENDING) return;
            visibleCount++;

            var st = Number(r.mark_status);
            var isPres = st === ST.PRESENT;
            var canTypeMark = (st === ST.PENDING || st === ST.PRESENT);
            var markVal = r._markDraft !== undefined ? r._markDraft : fmtNum(r.marks_obtained);
            var v = validateRow(r);
            var auditTip = r.updated_by_name
                ? ('Last changed by ' + r.updated_by_name + (r.updated_at ? ' at ' + r.updated_at : ''))
                : 'Not entered yet';

            var optsHtml = STATUS_CHOICES.map(function (ch) {
                return '<option value="' + ch.val + '"' + (st === ch.val ? ' selected' : '') + '>' + escapeHtml(ch.label) + '</option>';
            }).join('');

            html.push(
                '<tr data-id="' + r.id + '"' + (v.err ? ' class="is-row-error"' : (v.belowPass ? ' class="is-row-fail"' : '')) + '>' +
                '<td class="fx-col-roll">' + escapeHtml(r.roll_no) + '</td>' +
                '<td class="fx-col-stu"><div class="fx-stu-name">' + escapeHtml(r.name) + '</div><div class="fx-stu-sec">' + escapeHtml(r.section_name) + '</div></td>' +
                '<td><select class="fx-cell-input fx-status-select" data-col="status" aria-label="Status for ' + escapeHtml(r.name) + '"' + (cfg.canEdit ? '' : ' disabled') + '>' + optsHtml + '</select></td>' +
                '<td class="fx-cell-mark text-end">' +
                    '<input type="text" inputmode="decimal" class="fx-cell-input fx-mark-input' + (v.err ? ' is-invalid' : (v.belowPass ? ' is-below-pass' : '')) + '" data-col="marks" value="' + escapeHtml(isPres ? markVal : '') + '"' + ((!cfg.canEdit || !canTypeMark) ? ' disabled' : '') + ' placeholder="' + (canTypeMark ? ('0–' + cfg.maxMarks) : '—') + '" aria-label="Marks for ' + escapeHtml(r.name) + '">' +
                    '<div class="fx-inline-msg ' + (v.err ? 'is-err' : (v.belowPass ? 'is-warn' : '')) + '">' + escapeHtml(v.err || (v.belowPass ? 'Below pass marks (' + cfg.passMarks + ')' : '')) + '</div>' +
                '</td>' +
                (cfg.isAdmin
                    ? '<td class="text-end"><input type="text" inputmode="decimal" class="fx-cell-input fx-grace-input" data-col="grace" value="' + escapeHtml(fmtNum(r.grace_marks)) + '"' + ((!cfg.canEdit || !isPres) ? ' disabled' : '') + ' aria-label="Grace marks"></td>'
                    : '') +
                '<td><input type="text" maxlength="255" class="fx-cell-input fx-remark-input" data-col="remarks" value="' + escapeHtml(r.remarks) + '"' + (cfg.canEdit ? '' : ' disabled') + ' placeholder="Optional remark" aria-label="Remark for ' + escapeHtml(r.name) + '"></td>' +
                '<td class="text-center"><button type="button" class="fx-audit-btn" title="' + escapeHtml(auditTip) + '" aria-label="' + escapeHtml(auditTip) + '"><i class="fa-regular fa-clock" aria-hidden="true"></i></button></td>' +
                '</tr>'
            );
        });

        tbody.innerHTML = html.join('');
        if (elEmptyFilter) {
            elEmptyFilter.classList.toggle('d-none', visibleCount > 0);
        }
        recomputeCounts();
    }

    function queueDirty(row) {
        if (!cfg.canEdit) return;
        var v = validateRow(row);
        if (v.err) {
            delete dirtyMap[row.id];
            recomputeCounts();
            return;
        }
        dirtyMap[row.id] = {
            id: row.id,
            mark_status: Number(row.mark_status),
            marks_obtained: Number(row.mark_status) === ST.PRESENT ? Number(row._markDraft !== undefined ? row._markDraft : row.marks_obtained) : null,
            grace_marks: cfg.isAdmin ? Number(row.grace_marks || 0) : 0,
            remarks: row.remarks || ''
        };
        recomputeCounts();
        scheduleSave();
    }

    function scheduleSave(immediate) {
        if (saveTimer) clearTimeout(saveTimer);
        if (immediate) {
            flushDirty();
            return;
        }
        saveTimer = setTimeout(flushDirty, 350);
    }

    function flushDirty() {
        if (inFlight) return;
        var keys = Object.keys(dirtyMap);
        if (keys.length === 0) return;

        var chunkKeys = keys.slice(0, 50);
        var batch = chunkKeys.map(function (k) { return dirtyMap[k]; });
        chunkKeys.forEach(function (k) { delete dirtyMap[k]; });

        inFlight = true;
        setSaveState('saving', 'Saving...');
        recomputeCounts();

        fetch(cfg.saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-Token': cfg.csrfToken
            },
            body: JSON.stringify({ rows: batch })
        })
        .then(function (res) {
            return res.json().then(function (data) { return { status: res.status, data: data }; });
        })
        .then(function (resp) {
            inFlight = false;
            if (resp.status === 403 || (resp.data && resp.data.code === 'REASSIGNED_OR_FORBIDDEN')) {
                setSaveState('err', 'Access revoked');
                if (elReassignedAlert && elReassignedMsg) {
                    elReassignedMsg.textContent = (resp.data && resp.data.message) || 'This paper was reassigned or locked.';
                    elReassignedAlert.classList.remove('d-none');
                }
                if (resp.data && resp.data.redirect) {
                    setTimeout(function () { window.location.href = resp.data.redirect; }, 2200);
                }
                return;
            }
            if (!resp.data || resp.status >= 500) {
                throw new Error('Server error');
            }
            retryCount = 0;
            if (resp.data.saved) {
                Object.keys(resp.data.saved).forEach(function (idStr) {
                    var s = resp.data.saved[idStr];
                    var row = rowMap[Number(idStr)];
                    if (row) {
                        row.mark_status = s.mark_status;
                        row.marks_obtained = s.marks_obtained;
                        row.grace_marks = s.grace_marks;
                        row.is_pass = s.is_pass;
                        row.updated_at = s.updated_at || row.updated_at;
                        delete row._markDraft;
                    }
                });
            }
            if (resp.data.errors && Object.keys(resp.data.errors).length > 0) {
                Object.keys(resp.data.errors).forEach(function (idStr) {
                    var id = Number(idStr);
                    invalidSet[id] = resp.data.errors[idStr];
                    var tr = tbody.querySelector('tr[data-id="' + id + '"]');
                    if (tr) renderRowMsg(tr, { err: resp.data.errors[idStr], belowPass: false });
                });
                setSaveState('err', 'Validation error');
            } else {
                setSaveState('ok', 'Saved just now');
            }
            recomputeCounts();
            if (Object.keys(dirtyMap).length > 0) {
                flushDirty();
            }
        })
        .catch(function () {
            inFlight = false;
            batch.forEach(function (item) { dirtyMap[item.id] = item; });
            retryCount++;
            setSaveState('err', 'Could not save, retrying');
            recomputeCounts();
            if (retryCount <= 3) {
                if (retryTimer) clearTimeout(retryTimer);
                retryTimer = setTimeout(flushDirty, Math.min(8000, retryCount * 2000));
            }
        });
    }

    function applyStatusChange(tr, row, newStatus) {
        row.mark_status = Number(newStatus);
        var markInp = tr.querySelector('.fx-mark-input');
        var graceInp = tr.querySelector('.fx-grace-input');
        if (row.mark_status === ST.PRESENT) {
            if (markInp) {
                markInp.disabled = false;
                markInp.placeholder = '0–' + cfg.maxMarks;
            }
            if (graceInp) graceInp.disabled = false;
        } else if (row.mark_status === ST.PENDING) {
            row.marks_obtained = null;
            row.grace_marks = 0;
            row._markDraft = '';
            if (markInp) {
                markInp.value = '';
                markInp.disabled = false;
                markInp.placeholder = '0–' + cfg.maxMarks;
            }
            if (graceInp) {
                graceInp.value = '0';
                graceInp.disabled = true;
            }
        } else {
            row.marks_obtained = null;
            row.grace_marks = 0;
            row._markDraft = '';
            if (markInp) {
                markInp.value = '';
                markInp.disabled = true;
                markInp.placeholder = '—';
            }
            if (graceInp) {
                graceInp.value = '0';
                graceInp.disabled = true;
            }
        }
        var sel = tr.querySelector('.fx-status-select');
        if (sel) sel.value = String(row.mark_status);
        var v = validateRow(row);
        renderRowMsg(tr, v);
        if (row.mark_status !== ST.PENDING) {
            queueDirty(row);
        } else {
            recomputeCounts();
        }
    }

    function focusVertical(tr, colName, delta) {
        var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
        var idx = allRows.indexOf(tr);
        if (idx < 0) return;
        var nextIdx = idx + delta;
        while (nextIdx >= 0 && nextIdx < allRows.length) {
            var targetTr = allRows[nextIdx];
            var target = targetTr.querySelector('[data-col="' + colName + '"]');
            if (target && !target.disabled) {
                target.focus();
                if (target.select) target.select();
                return;
            }
            // Fallback to status select if target marks input is disabled (e.g. Absent row)
            if (colName === 'marks') {
                var stSel = targetTr.querySelector('[data-col="status"]');
                if (stSel && !stSel.disabled) {
                    stSel.focus();
                    return;
                }
            }
            nextIdx += delta;
        }
    }

    function focusHorizontal(tr, colName, delta) {
        var cols = cfg.isAdmin ? ['status', 'marks', 'grace', 'remarks'] : ['status', 'marks', 'remarks'];
        var pos = cols.indexOf(colName);
        if (pos < 0) return;
        for (var i = pos + delta; i >= 0 && i < cols.length; i += delta) {
            var target = tr.querySelector('[data-col="' + cols[i] + '"]');
            if (target && !target.disabled) {
                target.focus();
                if (target.select) target.select();
                return;
            }
        }
    }

    tbody.addEventListener('change', function (e) {
        var tr = e.target.closest('tr');
        if (!tr) return;
        var row = rowMap[Number(tr.getAttribute('data-id'))];
        if (!row) return;
        var col = e.target.getAttribute('data-col');
        if (col === 'status') {
            applyStatusChange(tr, row, e.target.value);
            if (Number(e.target.value) === ST.PRESENT) {
                var m = tr.querySelector('.fx-mark-input');
                if (m) m.focus();
            }
        }
    });

    tbody.addEventListener('input', function (e) {
        var tr = e.target.closest('tr');
        if (!tr) return;
        var row = rowMap[Number(tr.getAttribute('data-id'))];
        if (!row) return;
        var col = e.target.getAttribute('data-col');

        if (col === 'marks') {
            // Strip any stray non-numeric characters except digit, dot, minus
            var val = e.target.value.replace(/[^0-9.\-]/g, '');
            if (val !== e.target.value) e.target.value = val;
            row._markDraft = val;
            if (val !== '' && Number(row.mark_status) !== ST.PRESENT) {
                row.mark_status = ST.PRESENT;
                var sel = tr.querySelector('.fx-status-select');
                if (sel) sel.value = String(ST.PRESENT);
            }
            var v = validateRow(row);
            renderRowMsg(tr, v);
            queueDirty(row);
        } else if (col === 'grace') {
            var gval = e.target.value.replace(/[^0-9.]/g, '');
            if (gval !== e.target.value) e.target.value = gval;
            row._graceDraft = gval;
            row.grace_marks = gval === '' ? 0 : Number(gval);
            var gv = validateRow(row);
            renderRowMsg(tr, gv);
            queueDirty(row);
        } else if (col === 'remarks') {
            row.remarks = e.target.value;
            if (Number(row.mark_status) !== ST.PENDING) {
                queueDirty(row);
            }
        }
    });

    tbody.addEventListener('keydown', function (e) {
        if (!cfg.canEdit) return;
        var tr = e.target.closest('tr');
        if (!tr) return;
        var row = rowMap[Number(tr.getAttribute('data-id'))];
        if (!row) return;
        var col = e.target.getAttribute('data-col');
        if (!col) return;

        // Single-key shortcuts for status (on marks box or status select)
        if ((col === 'marks' || col === 'status') && !e.ctrlKey && !e.metaKey && !e.altKey) {
            var k = e.key.toUpperCase();
            var shortcutMap = { A: ST.ABSENT, E: ST.EXEMPT, W: ST.WITHHELD, M: ST.MALPRACTICE };
            if (col === 'status' && k === 'P') shortcutMap.P = ST.PRESENT;
            if (shortcutMap[k] !== undefined) {
                e.preventDefault();
                applyStatusChange(tr, row, shortcutMap[k]);
                if (k === 'P') {
                    var mi = tr.querySelector('.fx-mark-input');
                    if (mi) mi.focus();
                } else {
                    focusVertical(tr, 'marks', 1);
                }
                return;
            }
        }

        if (e.key === 'Enter' && (col === 'marks' || col === 'grace' || col === 'remarks')) {
            e.preventDefault();
            scheduleSave(true);
            focusVertical(tr, col === 'remarks' ? 'remarks' : 'marks', 1);
            return;
        }
        if (e.key === 'ArrowDown' && !e.altKey) {
            e.preventDefault();
            focusVertical(tr, col, 1);
            return;
        }
        if (e.key === 'ArrowUp' && !e.altKey) {
            e.preventDefault();
            focusVertical(tr, col, -1);
            return;
        }
        if (e.key === 'ArrowRight') {
            if (col === 'status' || (e.target.selectionStart === e.target.value.length && e.target.selectionEnd === e.target.value.length)) {
                e.preventDefault();
                focusHorizontal(tr, col, 1);
            }
            return;
        }
        if (e.key === 'ArrowLeft') {
            if (col === 'status' || (e.target.selectionStart === 0 && e.target.selectionEnd === 0)) {
                e.preventDefault();
                focusHorizontal(tr, col, -1);
            }
        }
    });

    // Excel multi-row paste support into marks inputs
    tbody.addEventListener('paste', function (e) {
        if (!cfg.canEdit) return;
        var target = e.target;
        if (!target || target.getAttribute('data-col') !== 'marks') return;
        var text = (e.clipboardData || window.clipboardData).getData('text');
        if (!text || text.indexOf('\n') === -1) return;

        e.preventDefault();
        var lines = text.replace(/\r\n/g, '\n').replace(/\r/g, '\n').split('\n');
        if (lines.length && lines[lines.length - 1] === '') lines.pop();

        var allRows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
        var startIdx = allRows.indexOf(target.closest('tr'));
        if (startIdx < 0) return;

        for (var i = 0; i < lines.length && (startIdx + i) < allRows.length; i++) {
            var val = lines[i].split('\t')[0].trim();
            var tr = allRows[startIdx + i];
            var row = rowMap[Number(tr.getAttribute('data-id'))];
            if (!row || val === '') continue;

            var upper = val.toUpperCase();
            if (upper === 'A' || upper === 'AB' || upper === 'ABSENT') {
                applyStatusChange(tr, row, ST.ABSENT);
            } else if (upper === 'E' || upper === 'EXEMPT') {
                applyStatusChange(tr, row, ST.EXEMPT);
            } else if (upper === 'W' || upper === 'WITHHELD') {
                applyStatusChange(tr, row, ST.WITHHELD);
            } else if (upper === 'M' || upper === 'MALPRACTICE') {
                applyStatusChange(tr, row, ST.MALPRACTICE);
            } else {
                row.mark_status = ST.PRESENT;
                row._markDraft = val;
                var sel = tr.querySelector('.fx-status-select');
                var inp = tr.querySelector('.fx-mark-input');
                if (sel) sel.value = String(ST.PRESENT);
                if (inp) {
                    inp.disabled = false;
                    inp.value = val;
                }
                var v = validateRow(row);
                renderRowMsg(tr, v);
                queueDirty(row);
            }
        }
        scheduleSave(true);
    });

    if (elOnlyPending) {
        elOnlyPending.addEventListener('change', renderTable);
    }
    if (elSectionFilter) {
        elSectionFilter.addEventListener('change', renderTable);
    }
    if (elRetryBtn) {
        elRetryBtn.addEventListener('click', function () {
            retryCount = 0;
            flushDirty();
        });
    }

    var elAbsentModal = document.getElementById('evalAbsentModal');
    if (elAbsentModal) {
        elAbsentModal.addEventListener('show.bs.modal', function () {
            var secVal = elSectionFilter ? elSectionFilter.value : '';
            var cnt = 0;
            rows.forEach(function (r) {
                if (secVal !== '' && String(r.section_id) !== secVal) return;
                if (Number(r.mark_status) === ST.PENDING) cnt++;
            });
            document.getElementById('evalAbsentModalCount').textContent = cnt;
            var scopeTxt = secVal !== '' && elSectionFilter
                ? ('in section ' + elSectionFilter.options[elSectionFilter.selectedIndex].text)
                : 'across this paper';
            document.getElementById('evalAbsentModalScope').textContent = scopeTxt;
            document.getElementById('evalConfirmAbsentBtn').disabled = (cnt === 0);
        });
    }

    var elConfirmAbsent = document.getElementById('evalConfirmAbsentBtn');
    if (elConfirmAbsent) {
        elConfirmAbsent.addEventListener('click', function () {
            var secVal = elSectionFilter ? elSectionFilter.value : '';
            elConfirmAbsent.disabled = true;
            setSaveState('saving', 'Marking absent...');

            var form = new URLSearchParams();
            form.append(cfg.csrfParam, cfg.csrfToken);
            if (secVal !== '') form.append('section_id', secVal);

            fetch(cfg.absentUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' },
                body: form.toString()
            })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                var modalInst = window.bootstrap ? window.bootstrap.Modal.getInstance(elAbsentModal) : null;
                if (modalInst) modalInst.hide();
                elConfirmAbsent.disabled = false;
                if (data && data.ok) {
                    rows.forEach(function (r) {
                        if (secVal !== '' && String(r.section_id) !== secVal) return;
                        if (Number(r.mark_status) === ST.PENDING) {
                            r.mark_status = ST.ABSENT;
                            r.marks_obtained = null;
                            r.grace_marks = 0;
                            delete r._markDraft;
                            delete dirtyMap[r.id];
                            delete invalidSet[r.id];
                        }
                    });
                    renderTable();
                    setSaveState('ok', 'Saved just now');
                } else {
                    setSaveState('err', (data && data.message) || 'Could not update');
                }
            })
            .catch(function () {
                elConfirmAbsent.disabled = false;
                setSaveState('err', 'Could not mark absent');
            });
        });
    }

    var isSubmitting = false;
    var elSubmitForm = document.getElementById('evalSubmitForm');
    if (elSubmitForm) {
        elSubmitForm.addEventListener('submit', function () {
            isSubmitting = true;
        });
    }

    window.addEventListener('beforeunload', function (e) {
        if (!isSubmitting && (inFlight || Object.keys(dirtyMap).length > 0 || Object.keys(invalidSet).length > 0)) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    renderTable();
    if (cfg.canEdit) {
        var firstMarkInp = tbody.querySelector('.fx-mark-input:not(:disabled)');
        if (firstMarkInp) firstMarkInp.focus();
    }
})();
</script>
