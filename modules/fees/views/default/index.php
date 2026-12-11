<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $summary */
/** @var app\modules\fees\models\FeePayment[] $recentPayments */

$this->title = 'Fee Management';
$this->params['breadcrumbs'][] = $this->title;

$fmt = static function ($val): string {
    return '₹' . number_format((float) $val, 2);
};

// Share of net payable that has been collected (clamped 0-100) for the progress bar.
$payable = (float) $summary['net_payable'];
$collected = (float) $summary['net_collected'];
$collectedPct = $payable > 0 ? (int) max(0, min(100, round($collected / $payable * 100))) : 0;

// Items that need a person's action. Same links as before, shown as one list.
$queue = [];
if ($summary['pending_payments'] > 0) {
    $queue[] = [
        'tone' => 'info',
        'icon' => 'fa-hourglass-half',
        'count' => (int) $summary['pending_payments'],
        'text' => 'payment(s) awaiting verification',
        'label' => 'Verify',
        'url' => ['/fees/payment/index', 'payment_status' => 'PENDING'],
    ];
}
if ($summary['pending_adjustments'] > 0) {
    $queue[] = [
        'tone' => 'warn',
        'icon' => 'fa-percent',
        'count' => (int) $summary['pending_adjustments'],
        'text' => 'concession(s) pending approval',
        'label' => 'Review',
        'url' => ['/fees/payment/adjustments', 'approval_status' => 'PENDING'],
    ];
}
if ($summary['pending_refunds'] > 0) {
    $queue[] = [
        'tone' => 'bad',
        'icon' => 'fa-rotate-left',
        'count' => (int) $summary['pending_refunds'],
        'text' => 'refund(s) awaiting action',
        'label' => 'Process',
        'url' => ['/fees/payment/refunds'],
    ];
}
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

/* Buttons: one solid primary, everything else quiet */
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .75rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand);
    --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark);
    --bs-btn-hover-border-color: var(--fx-brand-dark);
    --bs-btn-active-bg: var(--fx-brand-dark);
    --bs-btn-active-border-color: var(--fx-brand-dark);
    --bs-btn-focus-shadow-rgb: 91, 63, 217;
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink);
    --bs-btn-bg: #fff;
    --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-soft);
    --bs-btn-hover-border-color: var(--fx-brand-line);
    --bs-btn-active-color: var(--fx-brand);
    --bs-btn-active-bg: var(--fx-brand-soft);
    --bs-btn-active-border-color: var(--fx-brand-line);
    --bs-btn-focus-shadow-rgb: 91, 63, 217;
}

/* Page header */
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; max-width: 46rem; color: var(--fx-muted); font-size: .925rem; }
.fx-actions { display: flex; flex-wrap: wrap; gap: .5rem; }

/* Cards */
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); }

/* KPI tiles */
.fx-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
.fx-kpi { padding: 1.25rem 1.25rem 1.1rem; }
.fx-kpi-top { display: flex; align-items: center; justify-content: space-between; gap: .75rem; }
.fx-kpi-label { color: var(--fx-muted); font-size: .8rem; font-weight: 600; }
.fx-kpi-icon { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 10px; font-size: .85rem; }
.fx-kpi-value { margin: .6rem 0 .35rem; font-size: 1.75rem; font-weight: 700; letter-spacing: -.02em; line-height: 1.1; }
.fx-kpi-value.is-bad { color: var(--fx-bad-ink); }
.fx-kpi-meta { color: var(--fx-muted); font-size: .8rem; line-height: 1.45; }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-tone-ok    { background: var(--fx-ok-soft);    color: var(--fx-ok-ink); }
.fx-tone-info  { background: var(--fx-info-soft);  color: var(--fx-info-ink); }
.fx-tone-warn  { background: var(--fx-warn-soft);  color: var(--fx-warn-ink); }
.fx-tone-bad   { background: var(--fx-bad-soft);   color: var(--fx-bad-ink); }
.fx-progress { height: 6px; margin: .75rem 0 .4rem; border-radius: 999px; background: var(--fx-line); overflow: hidden; }
.fx-progress > span { display: block; height: 100%; border-radius: inherit; background: var(--fx-ok); }

/* Needs-attention list */
.fx-queue { margin-bottom: 1.5rem; overflow: hidden; }
.fx-queue-title { padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); font-size: .85rem; font-weight: 700; }
.fx-queue-row { display: flex; align-items: center; gap: .85rem; padding: .8rem 1.25rem; border-bottom: 1px solid var(--fx-line); font-size: .9rem; }
.fx-queue-row:last-child { border-bottom: 0; }
.fx-queue-row .fx-kpi-icon { flex-shrink: 0; }
.fx-queue-row .fx-queue-text { flex: 1; }
.fx-queue-count { font-weight: 700; }

