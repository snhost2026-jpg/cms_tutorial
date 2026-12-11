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
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .6rem 1.15rem; min-height: 42px; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .4rem .8rem; min-height: 36px; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-public-hero {
    padding: 1.75rem 2rem;
    background: var(--fx-brand-soft);
    border-bottom: 1px solid var(--fx-brand-line);
}
.fx-eyebrow { margin-bottom: .3rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-public-body { padding: 2rem; }
.fx-form-section { margin-bottom: 1.25rem; padding-bottom: .5rem; border-bottom: 1px solid var(--fx-line); font-size: .75rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--fx-muted); }
.fx .form-label { font-size: .82rem; font-weight: 600; color: var(--fx-ink); }
.fx-public-foot { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; margin-top: 1.5rem; padding-top: 1.25rem; border-top: 1px solid var(--fx-line); }
</style>

<div class="fx admission-enquiry-public py-2">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="fx-card">
                <div class="fx-public-hero">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <div>
                            <div class="fx-eyebrow"><?= Html::encode(Yii::$app->name) ?> · Admissions</div>
                            <h1 class="fx-title">Admission Enquiry</h1>
                            <p class="fx-sub">Submit your details below and our admissions team will contact you shortly.</p>
                        </div>
                        <?php if (Yii::$app->user->isGuest): ?>
                            <?= Html::a('<i class="fa-solid fa-right-to-bracket me-1" aria-hidden="true"></i> Member Login', ['/site/login'], ['class' => 'btn btn-ghost btn-sm']) ?>
                        <?php else: ?>
                            <?= Html::a('<i class="fa-solid fa-list me-1" aria-hidden="true"></i> View All Enquiries', ['index'], ['class' => 'btn btn-ghost btn-sm']) ?>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="fx-public-body">
                    <?php $form = ActiveForm::begin(); ?>

                    <?= $form->errorSummary($model, ['class' => 'alert alert-danger rounded-4']) ?>

                    <div class="fx-form-section">Student &amp; Contact Details</div>
                    <div class="row g-3 mb-4">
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
                    </div>

                    <div class="fx-form-section">Program Interest</div>
                    <div class="row g-3">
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

                    <div class="fx-public-foot">
                        <small class="text-muted"><i class="fa-solid fa-shield-halved me-1" aria-hidden="true"></i>Your information is kept confidential.</small>
                        <?= Html::submitButton('<i class="fa-solid fa-paper-plane me-1" aria-hidden="true"></i> Submit Enquiry', ['class' => 'btn btn-primary']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
