<?php

use app\modules\fees\models\FeePayment;
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\fees\models\FeePaymentSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Payments & Receipts Register';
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
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 4px 16px rgba(27, 27, 58, .03); }
.fx-toolbar { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); background: #fcfbfe; }
.fx-toolbar .form-label { color: var(--fx-muted); font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem; }
.fx-table-card { overflow: hidden; }
.fx-summary { padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); color: var(--fx-muted); font-size: .825rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table thead th a { color: inherit; text-decoration: none; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; font-weight: 600; }
.fx-link { color: var(--fx-ink); font-weight: 600; text-decoration: none; }
.fx-link:hover { color: var(--fx-brand); text-decoration: underline; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok    { background: var(--fx-ok-soft);    color: var(--fx-ok-ink); }
.fx-tone-info  { background: var(--fx-info-soft);  color: var(--fx-info-ink); }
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
            <p class="fx-sub">Verify pending collections, print official receipts, allocate credits, or reverse invalid entries.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-hand-holding-dollar me-1" aria-hidden="true"></i> Collect Fee', ['collect'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="fx-card fx-table-card">
        <div class="fx-toolbar">
            <?= Html::beginForm(['index'], 'get', ['class' => 'row g-2 align-items-end']) ?>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="pay-q">Search</label>
                    <?= Html::activeTextInput($searchModel, 'q', [
                        'class' => 'form-control form-control-sm',
                        'placeholder' => 'Receipt no, student, ref...',
                        'id' => 'pay-q',
                    ]) ?>
                </div>
                <div class="col-md-2 col-sm-6">
                    <label class="form-label" for="pay-status">Status</label>
                    <?= Html::activeDropDownList($searchModel, 'payment_status', FeePayment::statusOptions(), [
                        'class' => 'form-select form-select-sm',
                        'prompt' => 'All Statuses',
                        'id' => 'pay-status',
                    ]) ?>
                </div>
                <div class="col-md-2 col-sm-4">
                    <label class="form-label" for="pay-mode">Mode</label>
                    <?= Html::activeDropDownList($searchModel, 'payment_mode', FeePayment::modeOptions(), [
                        'class' => 'form-select form-select-sm',
                        'prompt' => 'All Modes',
                        'id' => 'pay-mode',
                    ]) ?>
                </div>
                <div class="col-md-2 col-sm-4">
                    <label class="form-label" for="pay-from">From</label>
                    <?= Html::activeInput('date', $searchModel, 'date_from', ['class' => 'form-control form-control-sm', 'id' => 'pay-from']) ?>
                </div>
                <div class="col-md-2 col-sm-4">
                    <label class="form-label" for="pay-to">To</label>
                    <?= Html::activeInput('date', $searchModel, 'date_to', ['class' => 'form-control form-control-sm', 'id' => 'pay-to']) ?>
                </div>
                <div class="col-md-1 d-flex gap-1">
                    <?= Html::submitButton('<i class="fa-solid fa-filter" aria-hidden="true"></i>', ['class' => 'btn btn-primary btn-sm flex-grow-1', 'title' => 'Filter', 'aria-label' => 'Filter payments']) ?>
                    <?= Html::a('<i class="fa-solid fa-rotate-left" aria-hidden="true"></i>', ['index'], ['class' => 'btn btn-ghost btn-sm', 'title' => 'Reset', 'aria-label' => 'Reset filters']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover align-middle fx-table'],
                'summaryOptions' => ['class' => 'fx-summary'],
                'emptyText' => '<div class="text-center text-muted py-4"><i class="fa-solid fa-receipt d-block mb-2 fs-4" aria-hidden="true"></i>No payment records found.</div>',
                'columns' => [
                    [
                        'attribute' => 'receipt_no',
                        'format' => 'raw',
                        'value' => static fn(FeePayment $p) => $p->receipt_no
                            ? Html::a(Html::encode($p->receipt_no), ['receipt', 'id' => $p->id], ['class' => 'fx-mono fx-link'])
                            : '<span class="text-muted small">Pending</span>',
                    ],
                    'payment_date',
                    [
                        'label' => 'Student',
                        'format' => 'raw',
                        'value' => static fn(FeePayment $p) => $p->account
                            ? Html::a(Html::encode($p->account->getStudentDisplayName()), ['/fees/account/view', 'id' => $p->student_fee_account_id], ['class' => 'fx-link'])
                            : '-',
                    ],
                    [
                        'attribute' => 'payment_mode',
                        'format' => 'raw',
                        'value' => static fn(FeePayment $p) => '<span class="fx-pill fx-tone-neutral">' . Html::encode($p->payment_mode) . '</span>',
                    ],
                    [
                        'attribute' => 'amount_paid',
                        'contentOptions' => ['class' => 'text-end fw-bold'],
                        'value' => static fn(FeePayment $p) => '₹' . number_format((float) $p->amount_paid, 2),
                    ],
                    [
                        'attribute' => 'payment_status',
                        'format' => 'raw',
                        'value' => static function (FeePayment $p): string {
                            if ($p->payment_status === FeePayment::STATUS_SUCCESS) {
                                return '<span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Success</span>';
                            }
                            if ($p->payment_status === FeePayment::STATUS_PENDING) {
                                return '<span class="fx-pill fx-tone-info"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>Pending</span>';
                            }
                            if ($p->payment_status === FeePayment::STATUS_FAILED) {
                                return '<span class="fx-pill fx-tone-bad"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>Failed</span>';
                            }
                            return '<span class="fx-pill fx-tone-neutral">' . Html::encode($p->payment_status) . '</span>';
                        },
                    ],
                    [
                        'header' => 'Actions',
                        'format' => 'raw',
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'value' => static function (FeePayment $p): string {
                            if ($p->payment_status === FeePayment::STATUS_PENDING) {
                                return Html::a('Verify & Issue Receipt', ['confirm', 'id' => $p->id], [
                                    'class' => 'btn btn-sm btn-primary',
                                    'data-method' => 'post',
                                ]);
                            }
                            if ($p->payment_status === FeePayment::STATUS_SUCCESS) {
                                return Html::a('<i class="fa-solid fa-print me-1" aria-hidden="true"></i> Receipt', ['receipt', 'id' => $p->id], ['class' => 'btn btn-sm btn-ghost me-1'])
                                    . Html::a('Refund', ['refund-create', 'payment_id' => $p->id], ['class' => 'btn btn-sm btn-ghost']);
                            }
                            return '-';
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
