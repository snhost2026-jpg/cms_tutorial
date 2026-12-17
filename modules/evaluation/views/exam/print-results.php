<?php

use app\modules\evaluation\enums\MarkStatus;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $exam \app\modules\evaluation\models\EvalMaster */
/* @var $papers \app\modules\evaluation\models\EvalExamPaper[] */
/* @var $rows array */
/* @var $sections array */
/* @var $sectionFilter ?int */

$this->title = 'Results Print Sheet — ' . $exam->title;
$courseName = $exam->course ? $exam->course->name : '';
$batchName = $exam->batch ? $exam->batch->name : '';
$sectionLabel = ($sectionFilter && isset($sections[$sectionFilter])) ? $sections[$sectionFilter] : 'All Sections';
?>
<style>
.fx-print-wrap { color: #1b1b3a; font-variant-numeric: tabular-nums; }
.fx-print-sheet { background: #fff; border: 1px solid #e8e6f0; border-radius: 16px; padding: 1.5rem; }
.fx-print-table { width: 100%; border-collapse: collapse; margin-top: 1rem; font-size: .82rem; }
.fx-print-table th, .fx-print-table td { border: 1px solid #d5d3e0; padding: .42rem .55rem; }
.fx-print-table th { background: #f8f7fc; text-transform: uppercase; font-size: .7rem; letter-spacing: .04em; color: #4b4a62; }
@media print {
    .eval-no-print, .crm-sidebar, .crm-topbar, .breadcrumb { display: none !important; }
    .crm-main, .container-fluid { margin: 0 !important; padding: 0 !important; }
    .fx-print-sheet { border: 0; padding: 0; border-radius: 0; }
}
</style>

<div class="fx-print-wrap">
    <div class="d-flex justify-content-between align-items-center mb-3 eval-no-print">
        <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to Results', ['view', 'id' => $exam->id, 'tab' => 'results', 'section_id' => $sectionFilter], ['class' => 'btn btn-light border']) ?>
        <button type="button" class="btn btn-primary" onclick="window.print()" style="background:#5b3fd9;border-color:#5b3fd9;">
            <i class="fa-solid fa-print me-1" aria-hidden="true"></i> Print / Save PDF
        </button>
    </div>

    <div class="fx-print-sheet">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3">
            <div>
                <h1 class="h4 fw-bold mb-1"><?= Html::encode($exam->title) ?></h1>
                <div class="small text-muted">
                    <?= Html::encode(trim($courseName . ' · ' . $batchName)) ?> · Section: <strong><?= Html::encode($sectionLabel) ?></strong>
                </div>
            </div>
            <div class="text-end small text-muted">
                <div>Status: <strong><?= Html::encode($exam->getStatusEnum()->label()) ?></strong></div>
                <div>Generated: <?= Html::encode(date('d M Y, H:i')) ?></div>
            </div>
        </div>

        <table class="fx-print-table">
            <thead>
                <tr>
                    <th>Roll No.</th>
                    <th>Student Name</th>
                    <th>Section</th>
                    <?php foreach ($papers as $p): ?>
                        <?php $maxF = rtrim(rtrim(number_format((float) $p->max_marks, 2), '0'), '.'); ?>
                        <th class="text-end"><?= Html::encode($p->subject ? $p->subject->name : ('Sub #' . $p->subject_id)) ?> (/<?= $maxF ?>)</th>
                    <?php endforeach; ?>
                    <th class="text-end">Total</th>
                    <th class="text-end">%</th>
                    <th>Result</th>
                    <th class="text-center">Sec Rank</th>
                    <th class="text-center">Batch Rank</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <?php
                    /** @var \app\modules\evaluation\models\EvalResult $res */
                    $res = $row['result'];
                    ?>
                    <tr>
                        <td><?= Html::encode($row['roll_no']) ?></td>
                        <td class="fw-semibold"><?= Html::encode($row['name']) ?></td>
                        <td><?= Html::encode($row['section_name']) ?></td>
                        <?php foreach ($papers as $p): ?>
                            <?php
                            $m = $row['marks'][(int) $p->id] ?? null;
                            $txt = '-';
                            if ($m) {
                                if ((int) $m->mark_status !== MarkStatus::PRESENT->value) {
                                    $txt = (MarkStatus::tryFrom((int) $m->mark_status) ?? MarkStatus::PENDING)->shortLabel();
                                } else {
                                    $txt = rtrim(rtrim(number_format((float) ($m->marks_obtained ?? 0) + (float) $m->grace_marks, 2), '0'), '.');
                                }
                            }
                            ?>
                            <td class="text-end"><?= Html::encode($txt) ?></td>
                        <?php endforeach; ?>
                        <td class="text-end fw-bold">
                            <?= $res->total_obtained !== null ? rtrim(rtrim(number_format((float) $res->total_obtained, 2), '0'), '.') : '-' ?>
                            / <?= $res->total_max !== null ? rtrim(rtrim(number_format((float) $res->total_max, 2), '0'), '.') : '-' ?>
                        </td>
                        <td class="text-end"><?= $res->percentage !== null ? (number_format((float) $res->percentage, 2) . '%') : '-' ?></td>
                        <td class="fw-semibold"><?= Html::encode($res->getResultStatusEnum()->label()) ?></td>
                        <td class="text-center"><?= $res->rank_in_section !== null ? (int) $res->rank_in_section : '-' ?></td>
                        <td class="text-center"><?= $res->rank_in_batch !== null ? (int) $res->rank_in_batch : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
