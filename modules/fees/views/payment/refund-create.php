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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); }
.fx-card-body { padding: 1.5rem; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .35rem .75rem; border-radius: 999px; font-size: .8rem; font-weight: 600; }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .65rem .85rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .75rem .85rem; border-bottom: 1px solid var(--fx-line); font-size: .85rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; font-weight: 600; }
.fx-col-alloc { width: 190px; }
.fx-actions-bar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 1rem; margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--fx-line); }
.fx .form-label { font-size: .82rem; font-weight: 600; color: var(--fx-ink); }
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

    <div class="fx-card">
        <div class="fx-card-body">
            <?php $form = ActiveForm::begin(); ?>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <?= $form->field($refund, 'refund_reference')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($refund, 'refund_amount')->input('number', ['step' => '0.01', 'min' => '0.01', 'max' => number_format($maxRefundable, 2, '.', '')]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($refund, 'refund_mode')->dropDownList(FeeRefund::modeOptions(), ['class' => 'form-select']) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($refund, 'reason')->textInput(['placeholder' => 'Course withdrawal / excess payment']) ?>
                </div>
            </div>

            <h2 class="h6 fw-bold mb-1">Refund Allocations (Which Original Fee Allocations Are Reversed)</h2>
            <p class="small text-muted mb-3">Specify how much of each original payment allocation is being returned. Completed refund allocations restore outstanding liability on active demands.</p>

            <div class="table-responsive" style="border:1px solid var(--fx-line);border-radius:12px;overflow:hidden;">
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

            <div class="fx-actions-bar">
                <?php if ($canApprove): ?>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="complete_immediately" value="1" id="chk-rfd-complete" checked>
                        <label class="form-check-label small fw-semibold" for="chk-rfd-complete">Approve &amp; mark COMPLETED immediately</label>
                    </div>
                <?php else: ?>
                    <span class="small text-muted">Refund will be submitted as PENDING for approval</span>
                <?php endif; ?>
                <div class="d-flex gap-2">
                    <?= Html::a('Cancel', ['/fees/account/view', 'id' => $payment->student_fee_account_id], ['class' => 'btn btn-ghost']) ?>
                    <?= Html::submitButton('Submit Refund', ['class' => 'btn btn-danger']) ?>
                </div>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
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
