<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\admission\models\AdmissionEnquiry */
/* @var $lists array */

$this->title = 'Admission Enquiry';
$this->params['breadcrumbs'] = Yii::$app->user->isGuest
    ? [$this->title]
    : [['label' => 'Enquiries', 'url' => ['index']], 'Public Enquiry Form'];
?>
<div class="admission-enquiry-public py-2">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header text-white p-4" style="background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <h3 class="fw-bold mb-1"><i class="fa-solid fa-paper-plane me-2"></i>Admission Enquiry</h3>
                            <p class="mb-0 opacity-75 small">Submit your details below and our admissions team will contact you shortly.</p>
                        </div>
                        <?php if (Yii::$app->user->isGuest): ?>
                            <?= Html::a('<i class="fa-solid fa-right-to-bracket me-1"></i> Member Login', ['/site/login'], ['class' => 'btn btn-light btn-sm rounded-pill px-3 fw-semibold text-primary']) ?>
                        <?php else: ?>
                            <?= Html::a('<i class="fa-solid fa-list me-1"></i> View All Enquiries', ['index'], ['class' => 'btn btn-light btn-sm rounded-pill px-3 fw-semibold text-primary']) ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card-body p-4 p-lg-5">
                    <?php $form = ActiveForm::begin(); ?>

                    <?= $form->errorSummary($model, ['class' => 'alert alert-danger shadow-sm']) ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <?= $form->field($model, 'student_name')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Full name of student']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'phone')->input('tel', ['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'e.g. 9876543210']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'email')->input('email', ['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Optional email address']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'guardian_name')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Parent / Guardian name (optional)']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'course_id')->dropDownList($lists['course'], ['prompt' => '— Select Course / Program —', 'class' => 'form-select']) ?>
                        </div>
                        <div class="col-md-6">
                            <?= $form->field($model, 'previous_school')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Current / previous school (optional)']) ?>
                        </div>
                        <div class="col-12">
                            <?= $form->field($model, 'message')->textarea(['rows' => 3, 'class' => 'form-control', 'placeholder' => 'Any questions about fees, timings, batch, or admission process...']) ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4 pt-2 border-top flex-wrap gap-2">
                        <small class="text-muted"><i class="fa-solid fa-shield-halved me-1"></i>Your information is kept confidential.</small>
                        <?= Html::submitButton('<i class="fa-solid fa-paper-plane me-1"></i> Submit Enquiry', ['class' => 'btn btn-primary px-4 rounded-pill fw-semibold']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
