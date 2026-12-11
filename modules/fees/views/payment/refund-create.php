<?php

use app\modules\fees\models\FeePayment;
use app\modules\fees\models\FeeRefund;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var FeePayment $payment */
/** @var array|null $paymentInfo */
/** @var FeeRefund $refund */
/** @var array $allocInputs */
/** @var bool $canApprove */

$this->title = 'Initiate Refund — Receipt ' . ($payment->receipt_no ?: '#' . $payment->id);
$this->params['breadcrumbs'][] = ['label' => 'Refunds', 'url' => ['refunds']];
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
$maxRefundable = $paymentInfo ? $paymentInfo['remaining_refundable'] : 0.0;
$refundableAdvance = $paymentInfo ? ($paymentInfo['refundable_advance'] ?? 0.0) : 0.0;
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
    --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    --fx-bad: #e11d48;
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
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-actions { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; }
.fx-split-sec { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.25rem; margin-bottom: 1.75rem; align-items: start; }
@media (min-width: 992px) { .fx-split-sec { grid-template-columns: minmax(220px, 32%) minmax(0, 1fr); gap: 2rem; } }
.fx-split-aside { position: sticky; top: 1.25rem; }
.fx-split-aside h2 { font-size: 1rem; font-weight: 700; margin: 0 0 .35rem; color: var(--fx-ink); display: flex; align-items: center; gap: .45rem; }
.fx-split-aside h2 i { color: var(--fx-brand); }
.fx-split-aside p { font-size: .84rem; color: var(--fx-muted); margin: 0; line-height: 1.5; }
.fx-split-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); padding: 1.5rem; }
.fx-split-card .form-label { font-size: .78rem; font-weight: 600; color: var(--fx-ink); margin-bottom: .35rem; }
.fx-split-card .form-control, .fx-split-card .form-select { border: 1px solid var(--fx-line); border-radius: 12px; font-size: .88rem; padding: .52rem .8rem; }
.fx-split-card .form-control:focus, .fx-split-card .form-select:focus { border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft); }
.fx-sticky-bar { position: sticky; bottom: 1rem; z-index: 20; display: flex; justify-content: space-between; align-items: center; gap: .75rem; flex-wrap: wrap; padding: .9rem 1.25rem; background: rgba(255,255,255,.92); backdrop-filter: blur(8px); border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 8px 24px rgba(27,27,58,.08); }
.fx-tbl-wrap { border: 1px solid var(--fx-line); border-radius: 12px; overflow: hidden; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .75rem; border-radius: 999px; font-size: .8rem; font-weight: 600; }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .65rem .85rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .75rem .85rem; border-bottom: 1px solid var(--fx-line); font-size: .85rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; font-weight: 600; }
.fx-col-alloc { width: 190px; }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Refunds</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Specify refund amount and reverse allocations against original fee demands.</p>
        </div>
        <div class="fx-actions">
            <?php if ($refundableAdvance > 0.009): ?>
                <span class="fx-pill fx-tone-info">Extra / Unapplied Advance: <?= $fmt($refundableAdvance) ?></span>
                <button type="button" class="btn btn-sm btn-ghost" id="btn-preset-excess"
                        data-excess="<?= number_format($refundableAdvance, 2, '.', '') ?>">
                    Refund Extra Only (<?= $fmt($refundableAdvance) ?>)
                </button>
            <?php endif; ?>
            <span class="fx-pill fx-tone-warn">Max Refundable: <?= $fmt($maxRefundable) ?></span>
            <button type="button" class="btn btn-sm btn-ghost" id="btn-preset-full"
                    data-full="<?= number_format($maxRefundable, 2, '.', '') ?>">
                Full Payment Refund
            </button>
        </div>
    </div>

    <?php $form = ActiveForm::begin(); ?>
    <div class="fx-split-sec">
        <div class="fx-split-aside">
            <h2><i class="fa-solid fa-rotate-left" aria-hidden="true"></i>Refund Details</h2>
            <p>Set the refund reference, total amount, payout mode, and reason for reversal.</p>
        </div>
        <div class="fx-split-card">
            <div class="row g-3">
                <div class="col-md-6">
                    <?= $form->field($refund, 'refund_reference')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($refund, 'refund_amount')->input('number', ['step' => '0.01', 'min' => '0.01', 'max' => number_format($maxRefundable, 2, '.', '')]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($refund, 'refund_mode')->dropDownList(FeeRefund::modeOptions(), ['class' => 'form-select']) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($refund, 'reason')->textInput(['placeholder' => 'Course withdrawal / excess payment']) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="fx-split-sec">
        <div class="fx-split-aside">
            <h2><i class="fa-solid fa-table-list" aria-hidden="true"></i>Allocation Reversal</h2>
            <p>Specify how much of each original payment allocation is being returned. Completed reversals restore outstanding liability on active demands.</p>
        </div>
        <div class="fx-split-card">
            <div class="table-responsive fx-tbl-wrap">
                <table class="table table-hover align-middle fx-table">
                    <thead>
                        <tr>
                            <th>Demand Reference</th>
                            <th>Demand Particulars</th>
                            <th class="text-end">Original Allocated</th>
                            <th class="text-end">Remaining Refundable</th>
                            <th class="text-end fx-col-alloc">Reverse Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (($paymentInfo['allocations'] ?? []) as $allocId => $aInfo): ?>
                            <?php
                            /** @var app\modules\fees\models\FeePaymentAllocation $alloc */
                            $alloc = $aInfo['allocation'];
                            ?>
                            <tr>
                                <td class="fx-mono"><?= Html::encode($alloc->demand ? $alloc->demand->demand_reference : '-') ?></td>
                                <td class="fw-semibold"><?= Html::encode($alloc->demand ? $alloc->demand->demand_name : '-') ?></td>
                                <td class="text-end"><?= $fmt($aInfo['allocated_amount']) ?></td>
                                <td class="text-end fw-semibold"><?= $fmt($aInfo['remaining_refundable']) ?></td>
                                <td>
                                    <input type="number" step="0.01" min="0" max="<?= number_format($aInfo['remaining_refundable'], 2, '.', '') ?>"
                                           data-max-alloc="<?= number_format($aInfo['remaining_refundable'], 2, '.', '') ?>"
                                           name="refund_allocations[<?= (int) $allocId ?>]"
                                           value="<?= Html::encode($allocInputs[$allocId] ?? '0.00') ?>"
                                           class="form-control form-control-sm text-end refund-alloc-input">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($paymentInfo['allocations'])): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted small py-3">
                                    This payment has no demand allocations (100% unapplied advance credit). Enter the refund amount above and submit directly.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="fx-sticky-bar">
        <?php if ($canApprove): ?>
            <div class="form-check">
                <input type="checkbox" class="form-check-input" name="complete_immediately" value="1" id="chk-rfd-complete" checked>
                <label class="form-check-label small fw-semibold" for="chk-rfd-complete">Approve &amp; mark COMPLETED immediately</label>
            </div>
        <?php else: ?>
            <span class="small text-muted">Refund will be submitted as PENDING for approval</span>
        <?php endif; ?>
        <div class="d-flex gap-2 ms-auto">
            <?= Html::a('Cancel', ['/fees/account/view', 'id' => $payment->student_fee_account_id], ['class' => 'btn btn-ghost']) ?>
            <?= Html::submitButton('Submit Refund', ['class' => 'btn btn-danger']) ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const amtInput = document.getElementById('feerefund-refund_amount');
    const reasonInput = document.getElementById('feerefund-reason');
    const allocInputs = document.querySelectorAll('.refund-alloc-input');
    const btnExcess = document.getElementById('btn-preset-excess');
    const btnFull = document.getElementById('btn-preset-full');

    if (btnExcess) {
        btnExcess.addEventListener('click', function () {
            if (amtInput) amtInput.value = btnExcess.getAttribute('data-excess');
            if (reasonInput && !reasonInput.value) reasonInput.value = 'Refund of excess / unapplied advance payment';
            allocInputs.forEach(function (inp) { inp.value = '0.00'; });
        });
    }

    if (btnFull) {
        btnFull.addEventListener('click', function () {
            if (amtInput) amtInput.value = btnFull.getAttribute('data-full');
            allocInputs.forEach(function (inp) { inp.value = inp.getAttribute('data-max-alloc') || '0.00'; });
        });
    }
});
</script>
