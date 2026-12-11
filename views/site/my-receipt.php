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
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface: #ffffff;
    --fx-surface-soft: #f8f7fc;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;
    --fx-ok-soft: #e6f7ef;
    --fx-ok-ink: #046c4e;
    --fx-info-ink: #075985;
    --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn {
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-receipt-wrap { max-width: 820px; margin: 0 auto; }
.fx-receipt-bar {
    display: flex; justify-content: space-between; align-items: center;
    gap: .75rem; flex-wrap: wrap; margin-bottom: 1rem;
}
.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 16px; box-shadow: var(--fx-shadow); padding: 2rem;
}
.fx-rcpt-head {
    display: flex; justify-content: space-between; align-items: flex-start;
    gap: 1rem; flex-wrap: wrap; padding-bottom: 1.25rem; margin-bottom: 1.25rem;
    border-bottom: 1px solid var(--fx-line);
}
.fx-rcpt-brand { font-size: 1.35rem; font-weight: 700; letter-spacing: -.02em; color: var(--fx-brand); margin: 0 0 .2rem; }
.fx-pill-ok {
    display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .75rem;
    border-radius: 999px; font-size: .86rem; font-weight: 700;
    background: var(--fx-ok-soft); color: var(--fx-ok-ink); border: 1px solid var(--fx-ok);
}
.fx-meta-box {
    background: var(--fx-surface-soft); border: 1px solid var(--fx-line);
    border-radius: 12px; padding: .95rem 1rem; height: 100%;
}
.fx-meta-lbl { font-size: .7rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--fx-muted); }
.fx-rcpt-tbl-wrap {
    border: 1px solid var(--fx-line); border-radius: 12px; overflow: hidden; margin-bottom: 1.25rem;
}
.fx-table { width: 100%; margin-bottom: 0; border-collapse: collapse; }
.fx-table thead th {
    font-size: .7rem; text-transform: uppercase; letter-spacing: .06em; font-weight: 700;
    color: var(--fx-muted); background: var(--fx-surface-soft);
    border-bottom: 1px solid var(--fx-line); padding: .75rem 1rem;
}
.fx-table tbody td {
    padding: .75rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem;
}
.fx-table tfoot th {
    padding: .85rem 1rem; background: var(--fx-surface-soft); font-weight: 700;
}
.fx-total-amt { font-size: 1.15rem; color: var(--fx-ok-ink); }
.fx-adv-amt { color: var(--fx-info-ink); font-weight: 600; }

@media print {
    .crm-sidebar, .crm-topbar, .my-receipt-no-print, .breadcrumb, .page-heading, .page-subheading {
        display: none !important;
    }
    .crm-main { padding: 0 !important; }
    .fx-card { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
}
</style>

<div class="fx">
    <div class="fx-receipt-wrap">
        <div class="fx-receipt-bar my-receipt-no-print">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Dashboard', ['/site/student-dashboard', 'student_id' => $acc ? $acc->student_id : null], ['class' => 'btn btn-ghost']) ?>
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <i class="fa-solid fa-print" aria-hidden="true"></i> Print Receipt
            </button>
        </div>

        <div class="fx-card">
            <div class="fx-rcpt-head">
                <div>
                    <h1 class="fx-rcpt-brand"><?= Html::encode(Yii::$app->name) ?></h1>
                    <div class="small text-muted">Student Fee Payment Receipt</div>
                </div>
                <div class="text-end">
                    <div class="fx-pill-ok font-monospace">
                        <?= Html::encode($payment->receipt_no ?: 'UNVERIFIED') ?>
                    </div>
                    <div class="small text-muted mt-2">Date: <strong><?= Html::encode($payment->payment_date) ?></strong></div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="fx-meta-box">
                        <div class="fx-meta-lbl">Student</div>
                        <div class="fw-bold mt-1"><?= Html::encode($acc ? $acc->getStudentDisplayName() : '-') ?></div>
                        <div class="small text-muted mt-1">
                            <?= Html::encode($acc && $acc->course ? $acc->course->name : '-') ?>
                            <?= ($acc && $acc->batch) ? (' · ' . Html::encode($acc->batch->name)) : '' ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="fx-meta-box">
                        <div class="fx-meta-lbl">Payment Method</div>
                        <div class="fw-bold mt-1"><?= Html::encode($payment->payment_mode) ?></div>
                        <div class="small text-muted mt-1">Ref: <span class="font-monospace"><?= Html::encode($payment->transaction_reference ?: 'N/A') ?></span></div>
                    </div>
                </div>
            </div>

            <div class="fx-rcpt-tbl-wrap table-responsive">
                <table class="table fx-table">
                    <thead>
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
                                <td class="text-end fx-adv-amt"><?= $fmt($paymentInfo['unallocated_credit']) ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-end">Total Paid</th>
                            <th class="text-end fx-total-amt"><?= $fmt($payment->amount_paid) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="small text-muted">
                Current Remaining Outstanding on Account: <strong><?= $fmt($ledgerTotals['outstanding']) ?></strong>
            </div>
        </div>
    </div>
</div>
