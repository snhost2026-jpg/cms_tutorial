<?php

use app\modules\employee\models\Employee;
use app\modules\employee\models\EmployeeInfo;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var Employee $model */
/** @var EmployeeInfo $info */
?>

<style>
.fx-emp-form .fx-split-sec {
    display: grid;
    grid-template-columns: minmax(220px, 32%) minmax(0, 1fr);
    gap: 1.5rem 2rem;
    padding-bottom: 1.75rem;
    margin-bottom: 1.75rem;
    border-bottom: 1px solid var(--fx-line, #e8e6f0);
    align-items: start;
}
.fx-emp-form .fx-split-sec:last-of-type { border-bottom: 0; margin-bottom: 1rem; }
.fx-emp-form .fx-split-aside { position: sticky; top: 1rem; }
.fx-emp-form .fx-split-title {
    font-size: 1rem; font-weight: 700; color: var(--fx-ink, #1b1b3a);
    display: flex; align-items: center; gap: .5rem; margin: 0 0 .35rem;
}
.fx-emp-form .fx-split-title i { color: var(--fx-brand, #5b3fd9); }
.fx-emp-form .fx-split-desc { font-size: .84rem; color: var(--fx-muted, #6b6a80); line-height: 1.5; margin: 0; }
.fx-emp-form .fx-split-card {
    background: var(--fx-surface, #ffffff);
    border: 1px solid var(--fx-line, #e8e6f0);
    border-radius: 16px;
    padding: 1.35rem 1.5rem;
    box-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 8px 24px -14px rgba(27, 27, 58, .12);
}
.fx-emp-form .form-label,
.fx-emp-form .control-label {
    font-size: .78rem; font-weight: 600; color: var(--fx-ink, #1b1b3a); margin-bottom: .3rem;
}
.fx-emp-form .form-control,
.fx-emp-form .form-select {
    border: 1px solid var(--fx-line, #e8e6f0); border-radius: 10px;
    font-size: .88rem; color: var(--fx-ink, #1b1b3a);
}
.fx-emp-form .form-control:focus,
.fx-emp-form .form-select:focus {
    border-color: var(--fx-brand, #5b3fd9); box-shadow: 0 0 0 3px var(--fx-brand-soft, #f1eeff);
}
.fx-emp-form .help-block { font-size: .76rem; color: var(--fx-bad-ink, #9f1239); margin-top: .25rem; }
.fx-emp-form .fx-sticky-bar {
    position: sticky; bottom: 1rem; z-index: 20;
    display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap;
    padding: .9rem 1.25rem; border-radius: 14px;
    background: rgba(255, 255, 255, .94); backdrop-filter: blur(8px);
    border: 1px solid var(--fx-line, #e8e6f0);
    box-shadow: 0 8px 24px -8px rgba(27, 27, 58, .14);
}
@media (max-width: 991.98px) {
    .fx-emp-form .fx-split-sec { grid-template-columns: 1fr; gap: .85rem; }
    .fx-emp-form .fx-split-aside { position: static; }
}
</style>

<div class="fx-emp-form">
    <?php $form = ActiveForm::begin(); ?>

    <section class="fx-split-sec">
        <div class="fx-split-aside">
            <h2 class="fx-split-title"><i class="fa-solid fa-briefcase" aria-hidden="true"></i> Employment Details</h2>
            <p class="fx-split-desc">
                <?php if ($model->isNewRecord): ?>
                    Employee ID will be generated automatically when this record is saved.
                <?php else: ?>
                    Employee ID: <strong><?= Html::encode($model->emp_master_id) ?></strong>. Classification, department, and status.
                <?php endif; ?>
            </p>
        </div>
        <div class="fx-split-card">
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($info, 'employee_code')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($info, 'emp_application_no')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($info, 'employee_type')->dropDownList(EmployeeInfo::getTypeOptions(), ['prompt' => 'Select employee type']) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'designation')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'department')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($info, 'emp_joining_date')->input('date') ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'is_status')->dropDownList(Employee::getStatusOptions()) ?>
                </div>
            </div>
        </div>
    </section>

    <section class="fx-split-sec">
        <div class="fx-split-aside">
            <h2 class="fx-split-title"><i class="fa-solid fa-id-card" aria-hidden="true"></i> Personal Information</h2>
            <p class="fx-split-desc">Identity, demographic, and government ID records.</p>
        </div>
        <div class="fx-split-card">
            <div class="row">
                <div class="col-md-3">
                    <?= $form->field($info, 'emp_title')->dropDownList(EmployeeInfo::titleOptions(), ['prompt' => 'Select title']) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($info, 'emp_first_name')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($info, 'emp_middle_name')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($info, 'emp_last_name')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <?= $form->field($info, 'emp_gender')->dropDownList(EmployeeInfo::genderOptions(), ['prompt' => 'Select gender']) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($info, 'emp_dob')->input('date') ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($info, 'emp_birthplace')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($info, 'emp_religion')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($info, 'emp_aadhaar')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
        </div>
    </section>

    <section class="fx-split-sec">
        <div class="fx-split-aside">
            <h2 class="fx-split-title"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Contact and Address</h2>
            <p class="fx-split-desc">Phone numbers, email address, and residential details.</p>
        </div>
        <div class="fx-split-card">
            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_mobile_no')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_whatsapp_no')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_email_id')->input('email', ['maxlength' => true]) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <?= $form->field($info, 'address_line')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'city')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'state')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'pincode')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
        </div>
    </section>

    <section class="fx-split-sec">
        <div class="fx-split-aside">
            <h2 class="fx-split-title"><i class="fa-solid fa-users" aria-hidden="true"></i> Family Details</h2>
            <p class="fx-split-desc">Parents and local guardian contact information.</p>
        </div>
        <div class="fx-split-card">
            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_father_name')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_father_mobile')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_father_whatsapp')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($info, 'emp_father_email')->input('email', ['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($info, 'emp_father_occupation')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_mother_name')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_mother_mobile')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_mother_whatsapp')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($info, 'emp_mother_email')->input('email', ['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($info, 'emp_mother_occupation')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_guardian_name')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_guardian_relation')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-4">
                    <?= $form->field($info, 'emp_guardian_mobile')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
        </div>
    </section>

    <section class="fx-split-sec">
        <div class="fx-split-aside">
            <h2 class="fx-split-title"><i class="fa-solid fa-phone-volume" aria-hidden="true"></i> Prior Work &amp; Emergency</h2>
            <p class="fx-split-desc">Previous employment background and urgent contact person.</p>
        </div>
        <div class="fx-split-card">
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($info, 'previous_employer_name')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($info, 'previous_designation')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($info, 'emergency_contact_name')->textInput(['maxlength' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($info, 'emergency_contact_phone')->textInput(['maxlength' => true]) ?>
                </div>
            </div>
        </div>
    </section>

    <div class="fx-sticky-bar">
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-ghost']) ?>
        <?= Html::submitButton($model->isNewRecord ? 'Create Employee' : 'Save Changes', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
