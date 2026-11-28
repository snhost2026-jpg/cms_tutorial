<?php

use app\modules\fees\models\FeeAdjustment;
use app\modules\fees\models\FeeNotification;
use app\modules\fees\models\FeePayment;
use app\modules\fees\models\StudentFeeAccount;
use app\modules\fees\models\StudentFeeDemand;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var StudentFeeAccount $account */
/** @var array $ledger */
/** @var FeeAdjustment[] $adjustments */
/** @var app\modules\fees\models\FeeRefund[] $refunds */
/** @var FeeNotification[] $notifications */
/** @var StudentFeeDemand $newDemand */
/** @var FeeAdjustment $newAdjustment */
/** @var array $lists */
/** @var bool $canApproveConcession */
/** @var bool $canApproveRefund */

$this->title = 'Student Ledger: ' . $account->getStudentDisplayName();
$this->params['breadcrumbs'][] = ['label' => 'Student Fee Accounts', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Account #' . $account->id;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
$totals = $ledger['totals'];

$activeDemandOptions = [];
foreach ($ledger['demands'] as $dId => $dState) {
    /** @var StudentFeeDemand $d */
    $d = $dState['demand'];
    if ($d->status === StudentFeeDemand::STATUS_ACTIVE) {
        $activeDemandOptions[$dId] = "{$d->demand_reference} — {$d->demand_name} (Out: " . $fmt($dState['outstanding']) . ')';
    }
}
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><?= Html::encode($account->getStudentDisplayName()) ?></h2>
        <p class="text-muted mb-0">
            Account <strong>#<?= (int) $account->id ?></strong> ·
            Plan: <strong><?= Html::encode($account->structure ? $account->structure->structure_name : '-') ?></strong> ·
            Course: <strong><?= Html::encode($account->course ? $account->course->name : ('#' . $account->course_id)) ?></strong> ·
            Status: <span class="badge bg-primary-subtle text-primary"><?= Html::encode($account->status) ?></span>
        </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php if ($account->status === StudentFeeAccount::STATUS_ACTIVE): ?>
            <?= Html::a('<i class="fa-solid fa-hand-holding-dollar me-1"></i> Collect Payment', ['/fees/payment/collect', 'account_id' => $account->id], ['class' => 'btn btn-success']) ?>
            <?= Html::a('<i class="fa-brands fa-whatsapp me-1"></i> Queue Reminder', ['/fees/default/queue-reminder', 'account_id' => $account->id], [
                'class' => 'btn btn-outline-success',
                'data-method' => 'post',
                'data-params' => ['channel' => FeeNotification::CHANNEL_WHATSAPP],
            ]) ?>
        <?php endif; ?>
    </div>
</div>

<!-- Ledger Formula Summary Strip -->
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="text-muted small">Active Demands</div>
            <div class="fs-5 fw-bold mt-1"><?= $fmt($totals['active_demand']) ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="text-muted small">Approved Concessions</div>
            <div class="fs-5 fw-bold text-warning-emphasis mt-1"><?= $fmt($totals['approved_adjustments']) ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="text-muted small">Net Payable</div>
            <div class="fs-5 fw-bold text-dark mt-1"><?= $fmt($totals['net_payable']) ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100">
            <div class="text-muted small">Net Allocated Paid</div>
            <div class="fs-5 fw-bold text-success mt-1"><?= $fmt($totals['net_allocated']) ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 border-start border-4 border-primary">
            <div class="text-muted small">Outstanding Due</div>
            <div class="fs-5 fw-bold text-primary mt-1"><?= $fmt($totals['outstanding']) ?></div>
        </div>
    </div>
    <div class="col-6 col-xl-2">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 border-start border-4 border-info">
            <div class="text-muted small">Advance / Unapplied</div>
            <div class="fs-5 fw-bold text-info-emphasis mt-1"><?= $fmt($totals['advance_credit']) ?></div>
        </div>
    </div>
</div>

<!-- 1. STUDENT FEE DEMANDS TABLE -->
<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="fw-bold mb-0">1. Fee Demands &amp; Installment Schedule</h5>
        <div class="d-flex gap-2">
            <?= Html::beginForm(['generate-account-month', 'id' => $account->id], 'post', ['class' => 'd-flex gap-1 align-items-center']) ?>
                <?= Html::input('month', 'year_month', date('Y-m'), ['class' => 'form-control form-control-sm', 'style' => 'width: 150px;']) ?>
                <?= Html::submitButton('+ Bill Month', ['class' => 'btn btn-sm btn-outline-primary text-nowrap']) ?>
            <?= Html::endForm() ?>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Reference</th>
                    <th>Particulars / Head</th>
                    <th>Due Date</th>
                    <th class="text-end">Original</th>
                    <th class="text-end">Approved Adj.</th>
                    <th class="text-end">Net Payable</th>
                    <th class="text-end">Net Paid</th>
                    <th class="text-end">Outstanding</th>
                    <th>State</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ledger['demands'] as $dId => $dState): ?>
                    <?php
                    /** @var StudentFeeDemand $d */
                    $d = $dState['demand'];
                    $badgeMap = [
                        'PAID' => 'bg-success-subtle text-success',
                        'PARTIAL' => 'bg-info-subtle text-info-emphasis',
                        'OVERDUE' => 'bg-danger-subtle text-danger',
                        'DUE' => 'bg-warning-subtle text-warning-emphasis',
                        'CANCELLED' => 'bg-secondary-subtle text-secondary',
                    ];
                    ?>
                    <tr class="<?= $d->status === StudentFeeDemand::STATUS_CANCELLED ? 'opacity-50' : '' ?>">
                        <td class="ps-4 font-monospace small fw-semibold"><?= Html::encode($d->demand_reference) ?></td>
                        <td>
                            <div class="fw-semibold"><?= Html::encode($d->demand_name) ?></div>
                            <div class="small text-muted"><?= Html::encode($d->feeHead ? $d->feeHead->fee_head_name : '') ?></div>
                        </td>
                        <td class="small"><?= Html::encode($d->due_date) ?></td>
                        <td class="text-end"><?= $fmt($d->demand_amount) ?></td>
                        <td class="text-end text-warning-emphasis"><?= $fmt($dState['approved_adjustments']) ?></td>
                        <td class="text-end fw-semibold"><?= $fmt($dState['net_payable']) ?></td>
                        <td class="text-end text-success"><?= $fmt($dState['net_allocated']) ?></td>
                        <td class="text-end fw-bold text-primary"><?= $fmt($dState['outstanding']) ?></td>
                        <td><span class="badge <?= $badgeMap[$dState['settlement_state']] ?? 'bg-light text-dark' ?>"><?= Html::encode($dState['settlement_state']) ?></span></td>
                        <td class="text-end pe-4">
                            <?php if ($d->status === StudentFeeDemand::STATUS_ACTIVE && $dState['net_allocated'] <= 0.009): ?>
                                <?= Html::a('Cancel', ['cancel-demand', 'id' => $d->id], [
                                    'class' => 'btn btn-sm btn-outline-danger py-0 px-2',
                                    'data-method' => 'post',
                                    'data-confirm' => 'Cancel this unpaid demand?',
                                ]) ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($ledger['demands'])): ?>
                    <tr><td colspan="10" class="text-center text-muted py-4">No fee demands recorded on this account.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- QUICK FORMS: ADD CUSTOM DEMAND + APPLY SCHOLARSHIP / CONCESSION -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-plus text-primary me-1"></i> Add Ad-hoc / Custom Demand</h6>
            </div>
            <div class="card-body p-4">
                <?php $fd = ActiveForm::begin(['action' => ['add-demand', 'account_id' => $account->id]]); ?>
                <div class="row g-2">
                    <div class="col-md-6">
                        <?= $fd->field($newDemand, 'fee_head_id')->dropDownList($lists['fee_head'], ['prompt' => 'Select Head', 'class' => 'form-select form-select-sm'])->label('Fee Head', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $fd->field($newDemand, 'demand_reference')->textInput(['placeholder' => 'e.g. EXM-2026-T1', 'class' => 'form-control form-control-sm'])->label('Reference Code', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $fd->field($newDemand, 'demand_name')->textInput(['placeholder' => 'e.g. Test Series Fee', 'class' => 'form-control form-control-sm'])->label('Demand Title', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $fd->field($newDemand, 'demand_amount')->input('number', ['step' => '0.01', 'min' => '0', 'class' => 'form-control form-control-sm'])->label('Amount (₹)', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $fd->field($newDemand, 'due_date')->input('date', ['class' => 'form-control form-control-sm'])->label('Due Date', ['class' => 'small fw-semibold']) ?>
                    </div>
                </div>
                <?= Html::submitButton('Add Demand', ['class' => 'btn btn-sm btn-primary']) ?>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h6 class="fw-bold mb-0"><i class="fa-solid fa-percent text-warning me-1"></i> Apply Discount / Scholarship / Correction</h6>
            </div>
            <div class="card-body p-4">
                <?php $fa = ActiveForm::begin(['action' => ['/fees/payment/adjustment-create']]); ?>
                <div class="row g-2">
                    <div class="col-md-7">
                        <?= $fa->field($newAdjustment, 'demand_id')->dropDownList($activeDemandOptions, ['prompt' => 'Select Target Demand', 'class' => 'form-select form-select-sm'])->label('Demand', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-5">
                        <?= $fa->field($newAdjustment, 'adjustment_type')->dropDownList(FeeAdjustment::typeOptions(), ['class' => 'form-select form-select-sm'])->label('Type', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $fa->field($newAdjustment, 'amount')->input('number', ['step' => '0.01', 'placeholder' => 'e.g. -2000', 'class' => 'form-control form-control-sm'])->label('Amount (₹)', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-8">
                        <?= $fa->field($newAdjustment, 'reason')->textInput(['placeholder' => 'Merit scholarship / sibling discount', 'class' => 'form-control form-control-sm'])->label('Reason', ['class' => 'small fw-semibold']) ?>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <?php if ($canApproveConcession): ?>
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="approve_immediately" value="1" id="chk-adj-approve" checked>
                            <label class="form-check-label small" for="chk-adj-approve">Approve immediately</label>
                        </div>
                    <?php else: ?>
                        <span class="small text-muted">Submits as PENDING for manager approval</span>
                    <?php endif; ?>
                    <?= Html::submitButton('Record Adjustment', ['class' => 'btn btn-sm btn-warning']) ?>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<!-- 2. PAYMENTS & RECEIPTS TABLE -->
<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <h5 class="fw-bold mb-0">2. Payments, Receipts &amp; Unapplied Credits</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Receipt No.</th>
                    <th>Date</th>
                    <th>Mode / Ref</th>
                    <th>Status</th>
                    <th class="text-end">Amount Paid</th>
                    <th class="text-end">Allocated</th>
                    <th class="text-end">Refunded</th>
                    <th class="text-end">Advance Credit</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ledger['payments'] as $pId => $pState): ?>
                    <?php
                    /** @var FeePayment $p */
                    $p = $pState['payment'];
                    ?>
                    <tr>
                        <td class="ps-4 font-monospace fw-semibold"><?= Html::encode($p->receipt_no ?: 'Pending') ?></td>
                        <td class="small"><?= Html::encode($p->payment_date) ?></td>
                        <td>
                            <span class="badge bg-light text-dark border"><?= Html::encode($p->payment_mode) ?></span>
                            <?php if ($p->transaction_reference): ?>
                                <div class="small text-muted font-monospace"><?= Html::encode($p->transaction_reference) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-secondary-subtle text-dark"><?= Html::encode($p->payment_status) ?></span></td>
                        <td class="text-end fw-bold"><?= $fmt($p->amount_paid) ?></td>
                        <td class="text-end text-success"><?= $fmt($pState['net_allocated']) ?></td>
                        <td class="text-end text-danger"><?= $fmt($pState['completed_refunds']) ?></td>
                        <td class="text-end text-info-emphasis fw-semibold"><?= $fmt($pState['unallocated_credit']) ?></td>
                        <td class="text-end pe-4 text-nowrap">
                            <?php if ($p->payment_status === FeePayment::STATUS_SUCCESS): ?>
                                <?= Html::a('Receipt', ['/fees/payment/receipt', 'id' => $p->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                <?php if ($pState['unallocated_credit'] > 0.009): ?>
                                    <?= Html::a('Allocate Credit', ['/fees/payment/allocate', 'id' => $p->id], ['class' => 'btn btn-sm btn-outline-info']) ?>
                                <?php endif; ?>
                                <?php if (($pState['refundable_advance'] ?? 0) > 0.009): ?>
                                    <?= Html::a('Refund Extra', ['/fees/payment/refund-create', 'payment_id' => $p->id, 'mode' => 'excess'], ['class' => 'btn btn-sm btn-warning']) ?>
                                <?php elseif ($pState['remaining_refundable'] > 0.009): ?>
                                    <?= Html::a('Refund', ['/fees/payment/refund-create', 'payment_id' => $p->id], ['class' => 'btn btn-sm btn-outline-warning']) ?>
                                <?php endif; ?>
                                <?php if ($pState['completed_refunds'] <= 0.009): ?>
                                    <?= Html::a('Reverse', ['/fees/payment/reverse', 'id' => $p->id], [
                                        'class' => 'btn btn-sm btn-outline-danger',
                                        'data-method' => 'post',
                                        'data-confirm' => 'Reverse this payment? Confirmed allocations will become due again.',
                                    ]) ?>
                                <?php endif; ?>
                            <?php elseif ($p->payment_status === FeePayment::STATUS_PENDING): ?>
                                <?= Html::a('Confirm & Issue Receipt', ['/fees/payment/confirm', 'id' => $p->id], [
                                    'class' => 'btn btn-sm btn-success',
                                    'data-method' => 'post',
                                ]) ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($ledger['payments'])): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No payments recorded yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 3. ADJUSTMENTS & REFUNDS HISTORY -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h6 class="fw-bold mb-0">3. Concessions &amp; Adjustments History</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Demand</th>
                            <th>Type / Reason</th>
                            <th class="text-end">Amount</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($adjustments as $adj): ?>
                            <tr>
                                <td class="ps-3 font-monospace small"><?= Html::encode($adj->demand ? $adj->demand->demand_reference : '-') ?></td>
                                <td>
                                    <div class="fw-semibold small"><?= Html::encode($adj->adjustment_type) ?></div>
                                    <div class="small text-muted"><?= Html::encode($adj->reason) ?></div>
                                </td>
                                <td class="text-end fw-bold"><?= $fmt($adj->amount) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= Html::encode($adj->approval_status) ?></span></td>
                                <td class="text-end pe-3 text-nowrap">
                                    <?php if ($canApproveConcession && $adj->approval_status === FeeAdjustment::STATUS_PENDING): ?>
                                        <?= Html::a('Approve', ['/fees/payment/adjustment-approve', 'id' => $adj->id], ['class' => 'btn btn-sm btn-success py-0 px-2', 'data-method' => 'post']) ?>
                                        <?= Html::a('Reject', ['/fees/payment/adjustment-reject', 'id' => $adj->id], ['class' => 'btn btn-sm btn-outline-danger py-0 px-2', 'data-method' => 'post']) ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($adjustments)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3 small">No adjustments recorded.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h6 class="fw-bold mb-0">4. Refunds History</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Refund Ref</th>
                            <th>Receipt</th>
                            <th class="text-end">Amount</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($refunds as $rfd): ?>
                            <tr>
                                <td class="ps-3 font-monospace small"><?= Html::encode($rfd->refund_reference) ?></td>
                                <td class="small"><?= Html::encode($rfd->payment ? ($rfd->payment->receipt_no ?: '#' . $rfd->payment_id) : '-') ?></td>
                                <td class="text-end fw-bold text-danger"><?= $fmt($rfd->refund_amount) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= Html::encode($rfd->refund_status) ?></span></td>
                                <td class="text-end pe-3 text-nowrap">
                                    <?php if ($canApproveRefund && in_array($rfd->refund_status, ['PENDING', 'APPROVED'], true)): ?>
                                        <?= Html::a('Complete', ['/fees/payment/refund-status', 'id' => $rfd->id, 'status' => 'COMPLETED'], ['class' => 'btn btn-sm btn-success py-0 px-2', 'data-method' => 'post']) ?>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($refunds)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-3 small">No refunds recorded.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