/* Receipts table */
.fx-table-card { overflow: hidden; }
.fx-table-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-table-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; font-weight: 600; }
.fx-student { color: var(--fx-ink); font-weight: 600; text-decoration: none; }
.fx-student:hover { color: var(--fx-brand); text-decoration: underline; }
.fx-pill { display: inline-block; padding: .2rem .6rem; border: 1px solid var(--fx-line); border-radius: 999px; background: #faf9fd; color: var(--fx-ink); font-size: .75rem; font-weight: 600; }
.fx-amount { font-weight: 700; }
.fx-table tbody td.fx-empty { padding: 2.5rem 1rem; text-align: center; color: var(--fx-muted); }
.fx-empty i { display: block; margin-bottom: .5rem; font-size: 1.5rem; color: var(--fx-brand-line); }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance</div>
            <h1 class="fx-title">Fee Management Overview</h1>
            <p class="fx-sub">Fixed + monthly fee agreements, installment tracking, collections, concessions, and refunds.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-user-plus me-1" aria-hidden="true"></i> Assign Student Fee', ['/fees/account/create'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-calendar-plus me-1" aria-hidden="true"></i> Generate Monthly Dues', ['/fees/account/generate-monthly'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-hand-holding-dollar me-1" aria-hidden="true"></i> Collect Fee', ['/fees/payment/collect'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <!-- Financial summary -->
    <div class="fx-kpis">
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-top">
                <span class="fx-kpi-label">Net Payable Demands</span>
                <span class="fx-kpi-icon fx-tone-brand"><i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i></span>
            </div>
            <div class="fx-kpi-value"><?= $fmt($summary['net_payable']) ?></div>
            <div class="fx-kpi-meta">Gross <?= $fmt($summary['gross_demand']) ?> · Concessions <?= $fmt($summary['approved_concessions']) ?></div>
        </div>

        <div class="fx-card fx-kpi">
            <div class="fx-kpi-top">
                <span class="fx-kpi-label">Net Collections</span>
                <span class="fx-kpi-icon fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
            </div>
            <div class="fx-kpi-value"><?= $fmt($summary['net_collected']) ?></div>
            <div class="fx-progress" role="progressbar" aria-label="Collected share of net payable" aria-valuenow="<?= $collectedPct ?>" aria-valuemin="0" aria-valuemax="100">
                <span style="width: <?= $collectedPct ?>%"></span>
            </div>
            <div class="fx-kpi-meta"><?= $collectedPct ?>% of net payable · Refunded <?= $fmt($summary['completed_refunds']) ?> · Advance credit <?= $fmt($summary['advance_credit']) ?></div>
        </div>

        <div class="fx-card fx-kpi">
            <div class="fx-kpi-top">
                <span class="fx-kpi-label">Total Outstanding</span>
                <span class="fx-kpi-icon fx-tone-info"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span>
            </div>
            <div class="fx-kpi-value"><?= $fmt($summary['outstanding']) ?></div>
            <div class="fx-kpi-meta">Across <?= (int) $summary['active_accounts'] ?> active student account(s)</div>
        </div>

        <div class="fx-card fx-kpi">
            <div class="fx-kpi-top">
                <span class="fx-kpi-label">Overdue Balance</span>
                <span class="fx-kpi-icon fx-tone-bad"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></span>
            </div>
            <div class="fx-kpi-value<?= (float) $summary['overdue'] > 0 ? ' is-bad' : '' ?>"><?= $fmt($summary['overdue']) ?></div>
            <div class="fx-kpi-meta"><?= (int) $summary['defaulter_count'] ?> overdue student account(s)</div>
        </div>
    </div>

    <!-- Needs attention -->
    <?php if (!empty($queue)): ?>
        <div class="fx-card fx-queue">
            <div class="fx-queue-title">Needs your attention</div>
            <?php foreach ($queue as $q): ?>
                <div class="fx-queue-row">
                    <span class="fx-kpi-icon fx-tone-<?= $q['tone'] ?>"><i class="fa-solid <?= $q['icon'] ?>" aria-hidden="true"></i></span>
                    <span class="fx-queue-text"><span class="fx-queue-count"><?= $q['count'] ?></span> <?= Html::encode($q['text']) ?></span>
                    <?= Html::a(Html::encode($q['label']), $q['url'], ['class' => 'btn btn-sm btn-ghost']) ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Recent confirmed receipts -->
    <div class="fx-card fx-table-card">
        <div class="fx-table-head">
            <h2>Recent Confirmed Receipts</h2>
            <?= Html::a('View all receipts', ['/fees/payment/index'], ['class' => 'btn btn-sm btn-ghost']) ?>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle fx-table">
                <thead>
                    <tr>
                        <th>Receipt No.</th>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Mode</th>
                        <th class="text-end">Amount</th>
                        <th class="text-end">Receipt</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentPayments as $p): ?>
                        <tr>
                            <td class="fx-mono"><?= Html::encode($p->receipt_no ?: '-') ?></td>
                            <td class="text-muted"><?= Html::encode($p->payment_date) ?></td>
                            <td>
                                <?php if ($p->account): ?>
                                    <a href="<?= Url::to(['/fees/account/view', 'id' => $p->account->id]) ?>" class="fx-student">
                                        <?= Html::encode($p->account->getStudentDisplayName()) ?>
                                    </a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?= Html::encode($p->account && $p->account->course ? $p->account->course->name : '-') ?></td>
                            <td><span class="fx-pill"><?= Html::encode($p->payment_mode) ?></span></td>
                            <td class="text-end fx-amount"><?= $fmt($p->amount_paid) ?></td>
                            <td class="text-end">
                                <?= Html::a('<i class="fa-solid fa-print me-1" aria-hidden="true"></i> View', ['/fees/payment/receipt', 'id' => $p->id], ['class' => 'btn btn-sm btn-ghost']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentPayments)): ?>
                        <tr>
                            <td colspan="7" class="fx-empty">
                                <i class="fa-solid fa-receipt" aria-hidden="true"></i>
                                No confirmed receipts recorded yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
