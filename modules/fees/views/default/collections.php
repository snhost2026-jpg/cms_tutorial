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
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><?= Html::encode($this->title) ?></h2>
        <p class="text-muted mb-0">Audit daily/monthly collections, payment mode breakdown, and net realized revenue.</p>
    </div>
    <?= Html::a('<i class="fa-solid fa-file-csv me-1"></i> Export CSV', array_merge(['collections', 'export' => 1], $filters), [
        'class' => 'btn btn-outline-secondary',
    ]) ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="small text-muted">Gross Confirmed Collections</div>
            <div class="fs-4 fw-bold text-success"><?= $fmt($grossTotal) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="small text-muted">Completed Refunds on Period Receipts</div>
            <div class="fs-4 fw-bold text-danger"><?= $fmt($refundedTotal) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <div class="small text-muted">Net Realized Collections</div>
            <div class="fs-4 fw-bold text-primary"><?= $fmt($netTotal) ?></div>
        </div>
    </div>
</div>

<?php if (!empty($byMode)): ?>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <?php foreach ($byMode as $mode => $sum): ?>
            <span class="badge bg-white text-dark border px-3 py-2 shadow-sm">
                <?= Html::encode($mode) ?>: <strong><?= $fmt($sum) ?></strong>
            </span>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <?= Html::beginForm(['collections'], 'get', ['class' => 'row g-3 align-items-end']) ?>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Date From</label>
                <?= Html::input('date', 'date_from', $filters['date_from'], ['class' => 'form-control form-control-sm']) ?>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Date To</label>
                <?= Html::input('date', 'date_to', $filters['date_to'], ['class' => 'form-control form-control-sm']) ?>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Payment Mode</label>
                <?= Html::dropDownList('payment_mode', $filters['payment_mode'], FeePayment::modeOptions(), [
                    'class' => 'form-select form-select-sm',
                    'prompt' => 'All Modes',
                ]) ?>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <?= Html::dropDownList('payment_status', $filters['payment_status'], array_merge(['ALL' => 'All Statuses'], FeePayment::statusOptions()), [
                    'class' => 'form-select form-select-sm',
                ]) ?>
            </div>
            <div class="col-md-2">
                <?= Html::submitButton('Run Report', ['class' => 'btn btn-primary btn-sm w-100']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Receipt No.</th>
                    <th>Payment Date</th>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Mode / Ref</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $p): ?>
                    <tr>
                        <td class="ps-4 font-monospace">
                            <?php if ($p->receipt_no): ?>
                                <a href="<?= Url::to(['/fees/payment/receipt', 'id' => $p->id]) ?>" class="fw-semibold text-decoration-none">
                                    <?= Html::encode($p->receipt_no) ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Unissued</span>
                            <?php endif; ?>
                        </td>
                        <td class="small"><?= Html::encode($p->payment_date) ?></td>
                        <td><?= Html::encode($p->account ? $p->account->getStudentDisplayName() : '-') ?></td>
                        <td><?= Html::encode($p->account && $p->account->course ? $p->account->course->name : '-') ?></td>
                        <td>
                            <span class="badge bg-light text-dark border"><?= Html::encode($p->payment_mode) ?></span>
                            <?php if ($p->transaction_reference): ?>
                                <div class="small text-muted font-monospace"><?= Html::encode($p->transaction_reference) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-secondary-subtle text-dark"><?= Html::encode($p->payment_status) ?></span></td>
                        <td class="text-end pe-4 fw-bold"><?= $fmt($p->amount_paid) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No payments found in the selected period.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
