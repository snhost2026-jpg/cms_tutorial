<?php

use app\modules\admission\models\AdmissionApplication;
use app\modules\student\models\StuInfo;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\admission\models\AdmissionApplication */
/* @var $lists array */

$form = ActiveForm::begin(['options' => ['class' => 'fx-split-form']]);
?>

<style>
.fx-split-form .fx-split-sec {
    display: grid;
    grid-template-columns: minmax(220px, 32%) minmax(0, 1fr);
    gap: 1.5rem 2rem;
    padding-bottom: 1.75rem;
    margin-bottom: 1.75rem;
    border-bottom: 1px solid var(--fx-line, #e8e6f0);
    align-items: start;
}
.fx-split-form .fx-split-sec:last-of-type { border-bottom: 0; margin-bottom: 1rem; }
.fx-split-form .fx-split-aside { position: sticky; top: 1rem; }
.fx-split-form .fx-split-title {
    font-size: 1rem; font-weight: 700; color: var(--fx-ink, #1b1b3a);
    display: flex; align-items: center; gap: .5rem; margin: 0 0 .35rem;
}
.fx-split-form .fx-split-title i { color: var(--fx-brand, #5b3fd9); }
.fx-split-form .fx-split-desc { font-size: .84rem; color: var(--fx-muted, #6b6a80); line-height: 1.5; margin: 0; }
.fx-split-form .fx-split-card {
    background: #fff; border: 1px solid var(--fx-line, #e8e6f0);
    border-radius: 16px; padding: 1.35rem 1.5rem;
    box-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 8px 24px -14px rgba(27, 27, 58, .12);
}
.fx-split-form .fx-sticky-bar {
    position: sticky; bottom: 1rem; z-index: 20;
    display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap;
    padding: .9rem 1.25rem; border-radius: 14px;
    background: rgba(255, 255, 255, .94); backdrop-filter: blur(8px);
    border: 1px solid var(--fx-line, #e8e6f0);
    box-shadow: 0 8px 24px -8px rgba(27, 27, 58, .14);
}
@media (max-width: 991.98px) {
    .fx-split-form .fx-split-sec { grid-template-columns: 1fr; gap: .85rem; }
    .fx-split-form .fx-split-aside { position: static; }
}
</style>

<?= $form->errorSummary($model, ['class' => 'alert alert-danger rounded-4']) ?>
<?= Html::activeHiddenInput($model, 'enquiry_id') ?>

<!-- Applicant Information -->
<section class="fx-split-sec">
    <div class="fx-split-aside">
        <h2 class="fx-split-title"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i> Applicant Information</h2>
        <p class="fx-split-desc">Student name, demographics, contact channels, admission date, and review status.</p>
    </div>
    <div class="fx-split-card">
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
</section>

<!-- Class Placement -->
<section class="fx-split-sec">
    <div class="fx-split-aside">
        <h2 class="fx-split-title"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i> Class Placement</h2>
        <p class="fx-split-desc">Target course, batch, and section for enrollment.</p>
    </div>
    <div class="fx-split-card">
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
</section>

<!-- Family & Previous School -->
<section class="fx-split-sec">
    <div class="fx-split-aside">
        <h2 class="fx-split-title"><i class="fa-solid fa-users" aria-hidden="true"></i> Family &amp; Background</h2>
        <p class="fx-split-desc">Parent/guardian details, residential address, previous school, and internal notes.</p>
    </div>
    <div class="fx-split-card">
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
</section>

<div class="fx-sticky-bar">
    <?= Html::a('Cancel', $model->isNewRecord ? ['index'] : ['view', 'id' => $model->id], ['class' => 'btn btn-ghost']) ?>
    <?= Html::submitButton($model->isNewRecord ? '<i class="fa-solid fa-check me-1" aria-hidden="true"></i> Create Application' : '<i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i> Save Changes', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
