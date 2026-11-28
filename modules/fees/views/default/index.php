<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $summary */
/** @var app\modules\fees\models\FeePayment[] $recentPayments */

$this->title = 'Fee Management';
$this->params['breadcrumbs'][] = $this->title;

$fmt = static function ($val): string {
    return '₹' . number_format((float) $val, 2);
};
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1">Fee Management Overview</h2>
        <p class="text-muted mb-0">Fixed + monthly fee agreements, installment tracking, collections, concessions, and refunds.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?= Html::a('<i class="fa-solid fa-user-plus me-1"></i> Assign Student Fee', ['/fees/account/create'], ['class' => 'btn btn-outline-primary']) ?>
        <?= Html::a('<i class="fa-solid fa-calendar-plus me-1"></i> Generate Monthly Dues', ['/fees/account/generate-monthly'], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::a('<i class="fa-solid fa-hand-holding-dollar me-1"></i> Collect Fee', ['/fees/payment/collect'], ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<!-- Financial Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="text-muted small text-uppercase fw-semibold">Net Payable Demands</div>
                <div class="fs-3 fw-bold text-dark mt-1"><?= $fmt($summary['net_payable']) ?></div>
                <div class="small text-muted mt-1">
                    Gross: <?= $fmt($summary['gross_demand']) ?> · Concessions: <?= $fmt($summary['approved_concessions']) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="text-muted small text-uppercase fw-semibold">Net Collections</div>
                <div class="fs-3 fw-bold text-success mt-1"><?= $fmt($summary['net_collected']) ?></div>
                <div class="small text-muted mt-1">
                    Refunded: <?= $fmt($summary['completed_refunds']) ?> · Advance Credit: <?= $fmt($summary['advance_credit']) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="text-muted small text-uppercase fw-semibold">Total Outstanding</div>
                <div class="fs-3 fw-bold text-primary mt-1"><?= $fmt($summary['outstanding']) ?></div>
                <div class="small text-muted mt-1">
                    Across <?= (int) $summary['active_accounts'] ?> active student account(s)
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
                <div class="text-muted small text-uppercase fw-semibold">Overdue Balance</div>
                <div class="fs-3 fw-bold text-danger mt-1"><?= $fmt($summary['overdue']) ?></div>
                <div class="small text-muted mt-1">
                    <?= (int) $summary['defaulter_count'] ?> overdue student account(s)
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pending Approval Queues -->
<?php if ($summary['pending_adjustments'] > 0 || $summary['pending_refunds'] > 0 || $summary['pending_payments'] > 0): ?>
    <div class="row g-3 mb-4">
        <?php if ($summary['pending_payments'] > 0): ?>
            <div class="col-md-4">
                <div class="alert alert-info border-0 shadow-sm rounded-4 mb-0 d-flex justify-content-between align-items-center">
                    <span><strong><?= (int) $summary['pending_payments'] ?></strong> payment(s) awaiting verification</span>
                    <?= Html::a('Verify', ['/fees/payment/index', 'payment_status' => 'PENDING'], ['class' => 'btn btn-sm btn-info text-white']) ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($summary['pending_adjustments'] > 0): ?>
            <div class="col-md-4">
                <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-0 d-flex justify-content-between align-items-center">
                    <span><strong><?= (int) $summary['pending_adjustments'] ?></strong> concession(s) pending approval</span>
                    <?= Html::a('Review', ['/fees/payment/adjustments', 'approval_status' => 'PENDING'], ['class' => 'btn btn-sm btn-warning']) ?>
                </div>
            </div>
        <?php endif; ?>
        <?php if ($summary['pending_refunds'] > 0): ?>
            <div class="col-md-4">
                <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-0 d-flex justify-content-between align-items-center">
                    <span><strong><?= (int) $summary['pending_refunds'] ?></strong> refund(s) awaiting action</span>
                    <?= Html::a('Process', ['/fees/payment/refunds'], ['class' => 'btn btn-sm btn-danger']) ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Recent Confirmed Receipts -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Recent Confirmed Receipts</h5>
        <?= Html::a('View All Receipts', ['/fees/payment/index'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Receipt No.</th>
                    <th>Date</th>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Mode</th>
                    <th class="text-end">Amount</th>
                    <th class="text-end pe-4">Receipt</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentPayments as $p): ?>
                    <tr>
                        <td class="ps-4 font-monospace fw-semibold"><?= Html::encode($p->receipt_no ?: '-') ?></td>
                        <td class="small text-muted"><?= Html::encode($p->payment_date) ?></td>
                        <td>
                            <?php if ($p->account): ?>
                                <a href="<?= Url::to(['/fees/account/view', 'id' => $p->account->id]) ?>" class="fw-semibold text-decoration-none">
                                    <?= Html::encode($p->account->getStudentDisplayName()) ?>
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td><?= Html::encode($p->account && $p->account->course ? $p->account->course->name : '-') ?></td>
                        <td><span class="badge bg-light text-dark border"><?= Html::encode($p->payment_mode) ?></span></td>
                        <td class="text-end fw-bold text-success"><?= $fmt($p->amount_paid) ?></td>
                        <td class="text-end pe-4">
                            <?= Html::a('<i class="fa-solid fa-print me-1"></i> View', ['/fees/payment/receipt', 'id' => $p->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($recentPayments)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No confirmed receipts recorded yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
