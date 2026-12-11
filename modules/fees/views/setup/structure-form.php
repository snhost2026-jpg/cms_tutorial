<?php

use app\modules\fees\models\FeeStructure;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var FeeStructure $model */
/** @var array $lists */
/** @var array $placementMeta */

$this->title = $model->isNewRecord ? 'Create Fee Structure' : ('Update Structure: ' . $model->structure_name);
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['/fees/default/index']];
$this->params['breadcrumbs'][] = ['label' => 'Fee Structures', 'url' => ['structures']];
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
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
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
.fx-split-sec { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.25rem; margin-bottom: 1.75rem; align-items: start; }
@media (min-width: 992px) { .fx-split-sec { grid-template-columns: minmax(220px, 32%) minmax(0, 1fr); gap: 2rem; } }
.fx-split-aside { position: sticky; top: 1.25rem; }
.fx-split-aside h2 { font-size: 1rem; font-weight: 700; margin: 0 0 .35rem; color: var(--fx-ink); display: flex; align-items: center; gap: .45rem; }
.fx-split-aside h2 i { color: var(--fx-brand); }
.fx-split-aside p { font-size: .84rem; color: var(--fx-muted); margin: 0; line-height: 1.5; }
.fx-split-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); padding: 1.5rem; }
.fx-split-card .form-label { font-size: .78rem; font-weight: 600; color: var(--fx-ink); margin-bottom: .35rem; }
.fx-split-card .form-control, .fx-split-card .form-select { border: 1px solid var(--fx-line); border-radius: 12px; font-size: .88rem; padding: .52rem .8rem; }
.fx-split-card .form-control:focus, .fx-split-card .form-select:focus { border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft); }
.fx-sticky-bar { position: sticky; bottom: 1rem; z-index: 20; display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap; padding: .9rem 1.25rem; background: rgba(255,255,255,.92); backdrop-filter: blur(8px); border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 8px 24px rgba(27,27,58,.08); }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Setup</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Configure pricing plan scope, billing model, and effective validity window.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to Structures', ['structures'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <?php $form = ActiveForm::begin(); ?>
    <div class="fx-split-sec">
        <div class="fx-split-aside">
            <h2><i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i>Plan &amp; Billing Model</h2>
            <p>Name the fee structure and pick the billing model and currency. After saving, you can attach fee items and installment templates.</p>
        </div>
        <div class="fx-split-card">
            <div class="row g-3">
                <div class="col-md-6">
                    <?= $form->field($model, 'structure_name')->textInput(['placeholder' => 'e.g. NEET 2027 — Full Course Plan', 'maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'fee_model')->dropDownList(FeeStructure::feeModelOptions(), ['class' => 'form-select']) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'currency_code')->textInput(['maxlength' => 3]) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="fx-split-sec">
        <div class="fx-split-aside">
            <h2><i class="fa-solid fa-layer-group" aria-hidden="true"></i>Scope &amp; Validity</h2>
            <p>Target the academic session, course, batch, branch, effective date window, and active status.</p>
        </div>
        <div class="fx-split-card">
            <div class="row g-3">
                <div class="col-md-6">
                    <?php if (!empty($lists['academic_session'])): ?>
                        <?= $form->field($model, 'academic_session_id')->dropDownList($lists['academic_session'], ['class' => 'form-select']) ?>
                    <?php else: ?>
                        <?= $form->field($model, 'academic_session_id')->input('number', ['min' => 1]) ?>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <?php if (!empty($lists['course'])): ?>
                        <?= $form->field($model, 'course_id')->dropDownList($lists['course'], ['prompt' => 'Select Course', 'id' => 'fs-course-id', 'class' => 'form-select']) ?>
                    <?php else: ?>
                        <?= $form->field($model, 'course_id')->input('number', ['min' => 1, 'id' => 'fs-course-id']) ?>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <?php if (!empty($lists['batch'])): ?>
                        <?= $form->field($model, 'batch_id')->dropDownList($lists['batch'], ['prompt' => 'All Batches (Optional)', 'id' => 'fs-batch-id', 'class' => 'form-select']) ?>
                    <?php else: ?>
                        <?= $form->field($model, 'batch_id')->input('number', ['min' => 1, 'placeholder' => 'Optional Batch ID']) ?>
                    <?php endif; ?>
                </div>
                <div class="col-md-6">
                    <?php if (!empty($lists['branch'])): ?>
                        <?= $form->field($model, 'branch_id')->dropDownList($lists['branch'], ['prompt' => 'All Branches (Optional)', 'class' => 'form-select']) ?>
                    <?php else: ?>
                        <?= $form->field($model, 'branch_id')->input('number', ['min' => 1, 'placeholder' => 'Optional Branch ID']) ?>
                    <?php endif; ?>
                </div>

                <div class="col-md-4">
                    <?= $form->field($model, 'effective_from')->input('date') ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'effective_to')->input('date') ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'status')->dropDownList([1 => 'Active', 0 => 'Inactive'], ['class' => 'form-select']) ?>
                </div>
            </div>
        </div>
    </div>

    <div class="fx-sticky-bar">
        <?= Html::a('Cancel', ['structures'], ['class' => 'btn btn-ghost']) ?>
        <?= Html::submitButton($model->isNewRecord ? 'Create & Configure Charges' : 'Save Structure', ['class' => 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
