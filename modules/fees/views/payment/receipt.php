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
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok-soft: #e6f7ef;
    --fx-ok-ink: #046c4e;
    --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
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
.fx-receipt-bar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; max-width: 840px; margin: 0 auto 1rem; }
.fx-receipt-sheet {
    max-width: 840px;
    margin: 0 auto;
    background: #fff;
    border: 1px solid var(--fx-line);
    border-radius: 18px;
    box-shadow: 0 1px 2px rgba(27, 27, 58, .04);
    padding: 2.25rem;
}
.fx-receipt-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 1rem; padding-bottom: 1.5rem; margin-bottom: 1.5rem; border-bottom: 1px solid var(--fx-line); }
.fx-receipt-brand { margin: 0 0 .2rem; font-size: 1.4rem; font-weight: 700; letter-spacing: -.02em; color: var(--fx-brand); }
.fx-receipt-no {
    display: inline-flex; align-items: center; gap: .4rem;
    padding: .35rem .8rem; border-radius: 999px;
    background: var(--fx-ok-soft); color: var(--fx-ok-ink);
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: .95rem; font-weight: 700;
}
.fx-meta-box { padding: 1rem 1.15rem; border: 1px solid var(--fx-line); border-radius: 12px; background: #faf9fd; height: 100%; }
.fx-meta-label { color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
.fx-section-label { color: var(--fx-muted); font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; margin-bottom: .5rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; }
.fx-table thead th { padding: .65rem .9rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
.fx-table tbody td, .fx-table tfoot th { padding: .75rem .9rem; border-color: var(--fx-line); font-size: .875rem; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; }
.fx-signatory { min-width: 200px; padding-top: 1.5rem; border-top: 1px dashed var(--fx-muted); text-align: center; }

@media (max-width: 576px) {
    .fx-receipt-sheet { padding: 1.25rem; }
}
@media print {
    .crm-sidebar, .crm-topbar, .fee-no-print, .breadcrumb, .page-heading, .page-subheading {
        display: none !important;
    }
    .crm-main {
        padding: 0 !important;
    }
    .fx-receipt-sheet {
        box-shadow: none !important;
        border: 1px solid var(--fx-ink) !important;
        border-radius: 0 !important;
    }
}
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-receipt-bar fee-no-print">
        <div>
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Student Ledger', ['/fees/account/view', 'id' => $payment->student_fee_account_id], ['class' => 'btn btn-ghost']) ?>
        </div>
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="fa-solid fa-print me-1" aria-hidden="true"></i> Print Receipt
        </button>
    </div>

    <div class="fx-receipt-sheet receipt-sheet">
        <div class="fx-receipt-head">
            <div>
                <h1 class="fx-receipt-brand"><?= Html::encode(Yii::$app->name) ?></h1>
                <div class="text-muted small">Official Student Fee Payment Receipt</div>
            </div>
            <div class="text-end">
                <div class="fx-receipt-no">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <?= Html::encode($payment->receipt_no ?: 'UNVERIFIED') ?>
                </div>
                <div class="small text-muted mt-2">Date: <strong><?= Html::encode($payment->payment_date) ?></strong></div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="fx-meta-box">
                    <div class="fx-meta-label">Received From</div>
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
                <div class="fx-meta-box">
                    <div class="fx-meta-label">Payment Details</div>
                    <div class="fw-bold fs-6 mt-1">Mode: <?= Html::encode($payment->payment_mode) ?></div>
                    <div class="small text-muted mt-1">
                        Reference: <span class="fx-mono"><?= Html::encode($payment->transaction_reference ?: 'N/A') ?></span>
                    </div>
                    <div class="small text-muted">Status: <strong><?= Html::encode($payment->payment_status) ?></strong></div>
                </div>
            </div>
        </div>

        <div class="fx-section-label">Allocated Fee Breakdown</div>
        <div class="table-responsive mb-4" style="border:1px solid var(--fx-line);border-radius:12px;overflow:hidden;">
            <table class="table align-middle fx-table">
                <thead>
                    <tr>
                        <th>Demand Reference</th>
                        <th>Fee Particulars</th>
                        <th class="text-end">Allocated Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payment->allocations as $alloc): ?>
                        <tr>
                            <td class="fx-mono"><?= Html::encode($alloc->demand ? $alloc->demand->demand_reference : ('#' . $alloc->demand_id)) ?></td>
                            <td><?= Html::encode($alloc->demand ? $alloc->demand->demand_name : '-') ?></td>
                            <td class="text-end fw-semibold"><?= $fmt($alloc->allocated_amount) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if ($paymentInfo && $paymentInfo['unallocated_credit'] > 0.009): ?>
                        <tr>
                            <td class="fx-mono">ADVANCE-CREDIT</td>
                            <td>Unapplied Advance Credit (Held on Student Ledger)</td>
                            <td class="text-end fw-semibold" style="color:var(--fx-info-ink)"><?= $fmt($paymentInfo['unallocated_credit']) ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr class="fx-rcpt-total">
                        <th colspan="2" class="text-end">Total Amount Received</th>
                        <th class="text-end fs-5" style="color:var(--fx-ok-ink)"><?= $fmt($payment->amount_paid) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-end pt-3 flex-wrap gap-3" style="border-top:1px solid var(--fx-line);">
            <div class="small text-muted">
                Current Remaining Account Outstanding: <strong style="color:var(--fx-ink)"><?= $fmt($ledgerTotals['outstanding']) ?></strong>
                <?php if ($payment->remarks): ?>
                    <br>Remarks: <?= Html::encode($payment->remarks) ?>
                <?php endif; ?>
            </div>
            <div class="fx-signatory">
                <div class="small fw-semibold">Authorized Signatory</div>
                <div class="small text-muted"><?= Html::encode(Yii::$app->name) ?></div>
            </div>
        </div>
    </div>
</div>
