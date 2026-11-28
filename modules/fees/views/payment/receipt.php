<?php

use app\modules\fees\models\FeePayment;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var FeePayment $payment */
/** @var array|null $paymentInfo */
/** @var array $ledgerTotals */

$this->title = 'Fee Receipt ' . ($payment->receipt_no ?: '#' . $payment->id);
$this->params['breadcrumbs'][] = ['label' => 'Payments & Receipts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
$acc = $payment->account;
$info = ($acc && $acc->student) ? $acc->student->info : null;
?>

<style>
@media print {
    .crm-sidebar, .crm-topbar, .fee-no-print, .breadcrumb, .page-heading, .page-subheading {
        display: none !important;
    }
    .crm-main {
        padding: 0 !important;
    }
    .receipt-sheet {
        box-shadow: none !important;
        border: 1px solid #1e293b !important;
    }
}
</style>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-3 fee-no-print">
    <div>
        <?= Html::a('<i class="fa-solid fa-arrow-left me-1"></i> Student Ledger', ['/fees/account/view', 'id' => $payment->student_fee_account_id], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
    <button type="button" class="btn btn-primary" onclick="window.print()">
        <i class="fa-solid fa-print me-1"></i> Print Receipt
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 receipt-sheet mx-auto" style="max-width: 840px;">
    <div class="card-body p-4 p-md-5">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
            <div>
                <h3 class="fw-bold mb-1 text-primary"><?= Html::encode(Yii::$app->name) ?></h3>
                <div class="text-muted small">Official Student Fee Payment Receipt</div>
            </div>
            <div class="text-end">
                <div class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6 font-monospace">
                    <?= Html::encode($payment->receipt_no ?: 'UNVERIFIED') ?>
                </div>
                <div class="small text-muted mt-2">Date: <strong><?= Html::encode($payment->payment_date) ?></strong></div>
            </div>
        </div>

        <!-- Student & Payment Meta -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 h-100">
                    <div class="small text-muted text-uppercase">Received From</div>
                    <div class="fw-bold fs-6 mt-1"><?= Html::encode($acc ? $acc->getStudentDisplayName() : '-') ?></div>
                    <div class="small text-muted mt-1">
                        Course: <?= Html::encode($acc && $acc->course ? $acc->course->name : '-') ?>
                        <?= ($acc && $acc->batch) ? (' · Batch: ' . Html::encode($acc->batch->name)) : '' ?>
                    </div>
                    <?php if ($info && $info->father_name): ?>
                        <div class="small text-muted">Parent/Guardian: <?= Html::encode($info->father_name) ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 h-100">
                    <div class="small text-muted text-uppercase">Payment Details</div>
                    <div class="fw-bold fs-6 mt-1">Mode: <?= Html::encode($payment->payment_mode) ?></div>
                    <div class="small text-muted mt-1">
                        Reference: <span class="font-monospace"><?= Html::encode($payment->transaction_reference ?: 'N/A') ?></span>
                    </div>
                    <div class="small text-muted">Status: <strong><?= Html::encode($payment->payment_status) ?></strong></div>
                </div>
            </div>
        </div>

        <!-- Itemized Allocations -->
        <h6 class="fw-bold text-uppercase small text-muted mb-2">Allocated Fee Breakdown</h6>
        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Demand Reference</th>
                        <th>Fee Particulars</th>
                        <th class="text-end">Allocated Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payment->allocations as $alloc): ?>
                        <tr>
                            <td class="font-monospace small"><?= Html::encode($alloc->demand ? $alloc->demand->demand_reference : ('#' . $alloc->demand_id)) ?></td>
                            <td><?= Html::encode($alloc->demand ? $alloc->demand->demand_name : '-') ?></td>
                            <td class="text-end fw-semibold"><?= $fmt($alloc->allocated_amount) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($paymentInfo && $paymentInfo['unallocated_credit'] > 0.009): ?>
                        <tr>
                            <td class="font-monospace small">ADVANCE-CREDIT</td>
                            <td>Unapplied Advance Credit (Held on Student Ledger)</td>
                            <td class="text-end fw-semibold text-info-emphasis"><?= $fmt($paymentInfo['unallocated_credit']) ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="2" class="text-end">Total Amount Received</th>
                        <th class="text-end fs-5 text-success"><?= $fmt($payment->amount_paid) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Post-Payment Account Summary & Signatory -->
        <div class="d-flex justify-content-between align-items-end pt-3 border-top flex-wrap gap-3">
            <div class="small text-muted">
                Current Remaining Account Outstanding: <strong><?= $fmt($ledgerTotals['outstanding']) ?></strong>
                <?php if ($payment->remarks): ?>
                    <br>Remarks: <?= Html::encode($payment->remarks) ?>
                <?php endif; ?>
            </div>
            <div class="text-center pt-4" style="min-width: 200px; border-top: 1px dashed #94a3b8;">
                <div class="small fw-semibold">Authorized Signatory</div>
                <div class="small text-muted"><?= Html::encode(Yii::$app->name) ?></div>
            </div>
        </div>
    </div>
</div>
