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
    --fx-info: #0284c7; --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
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
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); }
.fx-filter { padding: 1.25rem; margin-bottom: 1.25rem; }
.fx-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-bottom: 1.25rem; }
.fx-kpi { padding: 1.1rem 1.25rem; }
.fx-kpi.is-brand { border-left: 3px solid var(--fx-brand); }
.fx-kpi.is-info { border-left: 3px solid var(--fx-info); }
.fx-kpi-label { color: var(--fx-muted); font-size: .78rem; font-weight: 600; }
.fx-kpi-val { margin-top: .3rem; font-size: 1.45rem; font-weight: 700; letter-spacing: -.02em; }
.fx-card-head { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
.fx-card-body { padding: 1.25rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .65rem .85rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .75rem .85rem; border-bottom: 1px solid var(--fx-line); font-size: .85rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; font-weight: 600; }
.fx-col-alloc { width: 180px; }
.fx-card-foot { position: sticky; bottom: 0; z-index: 10; background: #fff; padding: 1rem 1.25rem; border-top: 1px solid var(--fx-line); display: flex; justify-content: flex-end; gap: .5rem; }
.fx .form-label { font-size: .82rem; font-weight: 600; color: var(--fx-ink); }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Collect</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Record fee payments, allocate amounts to pending demands, and issue official receipts.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-list me-1" aria-hidden="true"></i> All Receipts', ['index'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <!-- Step 1: Select Student Fee Account -->
    <div class="fx-card fx-filter">
        <?= Html::beginForm(['collect'], 'get', ['class' => 'row g-3 align-items-end']) ?>
            <div class="col-md-9">
                <label class="form-label" for="collect-account-select">Select Student Fee Account</label>
                <?= Html::dropDownList('account_id', $account ? $account->id : null, $accountOptions, [
                    'class' => 'form-select',
                    'prompt' => '— Choose Student Fee Account —',
                    'required' => true,
                    'id' => 'collect-account-select',
                ]) ?>
            </div>
            <div class="col-md-3">
                <?= Html::submitButton('Load Student Dues', ['class' => 'btn btn-ghost w-100']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>

    <?php if ($account && $ledger): ?>
        <?php $t = $ledger['totals']; ?>
        <div class="fx-kpis">
            <div class="fx-card fx-kpi">
                <div class="fx-kpi-label">Student &amp; Course</div>
                <div class="fw-bold mt-1"><?= Html::encode($account->getStudentDisplayName()) ?></div>
                <div class="small text-muted"><?= Html::encode($account->course ? $account->course->name : '-') ?></div>
            </div>
            <div class="fx-card fx-kpi is-brand">
                <div class="fx-kpi-label">Total Outstanding Payable</div>
                <div class="fx-kpi-val" style="color:var(--fx-brand)"><?= $fmt($t['outstanding']) ?></div>
            </div>
            <div class="fx-card fx-kpi is-info">
                <div class="fx-kpi-label">Existing Advance Credit</div>
                <div class="fx-kpi-val" style="color:var(--fx-info-ink)"><?= $fmt($t['advance_credit']) ?></div>
            </div>
        </div>

        <?php $form = ActiveForm::begin(['action' => ['collect', 'account_id' => $account->id]]); ?>
        <?= Html::activeHiddenInput($payment, 'student_fee_account_id') ?>

        <div class="fx-card mb-4">
            <div class="fx-card-head">
                <h2>Payment &amp; Receipt Details</h2>
            </div>
            <div class="fx-card-body">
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

                <hr class="my-4" style="border-color:var(--fx-line);opacity:1">

                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h3 class="h6 fw-bold mb-0">Demand Allocation Method</h3>
                    <div class="d-flex flex-wrap gap-3">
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
                    <table class="table table-hover align-middle fx-table">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Fee Demand</th>
                                <th>Due Date</th>
                                <th class="text-end">Net Payable</th>
                                <th class="text-end">Already Paid</th>
                                <th class="text-end">Outstanding</th>
                                <th class="text-end fx-col-alloc">Allocate Amount (₹)</th>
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
                                    <td class="fx-mono"><?= Html::encode($d->demand_reference) ?></td>
                                    <td class="fw-semibold"><?= Html::encode($d->demand_name) ?></td>
                                    <td class="small text-muted"><?= Html::encode($d->due_date) ?></td>
                                    <td class="text-end"><?= $fmt($dState['net_payable']) ?></td>
                                    <td class="text-end" style="color:var(--fx-ok-ink)"><?= $fmt($dState['net_allocated']) ?></td>
                                    <td class="text-end fw-bold"><?= $fmt($dState['outstanding']) ?></td>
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
            <div class="fx-card-foot">
                <?= Html::a('Back to Ledger', ['/fees/account/view', 'id' => $account->id], ['class' => 'btn btn-ghost']) ?>
                <?= Html::submitButton('<i class="fa-solid fa-check-double me-1" aria-hidden="true"></i> Record Payment & Issue Receipt', ['class' => 'btn btn-primary']) ?>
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
</div>
