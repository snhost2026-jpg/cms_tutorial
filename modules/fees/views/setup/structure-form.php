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

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <h5 class="fw-bold mb-0"><?= Html::encode($this->title) ?></h5>
    </div>
    <div class="card-body p-4">
        <?php $form = ActiveForm::begin(); ?>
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

            <div class="col-md-3">
                <?php if (!empty($lists['academic_session'])): ?>
                    <?= $form->field($model, 'academic_session_id')->dropDownList($lists['academic_session'], ['class' => 'form-select']) ?>
                <?php else: ?>
                    <?= $form->field($model, 'academic_session_id')->input('number', ['min' => 1]) ?>
                <?php endif; ?>
            </div>
            <div class="col-md-3">
                <?php if (!empty($lists['course'])): ?>
                    <?= $form->field($model, 'course_id')->dropDownList($lists['course'], ['prompt' => 'Select Course', 'id' => 'fs-course-id', 'class' => 'form-select']) ?>
                <?php else: ?>
                    <?= $form->field($model, 'course_id')->input('number', ['min' => 1, 'id' => 'fs-course-id']) ?>
                <?php endif; ?>
            </div>
            <div class="col-md-3">
                <?php if (!empty($lists['batch'])): ?>
                    <?= $form->field($model, 'batch_id')->dropDownList($lists['batch'], ['prompt' => 'All Batches (Optional)', 'id' => 'fs-batch-id', 'class' => 'form-select']) ?>
                <?php else: ?>
                    <?= $form->field($model, 'batch_id')->input('number', ['min' => 1, 'placeholder' => 'Optional Batch ID']) ?>
                <?php endif; ?>
            </div>
            <div class="col-md-3">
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

        <div class="d-flex justify-content-end gap-2 mt-4">
            <?= Html::a('Cancel', ['structures'], ['class' => 'btn btn-outline-secondary']) ?>
            <?= Html::submitButton($model->isNewRecord ? 'Create & Configure Charges' : 'Save Structure', ['class' => 'btn btn-primary']) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
