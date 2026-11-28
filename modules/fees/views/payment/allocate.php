<?php

use app\modules\fees\models\FeePayment;
use app\modules\fees\models\StudentFeeDemand;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var FeePayment $payment */
/** @var array|null $paymentInfo */
/** @var array $ledger */

$this->title = 'Allocate Advance Credit — ' . ($payment->receipt_no ?: ('Payment #' . $payment->id));
$this->params['breadcrumbs'][] = ['label' => 'Payments & Receipts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
$available = $paymentInfo ? $paymentInfo['unallocated_credit'] : 0.0;
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0"><?= Html::encode($this->title) ?></h5>
        <span class="badge bg-info-subtle text-info-emphasis fs-6 px-3 py-2">
            Available Advance Credit: <?= $fmt($available) ?>
        </span>
    </div>
    <div class="card-body p-4">
        <?= Html::beginForm(['allocate', 'id' => $payment->id], 'post') ?>
            <div class="d-flex gap-4 mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="allocation_mode" value="AUTO" id="al-auto" checked>
                    <label class="form-check-label fw-semibold" for="al-auto">Auto-Allocate FIFO by Due Date</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="allocation_mode" value="MANUAL" id="al-manual">
                    <label class="form-check-label fw-semibold" for="al-manual">Manual Allocation Below</label>
                </div>
            </div>

            <div class="table-responsive mb-3">
                <table class="table table-sm align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Reference</th>
                            <th>Demand</th>
                            <th>Due Date</th>
                            <th class="text-end">Outstanding</th>
                            <th class="text-end" style="width: 180px;">Apply Credit (₹)</th>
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
                                <td><?= Html::encode($d->demand_name) ?></td>
                                <td class="small"><?= Html::encode($d->due_date) ?></td>
                                <td class="text-end fw-bold text-primary"><?= $fmt($dState['outstanding']) ?></td>
                                <td>
                                    <input type="number" step="0.01" min="0" max="<?= number_format($dState['outstanding'], 2, '.', '') ?>"
                                           name="allocations[<?= (int) $dId ?>]" class="form-control form-control-sm text-end" placeholder="0.00">
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <?= Html::a('Cancel', ['/fees/account/view', 'id' => $payment->student_fee_account_id], ['class' => 'btn btn-outline-secondary']) ?>
                <?= Html::submitButton('Apply Credit', ['class' => 'btn btn-primary']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>
