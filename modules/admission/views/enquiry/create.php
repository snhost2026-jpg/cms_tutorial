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
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-card-head { padding: .95rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
.fx-card-body { padding: 1.5rem; }
.fx-actions-bar { display: flex; justify-content: flex-end; gap: .5rem; margin-top: 1.25rem; padding-top: 1.25rem; border-top: 1px solid var(--fx-line); }
.fx .form-label { font-size: .82rem; font-weight: 600; color: var(--fx-ink); }
</style>

<div class="fx admission-enquiry-create">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Admissions · Enquiries</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Log a phone or walk-in admission enquiry.</p>
        </div>
        <div>
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to Enquiries', ['index'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <div class="fx-card">
        <div class="fx-card-head">
            <h2>Lead &amp; Contact Information</h2>
        </div>
        <div class="fx-card-body">
            <?php $form = ActiveForm::begin(); ?>
            <?= $form->errorSummary($model, ['class' => 'alert alert-danger rounded-4']) ?>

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

            <div class="fx-actions-bar">
                <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-ghost']) ?>
                <?= Html::submitButton('<i class="fa-solid fa-check me-1" aria-hidden="true"></i> Save Enquiry', ['class' => 'btn btn-primary']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
