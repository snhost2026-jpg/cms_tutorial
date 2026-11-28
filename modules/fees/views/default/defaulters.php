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

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><?= Html::encode($this->title) ?></h2>
        <p class="text-muted mb-0">Track unpaid student balances and trigger verified parent payment reminders.</p>
    </div>
    <div>
        <?= Html::beginForm(['queue-bulk-reminders'], 'post', ['class' => 'd-inline-flex gap-2']) ?>
            <?= Html::dropDownList('channel', FeeNotification::CHANNEL_WHATSAPP, FeeNotification::channelOptions(), [
                'class' => 'form-select form-select-sm',
            ]) ?>
            <?= Html::submitButton('<i class="fa-solid fa-bell me-1"></i> Queue Reminders for All', [
                'class' => 'btn btn-sm btn-warning text-nowrap',
            ]) ?>
        <?= Html::endForm() ?>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <?= Html::beginForm(['defaulters'], 'get', ['class' => 'row g-3 align-items-end']) ?>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Course</label>
                <?= Html::dropDownList('course_id', $filters['course_id'], $lists['course'], [
                    'class' => 'form-select form-select-sm',
                    'prompt' => 'All Courses',
                ]) ?>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Batch</label>
                <?= Html::dropDownList('batch_id', $filters['batch_id'], $lists['batch'], [
                    'class' => 'form-select form-select-sm',
                    'prompt' => 'All Batches',
                ]) ?>
            </div>
            <div class="col-md-3">
                <div class="form-check mt-4">
                    <?= Html::checkbox('overdue_only', $filters['overdue_only'], [
                        'value' => '1',
                        'class' => 'form-check-input',
                        'id' => 'chk-overdue',
                    ]) ?>
                    <label class="form-check-label small fw-semibold" for="chk-overdue">Show Past-Due Defaulters Only</label>
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <?= Html::submitButton('Filter', ['class' => 'btn btn-primary btn-sm flex-grow-1']) ?>
                <?= Html::a('Reset', ['defaulters'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Student</th>
                    <th>Course / Batch</th>
                    <th>Parent Contact</th>
                    <th class="text-end">Net Payable</th>
                    <th class="text-end">Net Paid</th>
                    <th class="text-end">Overdue</th>
                    <th class="text-end">Total Outstanding</th>
                    <th class="text-end pe-4">Actions</th>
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
                        <td class="ps-4">
                            <a href="<?= Url::to(['/fees/account/view', 'id' => $acc->id]) ?>" class="fw-semibold text-decoration-none">
                                <?= Html::encode($acc->getStudentDisplayName()) ?>
                            </a>
                        </td>
                        <td>
                            <div><?= Html::encode($acc->course ? $acc->course->name : ('Course #' . $acc->course_id)) ?></div>
                            <div class="small text-muted"><?= Html::encode($acc->batch ? $acc->batch->name : '-') ?></div>
                        </td>
                        <td class="small font-monospace"><?= Html::encode($r['contact'] ?: 'No phone') ?></td>
                        <td class="text-end"><?= $fmt($t['net_payable']) ?></td>
                        <td class="text-end text-success"><?= $fmt($t['net_allocated']) ?></td>
                        <td class="text-end fw-semibold <?= $t['overdue'] > 0 ? 'text-danger' : 'text-muted' ?>"><?= $fmt($t['overdue']) ?></td>
                        <td class="text-end fw-bold text-primary"><?= $fmt($t['outstanding']) ?></td>
                        <td class="text-end pe-4 text-nowrap">
                            <?= Html::a('Collect', ['/fees/payment/collect', 'account_id' => $acc->id], ['class' => 'btn btn-sm btn-primary']) ?>
                            <?= Html::a('<i class="fa-brands fa-whatsapp"></i>', ['queue-reminder', 'account_id' => $acc->id], [
                                'class' => 'btn btn-sm btn-outline-success',
                                'title' => 'Queue WhatsApp Reminder',
                                'data-method' => 'post',
                                'data-params' => ['channel' => FeeNotification::CHANNEL_WHATSAPP],
                            ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No outstanding accounts match the selected filter.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
