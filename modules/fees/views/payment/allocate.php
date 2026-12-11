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

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-card-body { padding: 1.25rem; }
.fx-pill-credit { display: inline-flex; align-items: center; gap: .4rem; padding: .45rem .9rem; border-radius: 999px; background: var(--fx-info-soft); color: var(--fx-info-ink); font-size: .875rem; font-weight: 700; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .65rem .85rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .75rem .85rem; border-bottom: 1px solid var(--fx-line); font-size: .85rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; font-weight: 600; }
.fx-col-alloc { width: 180px; }
.fx-actions-bar { display: flex; justify-content: flex-end; gap: .5rem; margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px solid var(--fx-line); }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Credit Allocation</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Apply unallocated advance credit to active outstanding fee demands.</p>
        </div>
        <div>
            <span class="fx-pill-credit">
                <i class="fa-solid fa-wallet" aria-hidden="true"></i>
                Available Advance Credit: <?= $fmt($available) ?>
            </span>
        </div>
    </div>

    <div class="fx-card">
        <div class="fx-card-body">
            <?= Html::beginForm(['allocate', 'id' => $payment->id], 'post') ?>
                <div class="d-flex flex-wrap gap-4 mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="allocation_mode" value="AUTO" id="al-auto" checked>
                        <label class="form-check-label fw-semibold" for="al-auto">Auto-Allocate FIFO by Due Date</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="allocation_mode" value="MANUAL" id="al-manual">
                        <label class="form-check-label fw-semibold" for="al-manual">Manual Allocation Below</label>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle fx-table">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Demand</th>
                                <th>Due Date</th>
                                <th class="text-end">Outstanding</th>
                                <th class="text-end fx-col-alloc">Apply Credit (₹)</th>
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
                                    <td class="text-end fw-bold"><?= $fmt($dState['outstanding']) ?></td>
                                    <td>
                                        <input type="number" step="0.01" min="0" max="<?= number_format($dState['outstanding'], 2, '.', '') ?>"
                                               name="allocations[<?= (int) $dId ?>]" class="form-control form-control-sm text-end" placeholder="0.00">
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="fx-actions-bar">
                    <?= Html::a('Cancel', ['/fees/account/view', 'id' => $payment->student_fee_account_id], ['class' => 'btn btn-ghost']) ?>
                    <?= Html::submitButton('Apply Credit', ['class' => 'btn btn-primary']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>
