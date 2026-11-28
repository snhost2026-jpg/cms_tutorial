<?php

use app\modules\fees\models\FeePayment;
use app\modules\fees\models\StudentFeeAccount;
use app\modules\fees\models\StudentFeeDemand;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var FeePayment $payment */
/** @var StudentFeeAccount|null $account */
/** @var array|null $ledger */
/** @var array $accountOptions */
/** @var string $allocationMode */
/** @var array $manualAllocations */

$this->title = 'Collect Student Fee';
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['/fees/default/index']];
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<!-- Step 1: Select Student Fee Account -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <?= Html::beginForm(['collect'], 'get', ['class' => 'row g-3 align-items-end']) ?>
            <div class="col-md-9">
                <label class="form-label fw-semibold">Select Student Fee Account</label>
                <?= Html::dropDownList('account_id', $account ? $account->id : null, $accountOptions, [
                    'class' => 'form-select',
                    'prompt' => '— Choose Student Fee Account —',
                    'required' => true,
                ]) ?>
            </div>
            <div class="col-md-3">
                <?= Html::submitButton('Load Student Dues', ['class' => 'btn btn-outline-primary w-100']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>

<?php if ($account && $ledger): ?>
    <?php $t = $ledger['totals']; ?>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="small text-muted">Student &amp; Course</div>
                <div class="fw-bold"><?= Html::encode($account->getStudentDisplayName()) ?></div>
                <div class="small text-muted"><?= Html::encode($account->course ? $account->course->name : '-') ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-primary">
                <div class="small text-muted">Total Outstanding Payable</div>
                <div class="fs-4 fw-bold text-primary"><?= $fmt($t['outstanding']) ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-4 border-info">
                <div class="small text-muted">Existing Advance Credit</div>
                <div class="fs-4 fw-bold text-info-emphasis"><?= $fmt($t['advance_credit']) ?></div>
            </div>
        </div>
    </div>

    <?php $form = ActiveForm::begin(['action' => ['collect', 'account_id' => $account->id]]); ?>
    <?= Html::activeHiddenInput($payment, 'student_fee_account_id') ?>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-bottom py-3 px-4">
            <h5 class="fw-bold mb-0">Payment &amp; Receipt Details</h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-3">
                    <?= $form->field($payment, 'amount_paid')->input('number', ['step' => '0.01', 'min' => '0.01', 'class' => 'form-control fw-bold']) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($payment, 'payment_mode')->dropDownList(FeePayment::modeOptions(), ['class' => 'form-select']) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($payment, 'payment_status')->dropDownList([
                        FeePayment::STATUS_SUCCESS => 'Confirmed (Issue Receipt Now)',
                        FeePayment::STATUS_PENDING => 'Pending Verification (Cheque/Online)',
                    ], ['class' => 'form-select']) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($payment, 'payment_date')->input('datetime-local') ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($payment, 'transaction_reference')->textInput(['placeholder' => 'UTR / Cheque No. / UPI Ref']) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($payment, 'payment_gateway')->textInput(['placeholder' => 'Optional e.g. Razorpay']) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($payment, 'gateway_payment_id')->textInput(['placeholder' => 'Optional Gateway Txn ID']) ?>
                </div>
                <div class="col-12">
                    <?= $form->field($payment, 'remarks')->textInput(['placeholder' => 'Optional collection note']) ?>
                </div>
            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h6 class="fw-bold mb-0">Demand Allocation Method</h6>
                <div class="d-flex gap-3">
                    <div class="form-check">
                        <input class="form-check-input alloc-mode-radio" type="radio" name="allocation_mode" id="mode-auto" value="AUTO" <?= $allocationMode === 'AUTO' ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="mode-auto">Auto-Allocate (FIFO by Due Date)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input alloc-mode-radio" type="radio" name="allocation_mode" id="mode-manual" value="MANUAL" <?= $allocationMode === 'MANUAL' ? 'checked' : '' ?>>
                        <label class="form-check-label fw-semibold" for="mode-manual">Manual Allocation per Demand</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input alloc-mode-radio" type="radio" name="allocation_mode" id="mode-none" value="NONE" <?= $allocationMode === 'NONE' ? 'checked' : '' ?>>
                        <label class="form-check-label" for="mode-none">Hold as Unapplied Advance</label>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Reference</th>
                            <th>Fee Demand</th>
                            <th>Due Date</th>
                            <th class="text-end">Net Payable</th>
                            <th class="text-end">Already Paid</th>
                            <th class="text-end">Outstanding</th>
                            <th class="text-end" style="width: 180px;">Allocate Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ledger['demands'] as $dId => $dState): ?>
                            <?php
                            /** @var StudentFeeDemand $d */
                            $d = $dState['demand'];
                            if ($d->status !== StudentFeeDemand::STATUS_ACTIVE || $dState['outstanding'] <= 0.009) {
                                continue;
                            }
                            ?>
                            <tr>
                                <td class="font-monospace small"><?= Html::encode($d->demand_reference) ?></td>
                                <td class="fw-semibold"><?= Html::encode($d->demand_name) ?></td>
                                <td class="small"><?= Html::encode($d->due_date) ?></td>
                                <td class="text-end"><?= $fmt($dState['net_payable']) ?></td>
                                <td class="text-end text-success"><?= $fmt($dState['net_allocated']) ?></td>
                                <td class="text-end fw-bold text-primary"><?= $fmt($dState['outstanding']) ?></td>
                                <td>
                                    <?= Html::input('number', "allocations[{$dId}]", $manualAllocations[$dId] ?? '', [
                                        'class' => 'form-control form-control-sm text-end manual-alloc-input',
                                        'step' => '0.01',
                                        'min' => '0',
                                        'max' => number_format($dState['outstanding'], 2, '.', ''),
                                        'placeholder' => 'Auto FIFO',
                                        'disabled' => $allocationMode !== 'MANUAL',
                                    ]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white border-top p-3 px-4 d-flex justify-content-end gap-2">
            <?= Html::a('Back to Ledger', ['/fees/account/view', 'id' => $account->id], ['class' => 'btn btn-outline-secondary']) ?>
            <?= Html::submitButton('<i class="fa-solid fa-check-double me-1"></i> Record Payment & Issue Receipt', ['class' => 'btn btn-success px-4']) ?>
        </div>
    </div>
    <?php ActiveForm::end(); ?>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const radios = document.querySelectorAll('.alloc-mode-radio');
        const inputs = document.querySelectorAll('.manual-alloc-input');
        function syncAllocInputs() {
            const manual = document.getElementById('mode-manual').checked;
            inputs.forEach(function (inp) {
                inp.disabled = !manual;
                if (!manual) inp.value = '';
            });
        }
        radios.forEach(function (r) { r.addEventListener('change', syncAllocInputs); });
    });
    </script>
<?php endif; ?>
