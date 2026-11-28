<?php

use app\modules\fees\models\FeeAdjustment;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $statusFilter */
/** @var bool $canApprove */

$this->title = 'Concessions, Scholarships & Adjustments';
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['/fees/default/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><?= Html::encode($this->title) ?></h2>
        <p class="text-muted mb-0">Only approved scholarships, discounts, waivers, and corrections adjust student payable balances.</p>
    </div>
    <div class="d-flex gap-1">
        <?= Html::a('All', ['adjustments'], ['class' => 'btn btn-sm ' . ($statusFilter === '' ? 'btn-primary' : 'btn-outline-secondary')]) ?>
        <?php foreach (FeeAdjustment::statusOptions() as $code => $lbl): ?>
            <?= Html::a($lbl, ['adjustments', 'approval_status' => $code], [
                'class' => 'btn btn-sm ' . ($statusFilter === $code ? 'btn-primary' : 'btn-outline-secondary'),
            ]) ?>
        <?php endforeach; ?>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover align-middle mb-0'],
            'summaryOptions' => ['class' => 'p-3 text-muted small border-bottom mb-0'],
            'columns' => [
                'id',
                [
                    'label' => 'Student',
                    'format' => 'raw',
                    'value' => static fn(FeeAdjustment $a) => ($a->demand && $a->demand->account)
                        ? Html::a(Html::encode($a->demand->account->getStudentDisplayName()), ['/fees/account/view', 'id' => $a->demand->student_fee_account_id], ['class' => 'fw-semibold text-decoration-none'])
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
                'approval_status',
                [
                    'header' => 'Approval',
                    'format' => 'raw',
                    'contentOptions' => ['class' => 'text-end pe-3 text-nowrap'],
                    'value' => static function (FeeAdjustment $a) use ($canApprove): string {
                        if (!$canApprove || $a->approval_status !== FeeAdjustment::STATUS_PENDING) {
                            return '-';
                        }
                        return Html::a('Approve', ['adjustment-approve', 'id' => $a->id], ['class' => 'btn btn-sm btn-success me-1', 'data-method' => 'post'])
                            . Html::a('Reject', ['adjustment-reject', 'id' => $a->id], ['class' => 'btn btn-sm btn-outline-danger', 'data-method' => 'post']);
                    },
                ],
            ],
        ]) ?>
    </div>
</div>
