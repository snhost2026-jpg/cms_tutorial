<?php

use app\modules\fees\models\FeeAdjustment;
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $statusFilter */
/** @var bool $canApprove */

$this->title = 'Concessions, Scholarships & Adjustments';
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['/fees/default/index']];
$this->params['breadcrumbs'][] = $this->title;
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
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; max-width: 46rem; color: var(--fx-muted); font-size: .925rem; }
.fx-actions { display: flex; flex-wrap: wrap; gap: .35rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-summary { padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); color: var(--fx-muted); font-size: .825rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table thead th a { color: inherit; text-decoration: none; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-link { color: var(--fx-ink); font-weight: 600; text-decoration: none; }
.fx-link:hover { color: var(--fx-brand); text-decoration: underline; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok    { background: var(--fx-ok-soft);    color: var(--fx-ok-ink); }
.fx-tone-warn  { background: var(--fx-warn-soft);  color: var(--fx-warn-ink); }
.fx-tone-bad   { background: var(--fx-bad-soft);   color: var(--fx-bad-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx .pagination { margin: 0; padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Accounts</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Only approved scholarships, discounts, waivers, and corrections adjust student payable balances.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('All', ['adjustments'], ['class' => 'btn btn-sm ' . ($statusFilter === '' ? 'btn-primary' : 'btn-ghost')]) ?>
            <?php foreach (FeeAdjustment::statusOptions() as $code => $lbl): ?>
                <?= Html::a($lbl, ['adjustments', 'approval_status' => $code], [
                    'class' => 'btn btn-sm ' . ($statusFilter === $code ? 'btn-primary' : 'btn-ghost'),
                ]) ?>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="fx-card">
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover align-middle fx-table'],
                'summaryOptions' => ['class' => 'fx-summary'],
                'emptyText' => '<div class="text-center text-muted py-4"><i class="fa-solid fa-percent d-block mb-2 fs-4" aria-hidden="true"></i>No concession or adjustment records found.</div>',
                'columns' => [
                    'id',
                    [
                        'label' => 'Student',
                        'format' => 'raw',
                        'value' => static fn(FeeAdjustment $a) => ($a->demand && $a->demand->account)
                            ? Html::a(Html::encode($a->demand->account->getStudentDisplayName()), ['/fees/account/view', 'id' => $a->demand->student_fee_account_id], ['class' => 'fx-link'])
                            : '-',
                    ],
                    [
                        'label' => 'Demand',
                        'value' => static fn(FeeAdjustment $a) => $a->demand ? "{$a->demand->demand_reference} ({$a->demand->demand_name})" : '-',
                    ],
                    'adjustment_type',
                    [
                        'attribute' => 'amount',
                        'contentOptions' => ['class' => 'text-end fw-bold'],
                        'value' => static fn(FeeAdjustment $a) => '₹' . number_format((float) $a->amount, 2),
                    ],
                    'reason',
                    [
                        'attribute' => 'approval_status',
                        'format' => 'raw',
                        'value' => static function (FeeAdjustment $a): string {
                            if ($a->approval_status === FeeAdjustment::STATUS_APPROVED) {
                                return '<span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Approved</span>';
                            }
                            if ($a->approval_status === FeeAdjustment::STATUS_PENDING) {
                                return '<span class="fx-pill fx-tone-warn"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>Pending</span>';
                            }
                            if ($a->approval_status === FeeAdjustment::STATUS_REJECTED) {
                                return '<span class="fx-pill fx-tone-bad"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>Rejected</span>';
                            }
                            return '<span class="fx-pill fx-tone-neutral">' . Html::encode($a->approval_status) . '</span>';
                        },
                    ],
                    [
                        'header' => 'Approval',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'value' => static function (FeeAdjustment $a) use ($canApprove): string {
                            if (!$canApprove || $a->approval_status !== FeeAdjustment::STATUS_PENDING) {
                                return '-';
                            }
                            return Html::a('Approve', ['adjustment-approve', 'id' => $a->id], ['class' => 'btn btn-sm btn-primary me-1', 'data-method' => 'post'])
                                . Html::a('Reject', ['adjustment-reject', 'id' => $a->id], ['class' => 'btn btn-sm btn-ghost text-danger', 'data-method' => 'post']);
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
