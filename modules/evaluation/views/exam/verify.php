<?php

use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $paper \app\modules\evaluation\models\EvalExamPaper */
/* @var $exam \app\modules\evaluation\models\EvalMaster */
/* @var $marks \app\modules\evaluation\models\EvalMark[] */
/* @var $stats array */
/* @var $assignment array */

$subjectName = $paper->subject ? $paper->subject->name : ('Subject #' . $paper->subject_id);
$entryEnum = $paper->getEntryStatusEnum();
$maxF = rtrim(rtrim(number_format((float) $paper->max_marks, 2), '0'), '.');
$passF = $paper->pass_marks !== null ? rtrim(rtrim(number_format((float) $paper->pass_marks, 2), '0'), '.') : 'Not set';

$this->title = 'Verify Paper — ' . $subjectName;
$this->params['breadcrumbs'][] = ['label' => 'Offline Exams', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $exam->title, 'url' => ['view', 'id' => $exam->id]];
$this->params['breadcrumbs'][] = 'Verify';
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
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.6rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .9rem; }
.fx-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: .85rem; margin-bottom: 1.25rem; }
.fx-kpi { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; padding: .95rem 1.1rem; }
.fx-kpi-lbl { color: var(--fx-muted); font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; }
.fx-kpi-val { font-size: 1.45rem; font-weight: 700; margin-top: .2rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); overflow: hidden; }
.fx-table { margin: 0; }
.fx-table thead th { padding: .7rem .85rem; border-bottom: 1px solid var(--fx-line); background: var(--fx-surface-soft); color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
.fx-table tbody td { padding: .78rem .85rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; vertical-align: middle; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand-dark); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
</style>

<div class="fx eval-verify-paper">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">
                <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to Exam', ['view', 'id' => $exam->id, 'tab' => 'papers'], ['style' => 'color:var(--fx-brand);text-decoration:none;']) ?>
                &nbsp;·&nbsp; <?= Html::encode($exam->title) ?>
            </div>
            <h1 class="fx-title"><?= Html::encode($subjectName) ?> — Paper Verification</h1>
            <p class="fx-sub">
                Teacher: <strong><?= Html::encode($assignment['label']) ?></strong> · Max Marks: <strong><?= $maxF ?></strong> · Pass Marks: <strong><?= $passF ?></strong>
                <span class="fx-pill fx-tone-<?= $entryEnum->tone() ?> ms-2">
                    <i class="fa-solid <?= $entryEnum->icon() ?>" aria-hidden="true"></i> <?= Html::encode($entryEnum->label()) ?>
                </span>
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <?php if (!$exam->isLocked()): ?>
                <?= Html::a('<i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i> Edit marks as Admin', ['/evaluation/marks/entry', 'paper_id' => $paper->id], ['class' => 'btn btn-ghost']) ?>
                <button type="button" class="btn btn-ghost" data-bs-toggle="modal" data-bs-target="#sendBackModal">
                    <i class="fa-solid fa-rotate-left me-1" aria-hidden="true"></i> Send back with remark
                </button>
                <?= Html::beginForm(['verify-submit', 'paper_id' => $paper->id], 'post', ['class' => 'd-inline']) ?>
                    <span title="<?= ((int) $stats['pending'] > 0) ? 'All student rows must be completed before verification.' : '' ?>">
                        <button type="submit" class="btn btn-primary" <?= ((int) $stats['pending'] > 0 || $entryEnum === PaperEntryStatus::VERIFIED) ? 'disabled' : '' ?>>
                            <i class="fa-solid fa-circle-check me-1" aria-hidden="true"></i>
                            <?= $entryEnum === PaperEntryStatus::VERIFIED ? 'Verified' : 'Verify paper' ?>
                        </button>
                    </span>
                <?= Html::endForm() ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if ((int) $stats['pending'] > 0): ?>
        <div class="alert alert-warning border-0 mb-3" style="border-radius:14px;background:var(--fx-warn-soft);color:var(--fx-warn-ink);">
            <i class="fa-solid fa-hourglass-half me-1" aria-hidden="true"></i>
            <strong><?= (int) $stats['pending'] ?></strong> student row(s) are still pending. All rows must have a mark or status before this paper can be verified.
        </div>
    <?php endif; ?>

    <div class="fx-kpis">
        <div class="fx-kpi">
            <div class="fx-kpi-lbl">Highest</div>
            <div class="fx-kpi-val"><?= $stats['highest'] !== null ? rtrim(rtrim(number_format((float) $stats['highest'], 2), '0'), '.') : '—' ?></div>
        </div>
        <div class="fx-kpi">
            <div class="fx-kpi-lbl">Lowest</div>
            <div class="fx-kpi-val"><?= $stats['lowest'] !== null ? rtrim(rtrim(number_format((float) $stats['lowest'], 2), '0'), '.') : '—' ?></div>
        </div>
        <div class="fx-kpi">
            <div class="fx-kpi-lbl">Average</div>
            <div class="fx-kpi-val"><?= $stats['average'] !== null ? number_format((float) $stats['average'], 2) : '—' ?></div>
        </div>
        <div class="fx-kpi">
            <div class="fx-kpi-lbl">Absent Count</div>
            <div class="fx-kpi-val" style="color:<?= ((int) $stats['absent'] > 0) ? 'var(--fx-warn-ink)' : 'var(--fx-ink)' ?>;"><?= (int) $stats['absent'] ?></div>
        </div>
        <div class="fx-kpi">
            <div class="fx-kpi-lbl">Fail Count</div>
            <div class="fx-kpi-val" style="color:<?= ((int) $stats['fail'] > 0) ? 'var(--fx-bad-ink)' : 'var(--fx-ink)' ?>;"><?= (int) $stats['fail'] ?></div>
        </div>
    </div>

    <div class="fx-card">
        <div class="table-responsive">
            <table class="table fx-table align-middle">
                <thead>
                    <tr>
                        <th>Roll No.</th>
                        <th>Student Name</th>
                        <th>Section</th>
                        <th>Status</th>
                        <th class="text-end">Marks</th>
                        <th class="text-end">Grace</th>
                        <th>Outcome</th>
                        <th>Remarks</th>
                        <th>Last Changed</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($marks as $m): ?>
                        <?php
                        $stu = $m->student;
                        $info = $stu ? $stu->info : null;
                        $roll = $info && $info->stu_unique_id ? $info->stu_unique_id : ('#' . $m->student_id);
                        $name = $info ? trim($info->fullName) : ('Student #' . $m->student_id);
                        $secName = $m->section ? $m->section->name : '-';
                        $stEnum = $m->getMarkStatusEnum();
                        $who = $m->updatedByUser ? $m->updatedByUser->username : ($m->enteredByUser ? $m->enteredByUser->username : '—');
                        $when = $m->updated_at ?: $m->entered_at;
                        ?>
                        <tr>
                            <td class="text-muted fw-semibold"><?= Html::encode($roll) ?></td>
                            <td class="fw-bold"><?= Html::encode($name) ?></td>
                            <td><?= Html::encode($secName) ?></td>
                            <td>
                                <span class="fx-pill fx-tone-<?= $stEnum->tone() ?>"><?= Html::encode($stEnum->label()) ?></span>
                            </td>
                            <td class="text-end fw-bold">
                                <?= ($stEnum === MarkStatus::PRESENT && $m->marks_obtained !== null) ? rtrim(rtrim(number_format((float) $m->marks_obtained, 2), '0'), '.') : '—' ?>
                            </td>
                            <td class="text-end text-muted">
                                <?= ((float) $m->grace_marks > 0) ? ('+' . rtrim(rtrim(number_format((float) $m->grace_marks, 2), '0'), '.')) : '—' ?>
                            </td>
                            <td>
                                <?php if ($m->is_pass === 1): ?>
                                    <span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Pass</span>
                                <?php elseif ($m->is_pass === 0): ?>
                                    <span class="fx-pill fx-tone-bad"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i> Fail</span>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                            <td class="small text-muted"><?= Html::encode($m->remarks ?: '—') ?></td>
                            <td class="small text-muted" title="<?= Html::encode($who . ($when ? ' · ' . $when : '')) ?>">
                                <?= Html::encode($who) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!$exam->isLocked()): ?>
<div class="modal fade" id="sendBackModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:18px;border:1px solid #e8e6f0;">
            <?= Html::beginForm(['send-back', 'paper_id' => $paper->id], 'post') ?>
            <div class="modal-header border-0 pb-0">
                <h2 class="modal-title fs-5 fw-bold">Send paper back to teacher?</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">This resets the paper back to Pending so the assigned teacher can correct marks and re-submit. Enter a clear remark explaining what needs review.</p>
                <label class="form-label fw-semibold small" for="sendBackRemarkInput">Remark for teacher</label>
                <textarea name="remark" id="sendBackRemarkInput" rows="3" maxlength="255" class="form-control" required placeholder="e.g., Check Roll No. 14 marks against answer script"></textarea>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Send back with remark</button>
            </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>
<?php endif; ?>
