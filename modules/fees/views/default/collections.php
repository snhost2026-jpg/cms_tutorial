<?php

use app\modules\fees\models\FeePayment;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var FeePayment[] $payments */
/** @var array<string, float> $byMode */
/** @var float $grossTotal */
/** @var float $refundedTotal */
/** @var float $netTotal */
/** @var array $filters */

$this->title = 'Fee Collection Report';
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);

$statusBadge = static function (string $status): array {
    switch ($status) {
        case FeePayment::STATUS_SUCCESS:
            return ['ok', 'fa-circle-check', 'Success'];
        case FeePayment::STATUS_PENDING:
            return ['info', 'fa-hourglass-half', 'Pending'];
        case FeePayment::STATUS_FAILED:
            return ['bad', 'fa-circle-xmark', 'Failed'];
        case FeePayment::STATUS_REVERSED:
            return ['neutral', 'fa-rotate-left', 'Reversed'];
        default:
            return ['neutral', 'fa-circle-dot', $status];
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
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .75rem; }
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
    --bs-btn-active-color: var(--fx-brand); --bs-btn-active-bg: var(--fx-brand-soft); --bs-btn-active-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; max-width: 46rem; color: var(--fx-muted); font-size: .925rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); }
.fx-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; margin-bottom: 1.25rem; }
.fx-kpi { padding: 1.25rem; }
.fx-kpi-top { display: flex; align-items: center; justify-content: space-between; gap: .75rem; }
.fx-kpi-label { color: var(--fx-muted); font-size: .8rem; font-weight: 600; }
.fx-kpi-icon { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 12px; font-size: .85rem; }
.fx-kpi-value { margin: .6rem 0 .2rem; font-size: 1.7rem; font-weight: 700; letter-spacing: -.02em; line-height: 1.1; }
.fx-kpi-value.is-bad { color: var(--fx-bad-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-tone-ok    { background: var(--fx-ok-soft);    color: var(--fx-ok-ink); }
.fx-tone-info  { background: var(--fx-info-soft);  color: var(--fx-info-ink); }
.fx-tone-warn  { background: var(--fx-warn-soft);  color: var(--fx-warn-ink); }
.fx-tone-bad   { background: var(--fx-bad-soft);   color: var(--fx-bad-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-modes { display: flex; flex-wrap: wrap; gap: .5rem; margin-bottom: 1.25rem; }
.fx-mode-chip { display: inline-flex; align-items: center; gap: .45rem; padding: .4rem .8rem; border: 1px solid var(--fx-line); border-radius: 999px; background: #fff; font-size: .8rem; color: var(--fx-muted); }
.fx-mode-chip strong { color: var(--fx-ink); }
.fx-filter { padding: 1.1rem 1.25rem; margin-bottom: 1.25rem; }
.fx-filter .form-label { color: var(--fx-muted); font-size: .75rem; font-weight: 600; margin-bottom: .3rem; }
.fx-table-card { overflow: hidden; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; font-weight: 600; }
.fx-link { color: var(--fx-ink); font-weight: 600; text-decoration: none; }
.fx-link:hover { color: var(--fx-brand); text-decoration: underline; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border: 1px solid var(--fx-line); border-radius: 999px; background: #faf9fd; color: var(--fx-ink); font-size: .75rem; font-weight: 600; white-space: nowrap; }
.fx-pill.is-status { border-color: transparent; }
.fx-table tbody td.fx-empty { padding: 2.5rem 1rem; text-align: center; color: var(--fx-muted); }
.fx-empty i { display: block; margin-bottom: .5rem; font-size: 1.5rem; color: var(--fx-brand-line); }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Reports</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Audit daily/monthly collections, payment mode breakdown, and net realized revenue.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-file-csv me-1" aria-hidden="true"></i> Export CSV', array_merge(['collections', 'export' => 1], $filters), [
                'class' => 'btn btn-ghost',
            ]) ?>
        </div>
    </div>

    <div class="fx-kpis">
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-top">
                <span class="fx-kpi-label">Gross Confirmed Collections</span>
                <span class="fx-kpi-icon fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
            </div>
            <div class="fx-kpi-value"><?= $fmt($grossTotal) ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-top">
                <span class="fx-kpi-label">Completed Refunds on Period Receipts</span>
                <span class="fx-kpi-icon fx-tone-bad"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></span>
            </div>
            <div class="fx-kpi-value<?= (float) $refundedTotal > 0 ? ' is-bad' : '' ?>"><?= $fmt($refundedTotal) ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-top">
                <span class="fx-kpi-label">Net Realized Collections</span>
                <span class="fx-kpi-icon fx-tone-brand"><i class="fa-solid fa-wallet" aria-hidden="true"></i></span>
            </div>
            <div class="fx-kpi-value"><?= $fmt($netTotal) ?></div>
        </div>
    </div>

    <?php if (!empty($byMode)): ?>
        <div class="fx-modes">
            <?php foreach ($byMode as $mode => $sum): ?>
                <span class="fx-mode-chip">
                    <span><?= Html::encode($mode) ?></span>
                    <strong><?= $fmt($sum) ?></strong>
                </span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="fx-card fx-filter">
        <?= Html::beginForm(['collections'], 'get', ['class' => 'row g-3 align-items-end']) ?>
            <div class="col-md-3 col-sm-6">
                <label class="form-label" for="col-date-from">Date From</label>
                <?= Html::input('date', 'date_from', $filters['date_from'], ['class' => 'form-control form-control-sm', 'id' => 'col-date-from']) ?>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label" for="col-date-to">Date To</label>
                <?= Html::input('date', 'date_to', $filters['date_to'], ['class' => 'form-control form-control-sm', 'id' => 'col-date-to']) ?>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label" for="col-mode">Payment Mode</label>
                <?= Html::dropDownList('payment_mode', $filters['payment_mode'], FeePayment::modeOptions(), [
                    'class' => 'form-select form-select-sm',
                    'prompt' => 'All Modes',
                    'id' => 'col-mode',
                ]) ?>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label" for="col-status">Status</label>
                <?= Html::dropDownList('payment_status', $filters['payment_status'], array_merge(['ALL' => 'All Statuses'], FeePayment::statusOptions()), [
                    'class' => 'form-select form-select-sm',
                    'id' => 'col-status',
                ]) ?>
            </div>
            <div class="col-md-2">
                <?= Html::submitButton('Run Report', ['class' => 'btn btn-primary btn-sm w-100']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>

    <div class="fx-card fx-table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle fx-table">
                <thead>
                    <tr>
                        <th>Receipt No.</th>
                        <th>Payment Date</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Mode / Ref</th>
                        <th>Status</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $p): ?>
                        <?php [$tone, $icon, $statusLabel] = $statusBadge((string) $p->payment_status); ?>
                        <tr>
                            <td class="fx-mono">
                                <?php if ($p->receipt_no): ?>
                                    <a href="<?= Url::to(['/fees/payment/receipt', 'id' => $p->id]) ?>" class="fx-link">
                                        <?= Html::encode($p->receipt_no) ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">Unissued</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small"><?= Html::encode($p->payment_date) ?></td>
                            <td class="fw-semibold"><?= Html::encode($p->account ? $p->account->getStudentDisplayName() : '-') ?></td>
                            <td><?= Html::encode($p->account && $p->account->course ? $p->account->course->name : '-') ?></td>
                            <td>
                                <span class="fx-pill"><?= Html::encode($p->payment_mode) ?></span>
                                <?php if ($p->transaction_reference): ?>
                                    <div class="small text-muted fx-mono mt-1"><?= Html::encode($p->transaction_reference) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="fx-pill is-status fx-tone-<?= $tone ?>">
                                    <i class="fa-solid <?= $icon ?>" aria-hidden="true"></i><?= Html::encode($statusLabel) ?>
                                </span>
                            </td>
                            <td class="text-end fw-bold"><?= $fmt($p->amount_paid) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($payments)): ?>
                        <tr>
                            <td colspan="7" class="fx-empty">
                                <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
                                No payments found in the selected period.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
