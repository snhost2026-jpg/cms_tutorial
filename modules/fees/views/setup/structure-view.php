<?php

use app\modules\fees\models\FeeInstallmentTemplate;
use app\modules\fees\models\FeeStructure;
use app\modules\fees\models\FeeStructureItem;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var FeeStructure $structure */
/** @var FeeStructureItem $itemModel */
/** @var FeeInstallmentTemplate $templateModel */
/** @var array $lists */

$this->title = $structure->structure_name;
$this->params['breadcrumbs'][] = ['label' => 'Fee Structures', 'url' => ['structures']];
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
$oneTimeTotal = $structure->getOneTimeTotal();
$monthlyTotal = $structure->getMonthlyTotal();
$templateTotal = $structure->getTemplateTotal();
$balanced = $structure->isInstallmentScheduleBalanced();
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><?= Html::encode($structure->structure_name) ?></h2>
        <p class="text-muted mb-0">
            Model: <strong><?= Html::encode($structure->fee_model) ?></strong> ·
            One-Time Total: <strong><?= $fmt($oneTimeTotal) ?></strong> ·
            Monthly Tuition: <strong><?= $fmt($monthlyTotal) ?>/month</strong>
        </p>
    </div>
    <div class="d-flex gap-2">
        <?= Html::a('Edit Header', ['structure-update', 'id' => $structure->id], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::a('<i class="fa-solid fa-user-plus me-1"></i> Enroll Student in Plan', ['/fees/account/create'], ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<?php if (!$balanced): ?>
    <div class="alert alert-warning rounded-4 shadow-sm">
        <i class="fa-solid fa-scale-unbalanced me-1"></i>
        <strong>Installment Template Mismatch:</strong> Predefined installment templates total <strong><?= $fmt($templateTotal) ?></strong>, whereas active One-Time charges total <strong><?= $fmt($oneTimeTotal) ?></strong> (Difference: <?= $fmt($oneTimeTotal - $templateTotal) ?>). Adjust templates so they match before enrolling students in Predefined mode.
    </div>
<?php endif; ?>

<div class="row g-4">
    <!-- LEFT: FEE STRUCTURE ITEMS -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h5 class="fw-bold mb-0">1. Fee Structure Items (Charges)</h5>
            </div>
            <div class="card-body p-4 border-bottom bg-light-subtle">
                <?php $f1 = ActiveForm::begin(['action' => ['item-add', 'structure_id' => $structure->id]]); ?>
                <div class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <?= $f1->field($itemModel, 'fee_head_id')->dropDownList($lists['fee_head'], ['prompt' => 'Select Fee Head', 'class' => 'form-select form-select-sm'])->label('Fee Head', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $f1->field($itemModel, 'amount')->input('number', ['step' => '0.01', 'min' => '0', 'class' => 'form-control form-control-sm'])->label('Amount (₹)', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $f1->field($itemModel, 'charge_frequency')->dropDownList(FeeStructureItem::frequencyOptions(), ['class' => 'form-select form-select-sm'])->label('Frequency', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-9">
                        <?= $f1->field($itemModel, 'description')->textInput(['placeholder' => 'Optional note', 'class' => 'form-control form-control-sm'])->label(false) ?>
                    </div>
                    <div class="col-md-3 mb-3">
                        <?= Html::submitButton('+ Add Item', ['class' => 'btn btn-sm btn-primary w-100']) ?>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Fee Head</th>
                            <th>Frequency</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($structure->items as $it): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold"><?= Html::encode($it->feeHead ? $it->feeHead->fee_head_name : ('Head #' . $it->fee_head_id)) ?></div>
                                    <?php if ($it->description): ?>
                                        <div class="small text-muted"><?= Html::encode($it->description) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= $it->charge_frequency === 'MONTHLY' ? 'bg-info-subtle text-info-emphasis' : 'bg-secondary-subtle text-dark' ?>">
                                        <?= Html::encode($it->charge_frequency) ?>
                                    </span>
                                </td>
                                <td class="text-end fw-bold"><?= $fmt($it->amount) ?></td>
                                <td class="text-end pe-4">
                                    <?= Html::a('Remove', ['item-delete', 'id' => $it->id], [
                                        'class' => 'btn btn-sm btn-outline-danger',
                                        'data-method' => 'post',
                                        'data-confirm' => 'Remove this fee item?',
                                    ]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($structure->items)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No fee items added yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- RIGHT: INSTALLMENT TEMPLATES -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">2. Predefined Installment Templates</h5>
                <span class="small text-muted">Covers One-Time Total (<?= $fmt($oneTimeTotal) ?>)</span>
            </div>
            <div class="card-body p-4 border-bottom bg-light-subtle">
                <?php $f2 = ActiveForm::begin(['action' => ['template-add', 'structure_id' => $structure->id]]); ?>
                <div class="row g-2 align-items-end">
                    <div class="col-md-2">
                        <?= $f2->field($templateModel, 'installment_no')->input('number', ['min' => 1, 'class' => 'form-control form-control-sm'])->label('#', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $f2->field($templateModel, 'installment_name')->textInput(['class' => 'form-control form-control-sm'])->label('Name', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $f2->field($templateModel, 'amount')->input('number', ['step' => '0.01', 'min' => '0', 'class' => 'form-control form-control-sm'])->label('Amount (₹)', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-md-3">
                        <?= $f2->field($templateModel, 'due_offset_days')->input('number', ['min' => 0, 'class' => 'form-control form-control-sm'])->label('Offset Days', ['class' => 'small fw-semibold']) ?>
                    </div>
                    <div class="col-12">
                        <?= Html::submitButton('+ Add Installment Template', ['class' => 'btn btn-sm btn-outline-primary w-100']) ?>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Installment</th>
                            <th>Due After Admission</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($structure->templates as $tpl): ?>
                            <tr>
                                <td class="ps-4 fw-bold"><?= (int) $tpl->installment_no ?></td>
                                <td><?= Html::encode($tpl->installment_name) ?></td>
                                <td class="small text-muted">+<?= (int) $tpl->due_offset_days ?> days</td>
                                <td class="text-end fw-bold"><?= $fmt($tpl->amount) ?></td>
                                <td class="text-end pe-4">
                                    <?= Html::a('Remove', ['template-delete', 'id' => $tpl->id], [
                                        'class' => 'btn btn-sm btn-outline-danger',
                                        'data-method' => 'post',
                                        'data-confirm' => 'Remove this installment template?',
                                    ]) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($structure->templates)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No split installments configured (one-time charges will fall due upfront on enrollment).</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
