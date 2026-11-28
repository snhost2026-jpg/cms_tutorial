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

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="fw-bold mb-0"><?= Html::encode($this->title) ?></h5>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?php if ($refundableAdvance > 0.009): ?>
                <span class="badge bg-info-subtle text-info-emphasis border px-3 py-2">
                    Extra / Unapplied Advance: <?= $fmt($refundableAdvance) ?>
                </span>
                <button type="button" class="btn btn-sm btn-info text-white" id="btn-preset-excess"
                        data-excess="<?= number_format($refundableAdvance, 2, '.', '') ?>">
                    Refund Extra Only (<?= $fmt($refundableAdvance) ?>)
                </button>
            <?php endif; ?>
            <span class="badge bg-warning-subtle text-warning-emphasis px-3 py-2">
                Max Refundable: <?= $fmt($maxRefundable) ?>
            </span>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-preset-full"
                    data-full="<?= number_format($maxRefundable, 2, '.', '') ?>">
                Full Payment Refund
            </button>
        </div>
    </div>
    <div class="card-body p-4">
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

        <h6 class="fw-bold mb-2">Refund Allocations (Which Original Fee Allocations Are Reversed)</h6>
        <p class="small text-muted">Specify how much of each original payment allocation is being returned. Completed refund allocations restore outstanding liability on active demands.</p>

        <div class="table-responsive mb-3">
            <table class="table table-sm align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Demand Reference</th>
                        <th>Demand Particulars</th>
                        <th class="text-end">Original Allocated</th>
                        <th class="text-end">Remaining Refundable</th>
                        <th class="text-end" style="width: 190px;">Reverse Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($paymentInfo['allocations'] ?? []) as $allocId => $aInfo): ?>
                        <?php
                        /** @var app\modules\fees\models\FeePaymentAllocation $alloc */
                        $alloc = $aInfo['allocation'];
                        ?>
                        <tr>
                            <td class="font-monospace small"><?= Html::encode($alloc->demand ? $alloc->demand->demand_reference : '-') ?></td>
                            <td><?= Html::encode($alloc->demand ? $alloc->demand->demand_name : '-') ?></td>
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

        <div class="d-flex justify-content-between align-items-center mt-4">
            <?php if ($canApprove): ?>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="complete_immediately" value="1" id="chk-rfd-complete" checked>
                    <label class="form-check-label small fw-semibold" for="chk-rfd-complete">Approve &amp; mark COMPLETED immediately</label>
                </div>
            <?php else: ?>
                <span class="small text-muted">Refund will be submitted as PENDING for approval</span>
            <?php endif; ?>
            <div class="d-flex gap-2">
                <?= Html::a('Cancel', ['/fees/account/view', 'id' => $payment->student_fee_account_id], ['class' => 'btn btn-outline-secondary']) ?>
                <?= Html::submitButton('Submit Refund', ['class' => 'btn btn-danger px-4']) ?>
            </div>
        </div>
        <?php ActiveForm::end(); ?>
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
