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

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><?= Html::encode($this->title) ?></h2>
        <p class="text-muted mb-0">Track student fee refunds and approve/complete reversals against original payment allocations.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover align-middle mb-0'],
            'summaryOptions' => ['class' => 'p-3 text-muted small border-bottom mb-0'],
            'columns' => [
                'refund_reference',
                [
                    'label' => 'Receipt / Student',
                    'format' => 'raw',
                    'value' => static function (FeeRefund $r): string {
                        $rec = $r->payment ? ($r->payment->receipt_no ?: '#' . $r->payment_id) : '-';
                        $stu = ($r->payment && $r->payment->account) ? $r->payment->account->getStudentDisplayName() : '';
                        return '<div class="font-monospace fw-semibold">' . Html::encode($rec) . '</div><div class="small text-muted">' . Html::encode($stu) . '</div>';
                    },
                ],
                [
                    'attribute' => 'refund_amount',
                    'contentOptions' => ['class' => 'text-end fw-bold text-danger'],
                    'value' => static fn(FeeRefund $r) => '₹' . number_format((float) $r->refund_amount, 2),
                ],
                'refund_mode',
                'reason',
                'refund_status',
                'refunded_at',
                [
                    'header' => 'Actions',
                    'format' => 'raw',
                    'contentOptions' => ['class' => 'text-end pe-3 text-nowrap'],
                    'value' => static function (FeeRefund $r) use ($canApprove): string {
                        if (!$canApprove) {
                            return '-';
                        }
                        if ($r->refund_status === FeeRefund::STATUS_PENDING) {
                            return Html::a('Approve', ['refund-status', 'id' => $r->id, 'status' => 'APPROVED'], ['class' => 'btn btn-sm btn-outline-primary me-1', 'data-method' => 'post'])
                                . Html::a('Complete', ['refund-status', 'id' => $r->id, 'status' => 'COMPLETED'], ['class' => 'btn btn-sm btn-success me-1', 'data-method' => 'post'])
                                . Html::a('Reject', ['refund-status', 'id' => $r->id, 'status' => 'REJECTED'], ['class' => 'btn btn-sm btn-outline-danger', 'data-method' => 'post']);
                        }
                        if ($r->refund_status === FeeRefund::STATUS_APPROVED) {
                            return Html::a('Mark Completed', ['refund-status', 'id' => $r->id, 'status' => 'COMPLETED'], ['class' => 'btn btn-sm btn-success', 'data-method' => 'post']);
                        }
                        return '-';
                    },
                ],
            ],
        ]) ?>
    </div>
</div>
