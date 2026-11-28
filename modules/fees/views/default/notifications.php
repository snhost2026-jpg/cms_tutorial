<?php

use app\modules\fees\models\FeeNotification;
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var string $statusFilter */

$this->title = 'Parent Fee Notifications Log';
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><?= Html::encode($this->title) ?></h2>
        <p class="text-muted mb-0">SMS, WhatsApp, and Email delivery queue for due reminders, receipts, and refund alerts.</p>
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
                    'value' => static fn(FeeNotification $n) => $n->account ? $n->account->getStudentDisplayName() : ('Account #' . $n->student_fee_account_id),
                ],
                'notification_type',
                'channel',
                'recipient',
                'message_reference',
                'status',
                'scheduled_at',
                'sent_at',
                [
                    'header' => 'Update Delivery',
                    'format' => 'raw',
                    'contentOptions' => ['class' => 'text-end pe-3 text-nowrap'],
                    'value' => static function (FeeNotification $n): string {
                        if ($n->status === FeeNotification::STATUS_DELIVERED) {
                            return '<span class="badge bg-success-subtle text-success">Delivered</span>';
                        }
                        return Html::a('Mark Sent', ['mark-notification', 'id' => $n->id, 'status' => FeeNotification::STATUS_SENT], [
                            'class' => 'btn btn-sm btn-outline-primary me-1',
                            'data-method' => 'post',
                        ]) . Html::a('Delivered', ['mark-notification', 'id' => $n->id, 'status' => FeeNotification::STATUS_DELIVERED], [
                            'class' => 'btn btn-sm btn-outline-success',
                            'data-method' => 'post',
                        ]);
                    },
                ],
            ],
        ]) ?>
    </div>
</div>
