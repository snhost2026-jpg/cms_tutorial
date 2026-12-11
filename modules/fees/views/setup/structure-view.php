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

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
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
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
.fx-warn-banner {
    display: flex; align-items: flex-start; gap: .75rem;
    padding: .9rem 1.15rem; margin-bottom: 1.5rem;
    border: 1px solid var(--fx-warn); border-radius: 12px;
    background: var(--fx-warn-soft); color: var(--fx-warn-ink);
    font-size: .875rem;
}
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-card-head { display: flex; justify-content: space-between; align-items: center; gap: .75rem; padding: .95rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-head h2 { margin: 0; font-size: .95rem; font-weight: 700; }
.fx-subform { padding: 1.1rem 1.25rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; }
.fx-subform .form-label { font-size: .75rem; font-weight: 600; color: var(--fx-ink); margin-bottom: .25rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .65rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .8rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .85rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-pill { display: inline-flex; align-items: center; padding: .2rem .55rem; border-radius: 999px; font-size: .72rem; font-weight: 600; }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-table tbody td.fx-empty { padding: 2rem 1rem; text-align: center; color: var(--fx-muted); }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Pricing Structure</div>
            <h1 class="fx-title"><?= Html::encode($structure->structure_name) ?></h1>
            <p class="fx-sub">
                Model: <strong><?= Html::encode($structure->fee_model) ?></strong> ·
                One-Time Total: <strong><?= $fmt($oneTimeTotal) ?></strong> ·
                Monthly Tuition: <strong><?= $fmt($monthlyTotal) ?>/month</strong>
            </p>
        </div>
        <div class="fx-actions">
            <?= Html::a('Edit Header', ['structure-update', 'id' => $structure->id], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-user-plus me-1" aria-hidden="true"></i> Enroll Student in Plan', ['/fees/account/create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <?php if (!$balanced): ?>
        <div class="fx-warn-banner" role="alert">
            <i class="fa-solid fa-scale-unbalanced mt-1" aria-hidden="true"></i>
            <div>
                <strong>Installment Template Mismatch:</strong> Predefined installment templates total <strong><?= $fmt($templateTotal) ?></strong>, whereas active One-Time charges total <strong><?= $fmt($oneTimeTotal) ?></strong> (Difference: <?= $fmt($oneTimeTotal - $templateTotal) ?>). Adjust templates so they match before enrolling students in Predefined mode.
            </div>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- LEFT: FEE STRUCTURE ITEMS -->
        <div class="col-lg-6">
            <div class="fx-card">
                <div class="fx-card-head">
                    <h2>1. Fee Structure Items (Charges)</h2>
                </div>
                <div class="fx-subform">
                    <?php $f1 = ActiveForm::begin(['action' => ['item-add', 'structure_id' => $structure->id]]); ?>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-5">
                            <?= $f1->field($itemModel, 'fee_head_id')->dropDownList($lists['fee_head'], ['prompt' => 'Select Fee Head', 'class' => 'form-select form-select-sm'])->label('Fee Head', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-3">
                            <?= $f1->field($itemModel, 'amount')->input('number', ['step' => '0.01', 'min' => '0', 'class' => 'form-control form-control-sm'])->label('Amount (₹)', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-4">
                            <?= $f1->field($itemModel, 'charge_frequency')->dropDownList(FeeStructureItem::frequencyOptions(), ['class' => 'form-select form-select-sm'])->label('Frequency', ['class' => 'form-label']) ?>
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
                    <table class="table table-hover align-middle fx-table">
                        <thead>
                            <tr>
                                <th>Fee Head</th>
                                <th>Frequency</th>
                                <th class="text-end">Amount</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($structure->items as $it): ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold"><?= Html::encode($it->feeHead ? $it->feeHead->fee_head_name : ('Head #' . $it->fee_head_id)) ?></div>
                                        <?php if ($it->description): ?>
                                            <div class="small text-muted"><?= Html::encode($it->description) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="fx-pill <?= $it->charge_frequency === 'MONTHLY' ? 'fx-tone-info' : 'fx-tone-neutral' ?>">
                                            <?= Html::encode($it->charge_frequency) ?>
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold"><?= $fmt($it->amount) ?></td>
                                    <td class="text-end">
                                        <?= Html::a('Remove', ['item-delete', 'id' => $it->id], [
                                            'class' => 'btn btn-sm btn-ghost text-danger',
                                            'data-method' => 'post',
                                            'data-confirm' => 'Remove this fee item?',
                                        ]) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($structure->items)): ?>
                                <tr><td colspan="4" class="fx-empty">No fee items added yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- RIGHT: INSTALLMENT TEMPLATES -->
        <div class="col-lg-6">
            <div class="fx-card">
                <div class="fx-card-head">
                    <h2>2. Predefined Installment Templates</h2>
                    <span class="small text-muted">Covers One-Time Total (<?= $fmt($oneTimeTotal) ?>)</span>
                </div>
                <div class="fx-subform">
                    <?php $f2 = ActiveForm::begin(['action' => ['template-add', 'structure_id' => $structure->id]]); ?>
                    <div class="row g-2 align-items-end">
                        <div class="col-md-2">
                            <?= $f2->field($templateModel, 'installment_no')->input('number', ['min' => 1, 'class' => 'form-control form-control-sm'])->label('#', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-4">
                            <?= $f2->field($templateModel, 'installment_name')->textInput(['class' => 'form-control form-control-sm'])->label('Name', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-3">
                            <?= $f2->field($templateModel, 'amount')->input('number', ['step' => '0.01', 'min' => '0', 'class' => 'form-control form-control-sm'])->label('Amount (₹)', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-md-3">
                            <?= $f2->field($templateModel, 'due_offset_days')->input('number', ['min' => 0, 'class' => 'form-control form-control-sm'])->label('Offset Days', ['class' => 'form-label']) ?>
                        </div>
                        <div class="col-12">
                            <?= Html::submitButton('+ Add Installment Template', ['class' => 'btn btn-sm btn-ghost w-100']) ?>
                        </div>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle fx-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Installment</th>
                                <th>Due After Admission</th>
                                <th class="text-end">Amount</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($structure->templates as $tpl): ?>
                                <tr>
                                    <td class="fw-bold"><?= (int) $tpl->installment_no ?></td>
                                    <td><?= Html::encode($tpl->installment_name) ?></td>
                                    <td class="small text-muted">+<?= (int) $tpl->due_offset_days ?> days</td>
                                    <td class="text-end fw-bold"><?= $fmt($tpl->amount) ?></td>
                                    <td class="text-end">
                                        <?= Html::a('Remove', ['template-delete', 'id' => $tpl->id], [
                                            'class' => 'btn btn-sm btn-ghost text-danger',
                                            'data-method' => 'post',
                                            'data-confirm' => 'Remove this installment template?',
                                        ]) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($structure->templates)): ?>
                                <tr><td colspan="5" class="fx-empty">No split installments configured (one-time charges will fall due upfront on enrollment).</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
