<?php

use app\modules\fees\models\FeePayment;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\modules\fees\models\FeePaymentSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Payments & Receipts Register';
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['/fees/default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><?= Html::encode($this->title) ?></h2>
        <p class="text-muted mb-0">Verify pending collections, print official receipts, allocate credits, or reverse invalid entries.</p>
    </div>
    <?= Html::a('<i class="fa-solid fa-hand-holding-dollar me-1"></i> Collect Fee', ['collect'], ['class' => 'btn btn-primary']) ?>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 px-4">
        <?= Html::beginForm(['index'], 'get', ['class' => 'row g-2 align-items-end']) ?>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Search</label>
                <?= Html::activeTextInput($searchModel, 'q', [
                    'class' => 'form-control form-control-sm',
                    'placeholder' => 'Receipt no, student, ref...',
                ]) ?>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Status</label>
                <?= Html::activeDropDownList($searchModel, 'payment_status', FeePayment::statusOptions(), [
                    'class' => 'form-select form-select-sm',
                    'prompt' => 'All Statuses',
                ]) ?>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Mode</label>
                <?= Html::activeDropDownList($searchModel, 'payment_mode', FeePayment::modeOptions(), [
                    'class' => 'form-select form-select-sm',
                    'prompt' => 'All Modes',
                ]) ?>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">From</label>
                <?= Html::activeInput('date', $searchModel, 'date_from', ['class' => 'form-control form-control-sm']) ?>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">To</label>
                <?= Html::activeInput('date', $searchModel, 'date_to', ['class' => 'form-control form-control-sm']) ?>
            </div>
            <div class="col-md-1 d-flex gap-1">
                <?= Html::submitButton('<i class="fa-solid fa-filter"></i>', ['class' => 'btn btn-primary btn-sm flex-grow-1', 'title' => 'Filter']) ?>
                <?= Html::a('<i class="fa-solid fa-rotate-left"></i>', ['index'], ['class' => 'btn btn-outline-secondary btn-sm', 'title' => 'Reset']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover align-middle mb-0'],
            'summaryOptions' => ['class' => 'p-3 text-muted small border-bottom mb-0'],
            'columns' => [
                [
                    'attribute' => 'receipt_no',
                    'format' => 'raw',
                    'value' => static fn(FeePayment $p) => $p->receipt_no
                        ? Html::a(Html::encode($p->receipt_no), ['receipt', 'id' => $p->id], ['class' => 'font-monospace fw-bold text-decoration-none'])
                        : '<span class="text-muted small">Pending</span>',
                ],
                'payment_date',
                [
                    'label' => 'Student',
                    'format' => 'raw',
                    'value' => static fn(FeePayment $p) => $p->account
                        ? Html::a(Html::encode($p->account->getStudentDisplayName()), ['/fees/account/view', 'id' => $p->student_fee_account_id], ['class' => 'fw-semibold text-decoration-none'])
                        : '-',
                ],
                'payment_mode',
                [
                    'attribute' => 'amount_paid',
                    'contentOptions' => ['class' => 'text-end fw-bold'],
                    'value' => static fn(FeePayment $p) => '₹' . number_format((float) $p->amount_paid, 2),
                ],
                'payment_status',
                [
                    'header' => 'Actions',
                    'format' => 'raw',
                    'contentOptions' => ['class' => 'text-end pe-3 text-nowrap'],
                    'value' => static function (FeePayment $p): string {
                        if ($p->payment_status === FeePayment::STATUS_PENDING) {
                            return Html::a('Verify & Issue Receipt', ['confirm', 'id' => $p->id], [
                                'class' => 'btn btn-sm btn-success',
                                'data-method' => 'post',
                            ]);
                        }
                        if ($p->payment_status === FeePayment::STATUS_SUCCESS) {
                            return Html::a('<i class="fa-solid fa-print me-1"></i> Receipt', ['receipt', 'id' => $p->id], ['class' => 'btn btn-sm btn-outline-primary me-1'])
                                . Html::a('Refund', ['refund-create', 'payment_id' => $p->id], ['class' => 'btn btn-sm btn-outline-warning']);
                        }
                        return '-';
                    },
                ],
            ],
        ]) ?>
    </div>
</div>
