<?php

use app\modules\fees\models\FeePayment;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var FeePayment $payment */
/** @var array|null $paymentInfo */
/** @var array $ledgerTotals */

$this->title = 'Fee Receipt ' . ($payment->receipt_no ?: '#' . $payment->id);
$this->params['breadcrumbs'][] = ['label' => 'Student Dashboard', 'url' => ['/site/student-dashboard']];
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
$acc = $payment->account;
?>

<style>
@media print {
    .crm-sidebar, .crm-topbar, .my-receipt-no-print, .breadcrumb, .page-heading, .page-subheading {
        display: none !important;
    }
    .crm-main {
        padding: 0 !important;
    }
}
</style>

<div class="d-flex justify-content-between align-items-center mb-3 my-receipt-no-print">
    <?= Html::a('<i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard', ['/site/student-dashboard', 'student_id' => $acc ? $acc->student_id : null], ['class' => 'btn btn-outline-secondary']) ?>
    <button type="button" class="btn btn-primary" onclick="window.print()">
        <i class="fa-solid fa-print me-1"></i> Print Receipt
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width: 820px;">
    <div class="card-body p-4 p-md-5">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-1"><?= Html::encode(Yii::$app->name) ?></h3>
                <div class="small text-muted">Student Fee Payment Receipt</div>
            </div>
            <div class="text-end">
                <div class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6 font-monospace">
                    <?= Html::encode($payment->receipt_no ?: 'UNVERIFIED') ?>
                </div>
                <div class="small text-muted mt-2">Date: <strong><?= Html::encode($payment->payment_date) ?></strong></div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 h-100">
                    <div class="small text-muted text-uppercase">Student</div>
                    <div class="fw-bold mt-1"><?= Html::encode($acc ? $acc->getStudentDisplayName() : '-') ?></div>
                    <div class="small text-muted mt-1">
                        <?= Html::encode($acc && $acc->course ? $acc->course->name : '-') ?>
                        <?= ($acc && $acc->batch) ? (' · ' . Html::encode($acc->batch->name)) : '' ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3 bg-light rounded-3 h-100">
                    <div class="small text-muted text-uppercase">Payment Method</div>
                    <div class="fw-bold mt-1"><?= Html::encode($payment->payment_mode) ?></div>
                    <div class="small text-muted mt-1">Ref: <span class="font-monospace"><?= Html::encode($payment->transaction_reference ?: 'N/A') ?></span></div>
                </div>
            </div>
        </div>

        <div class="table-responsive mb-4">
            <table class="table table-bordered align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Reference</th>
                        <th>Fee Particulars</th>
                        <th class="text-end">Allocated</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payment->allocations as $alloc): ?>
                        <tr>
                            <td class="font-monospace small"><?= Html::encode($alloc->demand ? $alloc->demand->demand_reference : '-') ?></td>
                            <td><?= Html::encode($alloc->demand ? $alloc->demand->demand_name : '-') ?></td>
                            <td class="text-end fw-semibold"><?= $fmt($alloc->allocated_amount) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($paymentInfo && $paymentInfo['unallocated_credit'] > 0.009): ?>
                        <tr>
                            <td class="font-monospace small">ADVANCE-CREDIT</td>
                            <td>Unapplied Advance Credit</td>
                            <td class="text-end fw-semibold text-info-emphasis"><?= $fmt($paymentInfo['unallocated_credit']) ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light">
                    <tr>
                        <th colspan="2" class="text-end">Total Paid</th>
                        <th class="text-end fs-5 text-success"><?= $fmt($payment->amount_paid) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="small text-muted">
            Current Remaining Outstanding on Account: <strong><?= $fmt($ledgerTotals['outstanding']) ?></strong>
        </div>
    </div>
</div>
