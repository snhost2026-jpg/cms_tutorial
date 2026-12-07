<?php

use app\modules\fees\models\StudentFeeAccount;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\modules\fees\models\StudentFeeAccountSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var StudentFeeAccount[] $accounts */
/** @var array<int, array> $ledgers */
/** @var array $lists */

$this->title = 'Student Fee Accounts';
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['/fees/default/index']];
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><?= Html::encode($this->title) ?></h2>
        <p class="text-muted mb-0">Individual student fee agreements, live payable balances, advance credits, and ledgers.</p>
    </div>
    <div class="d-flex gap-2">
        <?= Html::a('<i class="fa-solid fa-calendar-plus me-1"></i> Bulk Monthly Billing', ['generate-monthly'], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::a('<i class="fa-solid fa-user-plus me-1"></i> Assign Fee Structure', ['create'], ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <?= Html::beginForm(['index'], 'get', ['class' => 'row g-3 align-items-end']) ?>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Search</label>
                <?= Html::activeTextInput($searchModel, 'q', [
                    'class' => 'form-control form-control-sm',
                    'placeholder' => 'Reg no, student name, mobile...',
                ]) ?>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Student</label>
                <?= Html::activeDropDownList($searchModel, 'student_id', $lists['student'], [
                    'class' => 'form-select form-select-sm',
                    'prompt' => 'All Students',
                ]) ?>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Course</label>
                <?= Html::activeDropDownList($searchModel, 'course_id', $lists['course'], [
                    'class' => 'form-select form-select-sm',
                    'prompt' => 'All Courses',
                ]) ?>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Status</label>
                <?= Html::activeDropDownList($searchModel, 'status', StudentFeeAccount::statusOptions(), [
                    'class' => 'form-select form-select-sm',
                    'prompt' => 'All Statuses',
                ]) ?>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <?= Html::submitButton('Filter', ['class' => 'btn btn-primary btn-sm flex-grow-1']) ?>
                <?= Html::a('Reset', ['index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Acct #</th>
                    <th>Student</th>
                    <th>Pricing Structure</th>
                    <th class="text-end">Net Payable</th>
                    <th class="text-end">Net Paid</th>
                    <th class="text-end">Advance Credit</th>
                    <th class="text-end">Outstanding</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($accounts as $acc): ?>
                    <?php $t = $ledgers[(int) $acc->id] ?? ['net_payable' => 0, 'net_allocated' => 0, 'advance_credit' => 0, 'outstanding' => 0]; ?>
                    <tr>
                        <td class="ps-4 font-monospace text-muted">#<?= (int) $acc->id ?></td>
                        <td>
                            <a href="<?= Url::to(['view', 'id' => $acc->id]) ?>" class="fw-bold text-decoration-none">
                                <?= Html::encode($acc->getStudentDisplayName()) ?>
                            </a>
                            <div class="small text-muted">Enrolled: <?= Html::encode($acc->enrollment_date) ?></div>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= Html::encode($acc->structure ? $acc->structure->structure_name : '-') ?></div>
                            <div class="small text-muted">
                                <?= Html::encode($acc->course ? $acc->course->name : ('Course #' . $acc->course_id)) ?>
                                <?= $acc->batch ? (' · ' . Html::encode($acc->batch->name)) : '' ?>
                            </div>
                        </td>
                        <td class="text-end"><?= $fmt($t['net_payable']) ?></td>
                        <td class="text-end text-success fw-semibold"><?= $fmt($t['net_allocated']) ?></td>
                        <td class="text-end text-info-emphasis"><?= $fmt($t['advance_credit']) ?></td>
                        <td class="text-end fw-bold <?= $t['outstanding'] > 0 ? 'text-primary' : 'text-muted' ?>"><?= $fmt($t['outstanding']) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= Html::encode($acc->status) ?></span></td>
                        <td class="text-end pe-4 text-nowrap">
                            <?= Html::a('Ledger', ['view', 'id' => $acc->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                            <?php if ($acc->status === StudentFeeAccount::STATUS_ACTIVE): ?>
                                <?= Html::a('Collect', ['/fees/payment/collect', 'account_id' => $acc->id], ['class' => 'btn btn-sm btn-success']) ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($accounts)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No student fee accounts found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (isset($dataProvider) && $dataProvider->pagination && $dataProvider->pagination->pageCount > 1): ?>
        <div class="card-footer bg-white border-top py-3 px-4">
            <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
        </div>
    <?php endif; ?>
</div>
