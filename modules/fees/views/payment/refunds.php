<?php

use app\modules\fees\models\FeeRefund;
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $statusFilter */
/** @var bool $canApprove */

$this->title = 'Fee Refunds Register';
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
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; max-width: 46rem; color: var(--fx-muted); font-size: .925rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-summary { padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); color: var(--fx-muted); font-size: .825rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table thead th a { color: inherit; text-decoration: none; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; font-weight: 600; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok    { background: var(--fx-ok-soft);    color: var(--fx-ok-ink); }
.fx-tone-info  { background: var(--fx-info-soft);  color: var(--fx-info-ink); }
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
            <div class="fx-eyebrow">Finance · Collect</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Track student fee refunds and approve/complete reversals against original payment allocations.</p>
        </div>
    </div>

    <div class="fx-card">
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover align-middle fx-table'],
                'summaryOptions' => ['class' => 'fx-summary'],
                'emptyText' => '<div class="text-center text-muted py-4"><i class="fa-solid fa-rotate-left d-block mb-2 fs-4" aria-hidden="true"></i>No refund records found.</div>',
                'columns' => [
                    [
                        'attribute' => 'refund_reference',
                        'contentOptions' => ['class' => 'fx-mono'],
                    ],
                    [
                        'label' => 'Receipt / Student',
                        'format' => 'raw',
                        'value' => static function (FeeRefund $r): string {
                            $rec = $r->payment ? ($r->payment->receipt_no ?: '#' . $r->payment_id) : '-';
                            $stu = ($r->payment && $r->payment->account) ? $r->payment->account->getStudentDisplayName() : '';
                            return '<div class="fx-mono">' . Html::encode($rec) . '</div><div class="small text-muted">' . Html::encode($stu) . '</div>';
                        },
                    ],
                    [
                        'attribute' => 'refund_amount',
                        'contentOptions' => ['class' => 'text-end fw-bold', 'style' => 'color:var(--fx-bad-ink)'],
                        'value' => static fn(FeeRefund $r) => '₹' . number_format((float) $r->refund_amount, 2),
                    ],
                    'refund_mode',
                    'reason',
                    [
                        'attribute' => 'refund_status',
                        'format' => 'raw',
                        'value' => static function (FeeRefund $r): string {
                            if ($r->refund_status === FeeRefund::STATUS_COMPLETED) {
                                return '<span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Completed</span>';
                            }
                            if ($r->refund_status === FeeRefund::STATUS_APPROVED) {
                                return '<span class="fx-pill fx-tone-info"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Approved</span>';
                            }
                            if ($r->refund_status === FeeRefund::STATUS_PENDING) {
                                return '<span class="fx-pill fx-tone-warn"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>Pending</span>';
                            }
                            if ($r->refund_status === FeeRefund::STATUS_REJECTED) {
                                return '<span class="fx-pill fx-tone-bad"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>Rejected</span>';
                            }
                            return '<span class="fx-pill fx-tone-neutral">' . Html::encode($r->refund_status) . '</span>';
                        },
                    ],
                    'refunded_at',
                    [
                        'header' => 'Actions',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'value' => static function (FeeRefund $r) use ($canApprove): string {
                            if (!$canApprove) {
                                return '-';
                            }
                            if ($r->refund_status === FeeRefund::STATUS_PENDING) {
                                return Html::a('Approve', ['refund-status', 'id' => $r->id, 'status' => 'APPROVED'], ['class' => 'btn btn-sm btn-ghost me-1', 'data-method' => 'post'])
                                    . Html::a('Complete', ['refund-status', 'id' => $r->id, 'status' => 'COMPLETED'], ['class' => 'btn btn-sm btn-primary me-1', 'data-method' => 'post'])
                                    . Html::a('Reject', ['refund-status', 'id' => $r->id, 'status' => 'REJECTED'], ['class' => 'btn btn-sm btn-ghost text-danger', 'data-method' => 'post']);
                            }
                            if ($r->refund_status === FeeRefund::STATUS_APPROVED) {
                                return Html::a('Mark Completed', ['refund-status', 'id' => $r->id, 'status' => 'COMPLETED'], ['class' => 'btn btn-sm btn-primary', 'data-method' => 'post']);
                            }
                            return '-';
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
