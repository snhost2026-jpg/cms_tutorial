<?php

use app\modules\fees\models\FeeNotification;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $rows */
/** @var array $lists */
/** @var array $filters */

$this->title = 'Outstanding & Fee Defaulters';
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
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
    --fx-warn: #d97706; --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-bad: #e11d48;  --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
    --fx-info: #0284c7; --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .75rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    --bs-btn-active-bg: var(--fx-brand-dark); --bs-btn-active-border-color: var(--fx-brand-dark);
    --bs-btn-focus-shadow-rgb: 91, 63, 217;
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
    --bs-btn-active-color: var(--fx-brand); --bs-btn-active-bg: var(--fx-brand-soft); --bs-btn-active-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; max-width: 46rem; color: var(--fx-muted); font-size: .925rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); }
.fx-filter { padding: 1.1rem 1.25rem; margin-bottom: 1.25rem; }
.fx-filter .form-label { color: var(--fx-muted); font-size: .75rem; font-weight: 600; margin-bottom: .3rem; }
.fx-table-card { overflow: hidden; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; color: var(--fx-muted); }
.fx-student { color: var(--fx-ink); font-weight: 600; text-decoration: none; }
.fx-student:hover { color: var(--fx-brand); text-decoration: underline; }
.fx-bad-val { color: var(--fx-bad-ink); font-weight: 700; }
.fx-ok-val { color: var(--fx-ok-ink); font-weight: 600; }
.fx-table tbody td.fx-empty { padding: 2.5rem 1rem; text-align: center; color: var(--fx-muted); }
.fx-empty i { display: block; margin-bottom: .5rem; font-size: 1.5rem; color: var(--fx-brand-line); }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Reports</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Track unpaid student balances and trigger verified parent payment reminders.</p>
        </div>
        <div class="fx-actions">
            <?= Html::beginForm(['queue-bulk-reminders'], 'post', ['class' => 'd-inline-flex flex-wrap gap-2 align-items-center']) ?>
                <?= Html::dropDownList('channel', FeeNotification::CHANNEL_WHATSAPP, FeeNotification::channelOptions(), [
                    'class' => 'form-select form-select-sm',
                    'aria-label' => 'Reminder channel',
                    'style' => 'width:auto',
                ]) ?>
                <?= Html::submitButton('<i class="fa-solid fa-bell me-1" aria-hidden="true"></i> Queue Reminders for All', [
                    'class' => 'btn btn-sm btn-primary text-nowrap',
                ]) ?>
            <?= Html::endForm() ?>
        </div>
    </div>

    <div class="fx-card fx-filter">
        <?= Html::beginForm(['defaulters'], 'get', ['class' => 'row g-3 align-items-end']) ?>
            <div class="col-md-3 col-sm-6">
                <label class="form-label" for="def-course">Course</label>
                <?= Html::dropDownList('course_id', $filters['course_id'], $lists['course'], [
                    'class' => 'form-select form-select-sm',
                    'prompt' => 'All Courses',
                    'id' => 'def-course',
                ]) ?>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label" for="def-batch">Batch</label>
                <?= Html::dropDownList('batch_id', $filters['batch_id'], $lists['batch'], [
                    'class' => 'form-select form-select-sm',
                    'prompt' => 'All Batches',
                    'id' => 'def-batch',
                ]) ?>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="form-check mb-1">
                    <?= Html::checkbox('overdue_only', $filters['overdue_only'], [
                        'value' => '1',
                        'class' => 'form-check-input',
                        'id' => 'chk-overdue',
                    ]) ?>
                    <label class="form-check-label small fw-semibold" for="chk-overdue">Show Past-Due Defaulters Only</label>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 d-flex gap-2">
                <?= Html::submitButton('Filter', ['class' => 'btn btn-primary btn-sm flex-grow-1']) ?>
                <?= Html::a('Reset', ['defaulters'], ['class' => 'btn btn-ghost btn-sm']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>

    <div class="fx-card fx-table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle fx-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Course / Batch</th>
                        <th>Parent Contact</th>
                        <th class="text-end">Net Payable</th>
                        <th class="text-end">Net Paid</th>
                        <th class="text-end">Overdue</th>
                        <th class="text-end">Total Outstanding</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $r): ?>
                        <?php
                        /** @var app\modules\fees\models\StudentFeeAccount $acc */
                        $acc = $r['account'];
                        $t = $r['totals'];
                        ?>
                        <tr>
                            <td>
                                <a href="<?= Url::to(['/fees/account/view', 'id' => $acc->id]) ?>" class="fx-student">
                                    <?= Html::encode($acc->getStudentDisplayName()) ?>
                                </a>
                            </td>
                            <td>
                                <div><?= Html::encode($acc->course ? $acc->course->name : ('Course #' . $acc->course_id)) ?></div>
                                <div class="small text-muted"><?= Html::encode($acc->batch ? $acc->batch->name : '-') ?></div>
                            </td>
                            <td class="fx-mono"><?= Html::encode($r['contact'] ?: 'No phone') ?></td>
                            <td class="text-end"><?= $fmt($t['net_payable']) ?></td>
                            <td class="text-end fx-ok-val"><?= $fmt($t['net_allocated']) ?></td>
                            <td class="text-end <?= $t['overdue'] > 0 ? 'fx-bad-val' : 'text-muted' ?>"><?= $fmt($t['overdue']) ?></td>
                            <td class="text-end fw-bold"><?= $fmt($t['outstanding']) ?></td>
                            <td class="text-end text-nowrap">
                                <?= Html::a('Collect', ['/fees/payment/collect', 'account_id' => $acc->id], ['class' => 'btn btn-sm btn-primary']) ?>
                                <?= Html::a('<i class="fa-brands fa-whatsapp" aria-hidden="true"></i>', ['queue-reminder', 'account_id' => $acc->id], [
                                    'class' => 'btn btn-sm btn-ghost',
                                    'title' => 'Queue WhatsApp Reminder',
                                    'aria-label' => 'Queue WhatsApp Reminder',
                                    'data-method' => 'post',
                                    'data-params' => ['channel' => FeeNotification::CHANNEL_WHATSAPP],
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="8" class="fx-empty">
                                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                                No outstanding accounts match the selected filter.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
