<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\admission\models\AdmissionEnquiry */
/* @var $lists array */

$this->title = 'Add Enquiry';
$this->params['breadcrumbs'][] = ['label' => 'Admissions', 'url' => ['/admission/application/index']];
$this->params['breadcrumbs'][] = ['label' => 'Enquiries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admission-enquiry-create">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="fa-solid fa-plus-circle text-primary me-2"></i><?= Html::encode($this->title) ?>
            </h3>
            <p class="text-muted small mb-0">Log a phone or walk-in admission enquiry.</p>
        </div>
        <div>
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1"></i> Back to Enquiries', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <?php $form = ActiveForm::begin(); ?>
            <?= $form->errorSummary($model, ['class' => 'alert alert-danger shadow-sm']) ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <?= $form->field($model, 'student_name')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'phone')->input('tel', ['maxlength' => true, 'class' => 'form-control']) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'email')->input('email', ['maxlength' => true, 'class' => 'form-control']) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'guardian_name')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'course_id')->dropDownList($lists['course'], ['prompt' => '— Select Course —', 'class' => 'form-select']) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'previous_school')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($model, 'follow_up_date')->input('date', ['class' => 'form-control']) ?>
                </div>
                <div class="col-md-8">
                    <?= $form->field($model, 'message')->textarea(['rows' => 2, 'class' => 'form-control']) ?>
                </div>
            </div>

            <div class="d-flex gap-2 mt-3">
                <?= Html::submitButton('<i class="fa-solid fa-check me-1"></i> Save Enquiry', ['class' => 'btn btn-primary px-4']) ?>
                <?= Html::a('<i class="fa-solid fa-xmark me-1"></i> Cancel', ['index'], ['class' => 'btn btn-outline-secondary px-4']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
