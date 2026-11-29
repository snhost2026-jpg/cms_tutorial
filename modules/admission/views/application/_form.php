<?php

use app\modules\admission\models\AdmissionApplication;
use app\modules\student\models\StuInfo;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\admission\models\AdmissionApplication */
/* @var $lists array */

$form = ActiveForm::begin();
?>

<?= $form->errorSummary($model, ['class' => 'alert alert-danger shadow-sm']) ?>
<?= Html::activeHiddenInput($model, 'enquiry_id') ?>

<!-- Applicant Information -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <h5 class="fw-bold mb-0 text-dark">
            <i class="fa-solid fa-user-graduate text-primary me-2"></i>Applicant Information
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-4">
                <?= $form->field($model, 'first_name')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'middle_name')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'last_name')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'gender')->dropDownList(StuInfo::genderOptions(), ['prompt' => '— Select —', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'dob')->input('date', ['class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'phone')->input('tel', ['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'whatsapp_no')->input('tel', ['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'email')->input('email', ['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'admission_date')->input('date', ['class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
                <?php if ($model->status === AdmissionApplication::STATUS_ENROLLED): ?>
                    <?= $form->field($model, 'status')->dropDownList(AdmissionApplication::statusOptions(), ['class' => 'form-select', 'disabled' => true]) ?>
                <?php else: ?>
                    <?= $form->field($model, 'status')->dropDownList([
                        AdmissionApplication::STATUS_PENDING => 'Pending Review',
                        AdmissionApplication::STATUS_APPROVED => 'Approved',
                        AdmissionApplication::STATUS_REJECTED => 'Rejected',
                    ], ['class' => 'form-select']) ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Class Placement -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <h5 class="fw-bold mb-0 text-dark">
            <i class="fa-solid fa-graduation-cap text-success me-2"></i>Class Placement
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-4">
                <?= $form->field($model, 'course_id')->dropDownList($lists['course'], ['prompt' => '— Select Course —', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'batch_id')->dropDownList($lists['batch'], ['prompt' => '— Select Batch —', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'section_id')->dropDownList($lists['section'], ['prompt' => '— Select Section —', 'class' => 'form-select']) ?>
            </div>
        </div>
    </div>
</div>

<!-- Family & Previous School -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <h5 class="fw-bold mb-0 text-dark">
            <i class="fa-solid fa-users text-info me-2"></i>Family, Address &amp; Previous School
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-md-3">
                <?= $form->field($model, 'father_name')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'father_mobile')->input('tel', ['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'mother_name')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'guardian_name')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>

            <div class="col-md-5">
                <?= $form->field($model, 'address_line')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'city')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-2">
                <?= $form->field($model, 'state')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-2">
                <?= $form->field($model, 'pincode')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>

            <div class="col-md-5">
                <?= $form->field($model, 'prev_school_name')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'prev_class')->textInput(['maxlength' => true, 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'remarks')->textarea(['rows' => 1, 'class' => 'form-control']) ?>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mb-4">
    <?= Html::submitButton($model->isNewRecord ? '<i class="fa-solid fa-check me-1"></i> Create Application' : '<i class="fa-solid fa-floppy-disk me-1"></i> Save Changes', ['class' => 'btn btn-primary px-4']) ?>
    <?= Html::a('<i class="fa-solid fa-xmark me-1"></i> Cancel', $model->isNewRecord ? ['index'] : ['view', 'id' => $model->id], ['class' => 'btn btn-outline-secondary px-4']) ?>
</div>

<?php ActiveForm::end(); ?>
