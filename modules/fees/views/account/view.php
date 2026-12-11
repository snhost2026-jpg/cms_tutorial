<?php

use app\modules\fees\models\FeeAdjustment;
use app\modules\fees\models\FeeNotification;
use app\modules\fees\models\FeePayment;
use app\modules\fees\models\StudentFeeAccount;
use app\modules\fees\models\StudentFeeDemand;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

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

$demandPill = static function (string $state): array {
    switch ($state) {
        case 'PAID':
            return ['ok', 'fa-circle-check'];
        case 'PARTIAL':
            return ['info', 'fa-hourglass-half'];
        case 'OVERDUE':
            return ['bad', 'fa-triangle-exclamation'];
        case 'DUE':
            return ['warn', 'fa-hourglass-half'];
        default:
            return ['neutral', 'fa-ban'];
    }
};

$paymentPill = static function (string $status): array {
    switch ($status) {
        case FeePayment::STATUS_SUCCESS:
            return ['ok', 'fa-circle-check'];
        case FeePayment::STATUS_PENDING:
            return ['info', 'fa-hourglass-half'];
        case FeePayment::STATUS_FAILED:
            return ['bad', 'fa-circle-xmark'];
        default:
            return ['neutral', 'fa-rotate-left'];
    }
};

$approvalPill = static function (string $status): array {
    switch ($status) {
        case 'APPROVED':
        case 'COMPLETED':
            return ['ok', 'fa-circle-check'];
        case 'PENDING':
            return ['warn', 'fa-hourglass-half'];
        case 'REJECTED':
            return ['bad', 'fa-circle-xmark'];
        default:
            return ['neutral', 'fa-circle-dot'];
    }
};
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
.fx .btn-sm { border-radius: 8px; font-size: .78rem; padding: .3rem .65rem; }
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
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .9rem; }
.fx-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); }
.fx-strip { display: grid; grid-template-columns: repeat(auto-fit, minmax(165px, 1fr)); gap: .85rem; margin-bottom: 1.5rem; }
.fx-kpi { padding: 1rem 1.1rem; }
.fx-kpi-label { color: var(--fx-muted); font-size: .75rem; font-weight: 600; }
.fx-kpi-val { margin-top: .35rem; font-size: 1.25rem; font-weight: 700; letter-spacing: -.02em; }
.fx-kpi.is-accent { border-left: 3px solid var(--fx-brand); }
.fx-kpi.is-info { border-left: 3px solid var(--fx-info); }
.fx-card-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: .95rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-head h2 { margin: 0; font-size: .95rem; font-weight: 700; }
.fx-table-card { overflow: hidden; margin-bottom: 1.5rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .65rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .8rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .85rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; font-weight: 600; }
.fx-pill { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .55rem; border-radius: 999px; font-size: .72rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok    { background: var(--fx-ok-soft);    color: var(--fx-ok-ink); }
.fx-tone-info  { background: var(--fx-info-soft);  color: var(--fx-info-ink); }
.fx-tone-warn  { background: var(--fx-warn-soft);  color: var(--fx-warn-ink); }
.fx-tone-bad   { background: var(--fx-bad-soft);   color: var(--fx-bad-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-w-month { width: 150px; }
.fx-form-body { padding: 1.25rem; }
.fx-form-body .form-label { font-size: .78rem; font-weight: 600; color: var(--fx-ink); }
.fx-table tbody td.fx-empty { padding: 2rem 1rem; text-align: center; color: var(--fx-muted); }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Student Ledger</div>
            <h1 class="fx-title"><?= Html::encode($account->getStudentDisplayName()) ?></h1>
            <p class="fx-sub">
                Account <strong>#<?= (int) $account->id ?></strong> ·
                Plan: <strong><?= Html::encode($account->structure ? $account->structure->structure_name : '-') ?></strong> ·
                Course: <strong><?= Html::encode($account->course ? $account->course->name : ('#' . $account->course_id)) ?></strong> ·
                <span class="fx-pill <?= $account->status === StudentFeeAccount::STATUS_ACTIVE ? 'fx-tone-ok' : 'fx-tone-neutral' ?>">
                    <i class="fa-solid <?= $account->status === StudentFeeAccount::STATUS_ACTIVE ? 'fa-circle-check' : 'fa-box-archive' ?>" aria-hidden="true"></i>
                    <?= Html::encode($account->status) ?>
                </span>
            </p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> All Accounts', ['index'], ['class' => 'btn btn-ghost']) ?>
            <?php if ($account->status === StudentFeeAccount::STATUS_ACTIVE): ?>
                <?= Html::a('<i class="fa-brands fa-whatsapp me-1" aria-hidden="true"></i> Queue Reminder', ['/fees/default/queue-reminder', 'account_id' => $account->id], [
                    'class' => 'btn btn-ghost',
                    'data-method' => 'post',
                    'data-params' => ['channel' => FeeNotification::CHANNEL_WHATSAPP],
                ]) ?>
                <?= Html::a('<i class="fa-solid fa-hand-holding-dollar me-1" aria-hidden="true"></i> Collect Payment', ['/fees/payment/collect', 'account_id' => $account->id], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Ledger Formula Summary Strip -->
    <div class="fx-strip">
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Active Demands</div>
            <div class="fx-kpi-val"><?= $fmt($totals['active_demand']) ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Approved Concessions</div>
            <div class="fx-kpi-val" style="color:var(--fx-warn-ink)"><?= $fmt($totals['approved_adjustments']) ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Net Payable</div>
            <div class="fx-kpi-val"><?= $fmt($totals['net_payable']) ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Net Allocated Paid</div>
            <div class="fx-kpi-val" style="color:var(--fx-ok-ink)"><?= $fmt($totals['net_allocated']) ?></div>
        </div>
        <div class="fx-card fx-kpi is-accent">
            <div class="fx-kpi-label">Outstanding Due</div>
            <div class="fx-kpi-val" style="color:var(--fx-brand)"><?= $fmt($totals['outstanding']) ?></div>
        </div>
        <div class="fx-card fx-kpi is-info">
            <div class="fx-kpi-label">Advance / Unapplied</div>
            <div class="fx-kpi-val" style="color:var(--fx-info-ink)"><?= $fmt($totals['advance_credit']) ?></div>
        </div>
    </div>

    <!-- 1. STUDENT FEE DEMANDS TABLE -->
    <div class="fx-card fx-table-card">
        <div class="fx-card-head">
            <h2>1. Fee Demands &amp; Installment Schedule</h2>
            <div>
                <?= Html::beginForm(['generate-account-month', 'id' => $account->id], 'post', ['class' => 'd-flex gap-2 align-items-center']) ?>
                    <?= Html::input('month', 'year_month', date('Y-m'), ['class' => 'form-control form-control-sm fx-w-month', 'aria-label' => 'Billing month']) ?>
                    <?= Html::submitButton('+ Bill Month', ['class' => 'btn btn-sm btn-ghost text-nowrap']) ?>
                <?= Html::endForm() ?>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle fx-table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Particulars / Head</th>
                        <th>Due Date</th>
                        <th class="text-end">Original</th>
                        <th class="text-end">Approved Adj.</th>
                        <th class="text-end">Net Payable</th>
                        <th class="text-end">Net Paid</th>
                        <th class="text-end">Outstanding</th>
                        <th>State</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ledger['demands'] as $dId => $dState): ?>
                        <?php
                        /** @var StudentFeeDemand $d */
                        $d = $dState['demand'];
                        [$dTone, $dIcon] = $demandPill((string) $dState['settlement_state']);
                        ?>
                        <tr class="<?= $d->status === StudentFeeDemand::STATUS_CANCELLED ? 'opacity-50' : '' ?>">
                            <td class="fx-mono"><?= Html::encode($d->demand_reference) ?></td>
                            <td>
                                <div class="fw-semibold"><?= Html::encode($d->demand_name) ?></div>
                                <div class="small text-muted"><?= Html::encode($d->feeHead ? $d->feeHead->fee_head_name : '') ?></div>
                            </td>
                            <td class="small text-muted"><?= Html::encode($d->due_date) ?></td>
                            <td class="text-end"><?= $fmt($d->demand_amount) ?></td>
                            <td class="text-end" style="color:var(--fx-warn-ink)"><?= $fmt($dState['approved_adjustments']) ?></td>
                            <td class="text-end fw-semibold"><?= $fmt($dState['net_payable']) ?></td>
                            <td class="text-end" style="color:var(--fx-ok-ink)"><?= $fmt($dState['net_allocated']) ?></td>
                            <td class="text-end fw-bold"><?= $fmt($dState['outstanding']) ?></td>
                            <td>
                                <span class="fx-pill fx-tone-<?= $dTone ?>">
                                    <i class="fa-solid <?= $dIcon ?>" aria-hidden="true"></i><?= Html::encode($dState['settlement_state']) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <?php if ($d->status === StudentFeeDemand::STATUS_ACTIVE && $dState['net_allocated'] <= 0.009): ?>
                                    <?= Html::a('Cancel', ['cancel-demand', 'id' => $d->id], [
                                        'class' => 'btn btn-sm btn-ghost text-danger',
                                        'data-method' => 'post',
                                        'data-confirm' => 'Cancel this unpaid demand?',
                                    ]) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($ledger['demands'])): ?>
                        <tr><td colspan="10" class="fx-empty">No fee demands recorded on this account.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- QUICK FORMS: ADD CUSTOM DEMAND + APPLY SCHOLARSHIP / CONCESSION -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="fx-card h-100">
                <div class="fx-card-head">
                    <h2><i class="fa-solid fa-plus me-1" style="color:var(--fx-brand)" aria-hidden="true"></i> Add Ad-hoc / Custom Demand</h2>
                </div>
                <div class="fx-form-body">
                    <?php $fd = ActiveForm::begin(['action' => ['add-demand', 'account_id' => $account->id]]); ?>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <?= $fd->field($newDemand, 'fee_head_id')->dropDownList($lists['fee_head'], ['prompt' => 'Select Head', 'class' => 'form-select form-select-sm'])->label('Fee Head', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $fd->field($newDemand, 'demand_reference')->textInput(['placeholder' => 'e.g. EXM-2026-T1', 'class' => 'form-control form-control-sm'])->label('Reference Code', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $fd->field($newDemand, 'demand_name')->textInput(['placeholder' => 'e.g. Test Series Fee', 'class' => 'form-control form-control-sm'])->label('Demand Title', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-3">
                            <?= $fd->field($newDemand, 'demand_amount')->input('number', ['step' => '0.01', 'min' => '0', 'class' => 'form-control form-control-sm'])->label('Amount (₹)', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-3">
                            <?= $fd->field($newDemand, 'due_date')->input('date', ['class' => 'form-control form-control-sm'])->label('Due Date', ['class' => 'form-label']) ?>
                        </div>
                    </div>
                    <div class="mt-2">
                        <?= Html::submitButton('Add Demand', ['class' => 'btn btn-sm btn-primary']) ?>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="fx-card h-100">
                <div class="fx-card-head">
                    <h2><i class="fa-solid fa-percent me-1" style="color:var(--fx-warn)" aria-hidden="true"></i> Apply Discount / Scholarship / Correction</h2>
                </div>
                <div class="fx-form-body">
                    <?php $fa = ActiveForm::begin(['action' => ['/fees/payment/adjustment-create']]); ?>
                    <div class="row g-2">
                        <div class="col-md-7">
                            <?= $fa->field($newAdjustment, 'demand_id')->dropDownList($activeDemandOptions, ['prompt' => 'Select Target Demand', 'class' => 'form-select form-select-sm'])->label('Demand', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-5">
                            <?= $fa->field($newAdjustment, 'adjustment_type')->dropDownList(FeeAdjustment::typeOptions(), ['class' => 'form-select form-select-sm'])->label('Type', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-4">
                            <?= $fa->field($newAdjustment, 'amount')->input('number', ['step' => '0.01', 'placeholder' => 'e.g. -2000', 'class' => 'form-control form-control-sm'])->label('Amount (₹)', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-8">
                            <?= $fa->field($newAdjustment, 'reason')->textInput(['placeholder' => 'Merit scholarship / sibling discount', 'class' => 'form-control form-control-sm'])->label('Reason', ['class' => 'form-label']) ?>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <?php if ($canApproveConcession): ?>
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" name="approve_immediately" value="1" id="chk-adj-approve" checked>
                                <label class="form-check-label small" for="chk-adj-approve">Approve immediately</label>
                            </div>
                        <?php else: ?>
                            <span class="small text-muted">Submits as PENDING for manager approval</span>
                        <?php endif; ?>
                        <?= Html::submitButton('Record Adjustment', ['class' => 'btn btn-sm btn-ghost']) ?>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. PAYMENTS & RECEIPTS TABLE -->
    <div class="fx-card fx-table-card">
        <div class="fx-card-head">
            <h2>2. Payments, Receipts &amp; Unapplied Credits</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle fx-table">
                <thead>
                    <tr>
                        <th>Receipt No.</th>
                        <th>Date</th>
                        <th>Mode / Ref</th>
                        <th>Status</th>
                        <th class="text-end">Amount Paid</th>
                        <th class="text-end">Allocated</th>
                        <th class="text-end">Refunded</th>
                        <th class="text-end">Advance Credit</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ledger['payments'] as $pId => $pState): ?>
                        <?php
                        /** @var FeePayment $p */
                        $p = $pState['payment'];
                        [$pTone, $pIcon] = $paymentPill((string) $p->payment_status);
                        ?>
                        <tr>
                            <td class="fx-mono"><?= Html::encode($p->receipt_no ?: 'Pending') ?></td>
                            <td class="small text-muted"><?= Html::encode($p->payment_date) ?></td>
                            <td>
                                <span class="fx-pill fx-tone-neutral"><?= Html::encode($p->payment_mode) ?></span>
                                <?php if ($p->transaction_reference): ?>
                                    <div class="small text-muted fx-mono mt-1"><?= Html::encode($p->transaction_reference) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="fx-pill fx-tone-<?= $pTone ?>">
                                    <i class="fa-solid <?= $pIcon ?>" aria-hidden="true"></i><?= Html::encode($p->payment_status) ?>
                                </span>
                            </td>
                            <td class="text-end fw-bold"><?= $fmt($p->amount_paid) ?></td>
                            <td class="text-end" style="color:var(--fx-ok-ink)"><?= $fmt($pState['net_allocated']) ?></td>
                            <td class="text-end" style="color:var(--fx-bad-ink)"><?= $fmt($pState['completed_refunds']) ?></td>
                            <td class="text-end fw-semibold" style="color:var(--fx-info-ink)"><?= $fmt($pState['unallocated_credit']) ?></td>
                            <td class="text-end text-nowrap">
                                <?php if ($p->payment_status === FeePayment::STATUS_SUCCESS): ?>
                                    <?= Html::a('Receipt', ['/fees/payment/receipt', 'id' => $p->id], ['class' => 'btn btn-sm btn-ghost']) ?>
                                    <?php if ($pState['unallocated_credit'] > 0.009): ?>
                                        <?= Html::a('Allocate Credit', ['/fees/payment/allocate', 'id' => $p->id], ['class' => 'btn btn-sm btn-ghost ms-1']) ?>
                                    <?php endif; ?>
                                    <?php if (($pState['refundable_advance'] ?? 0) > 0.009): ?>
                                        <?= Html::a('Refund Extra', ['/fees/payment/refund-create', 'payment_id' => $p->id, 'mode' => 'excess'], ['class' => 'btn btn-sm btn-ghost ms-1']) ?>
                                    <?php elseif ($pState['remaining_refundable'] > 0.009): ?>
                                        <?= Html::a('Refund', ['/fees/payment/refund-create', 'payment_id' => $p->id], ['class' => 'btn btn-sm btn-ghost ms-1']) ?>
                                    <?php endif; ?>
                                    <?php if ($pState['completed_refunds'] <= 0.009): ?>
                                        <?= Html::a('Reverse', ['/fees/payment/reverse', 'id' => $p->id], [
                                            'class' => 'btn btn-sm btn-ghost text-danger ms-1',
                                            'data-method' => 'post',
                                            'data-confirm' => 'Reverse this payment? Confirmed allocations will become due again.',
                                        ]) ?>
                                    <?php endif; ?>
                                <?php elseif ($p->payment_status === FeePayment::STATUS_PENDING): ?>
                                    <?= Html::a('Confirm & Issue Receipt', ['/fees/payment/confirm', 'id' => $p->id], [
                                        'class' => 'btn btn-sm btn-primary',
                                        'data-method' => 'post',
                                    ]) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($ledger['payments'])): ?>
                        <tr><td colspan="9" class="fx-empty">No payments recorded yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. ADJUSTMENTS & REFUNDS HISTORY -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="fx-card fx-table-card mb-0">
                <div class="fx-card-head">
                    <h2>3. Concessions &amp; Adjustments History</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle fx-table">
                        <thead>
                            <tr>
                                <th>Demand</th>
                                <th>Type / Reason</th>
                                <th class="text-end">Amount</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($adjustments as $adj): ?>
                                <?php [$aTone, $aIcon] = $approvalPill((string) $adj->approval_status); ?>
                                <tr>
                                    <td class="fx-mono"><?= Html::encode($adj->demand ? $adj->demand->demand_reference : '-') ?></td>
                                    <td>
                                        <div class="fw-semibold small"><?= Html::encode($adj->adjustment_type) ?></div>
                                        <div class="small text-muted"><?= Html::encode($adj->reason) ?></div>
                                    </td>
                                    <td class="text-end fw-bold"><?= $fmt($adj->amount) ?></td>
                                    <td>
                                        <span class="fx-pill fx-tone-<?= $aTone ?>">
                                            <i class="fa-solid <?= $aIcon ?>" aria-hidden="true"></i><?= Html::encode($adj->approval_status) ?>
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <?php if ($canApproveConcession && $adj->approval_status === FeeAdjustment::STATUS_PENDING): ?>
                                            <?= Html::a('Approve', ['/fees/payment/adjustment-approve', 'id' => $adj->id], ['class' => 'btn btn-sm btn-primary', 'data-method' => 'post']) ?>
                                            <?= Html::a('Reject', ['/fees/payment/adjustment-reject', 'id' => $adj->id], ['class' => 'btn btn-sm btn-ghost text-danger ms-1', 'data-method' => 'post']) ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($adjustments)): ?>
                                <tr><td colspan="5" class="fx-empty">No adjustments recorded.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="fx-card fx-table-card mb-0">
                <div class="fx-card-head">
                    <h2>4. Refunds History</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle fx-table">
                        <thead>
                            <tr>
                                <th>Refund Ref</th>
                                <th>Receipt</th>
                                <th class="text-end">Amount</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($refunds as $rfd): ?>
                                <?php [$rTone, $rIcon] = $approvalPill((string) $rfd->refund_status); ?>
                                <tr>
                                    <td class="fx-mono"><?= Html::encode($rfd->refund_reference) ?></td>
                                    <td class="small"><?= Html::encode($rfd->payment ? ($rfd->payment->receipt_no ?: '#' . $rfd->payment_id) : '-') ?></td>
                                    <td class="text-end fw-bold" style="color:var(--fx-bad-ink)"><?= $fmt($rfd->refund_amount) ?></td>
                                    <td>
                                        <span class="fx-pill fx-tone-<?= $rTone ?>">
                                            <i class="fa-solid <?= $rIcon ?>" aria-hidden="true"></i><?= Html::encode($rfd->refund_status) ?>
                                        </span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <?php if ($canApproveRefund && in_array($rfd->refund_status, ['PENDING', 'APPROVED'], true)): ?>
                                            <?= Html::a('Complete', ['/fees/payment/refund-status', 'id' => $rfd->id, 'status' => 'COMPLETED'], ['class' => 'btn btn-sm btn-primary', 'data-method' => 'post']) ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($refunds)): ?>
                                <tr><td colspan="5" class="fx-empty">No refunds recorded.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
