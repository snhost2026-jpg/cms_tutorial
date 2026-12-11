<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Login - ' . Yii::$app->name;
?>

<style>
.fx-login {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface: #ffffff;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-bad: #e11d48;
    --fx-bad-soft: #ffe9ee;
    --fx-bad-ink: #9f1239;
    --fx-info: #0284c7;
    --fx-info-soft: #e6f4fb;
    --fx-info-ink: #075985;
    color: var(--fx-ink);
    padding: 1.75rem 1.5rem;
}
.fx-login *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx-login-title { font-size: 1.25rem; font-weight: 700; letter-spacing: -.02em; margin: 0 0 .25rem; text-align: center; color: var(--fx-ink); }
.fx-login-sub { font-size: .86rem; color: var(--fx-muted); text-align: center; margin: 0 0 1.35rem; }

.fx-login .form-label, .fx-login .control-label { font-size: .78rem; font-weight: 600; color: var(--fx-ink); margin-bottom: .3rem; }
.fx-login .form-control {
    border: 1px solid var(--fx-line); border-radius: 10px;
    font-size: .9rem; color: var(--fx-ink); padding: .55rem .8rem;
}
.fx-login .form-control:focus { border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft); }
.fx-login .help-block { font-size: .76rem; color: var(--fx-bad-ink); margin-top: .25rem; }

.fx-login .btn {
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .58rem 1rem; display: inline-flex; align-items: center; justify-content: center; gap: .45rem;
}
.fx-login .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx-login .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx-login .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx-login .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-login-alert {
    padding: .7rem .9rem; border-radius: 10px; font-size: .84rem; font-weight: 500;
    border: 1px solid var(--fx-line); margin-bottom: 1rem;
}
.fx-login-alert-bad  { background: var(--fx-bad-soft); border-color: var(--fx-bad); color: var(--fx-bad-ink); }
.fx-login-alert-info { background: var(--fx-info-soft); border-color: var(--fx-info); color: var(--fx-info-ink); }
.fx-login-sep { border-top: 1px solid var(--fx-line); margin: 1.35rem 0 1.1rem; }
</style>

<div class="fx-login site-login">
    <h2 class="fx-login-title"><?= Html::encode(Yii::$app->name) ?> Login</h2>
    <p class="fx-login-sub">Enter your credentials to continue</p>

    <?php if (Yii::$app->session->hasFlash('error')): ?>
        <div class="fx-login-alert fx-login-alert-bad" role="alert">
            <?= Yii::$app->session->getFlash('error') ?>
        </div>
    <?php endif; ?>

    <?php if (Yii::$app->session->hasFlash('info')): ?>
        <div class="fx-login-alert fx-login-alert-info" role="alert">
            <?= Yii::$app->session->getFlash('info') ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($showOtpField)): ?>

        <div class="fx-login-alert fx-login-alert-info text-center">
            A 6-digit OTP has been sent to your registered email address. Please check your inbox or spam folder.
        </div>

        <?php $form = ActiveForm::begin(); ?>

            <?= Html::hiddenInput('login_step', 'otp') ?>

            <?= $form->field($model, 'otp')->textInput([
                'maxlength' => 6,
                'placeholder' => 'Enter 6-digit OTP',
                'autocomplete' => 'off',
                'class' => 'form-control',
            ]) ?>

            <div class="form-group mt-3 mb-0">
                <?= Html::submitButton('Verify OTP', ['class' => 'btn btn-primary w-100']) ?>
            </div>

        <?php ActiveForm::end(); ?>

    <?php else: ?>

        <?php $form = ActiveForm::begin(); ?>

            <?= Html::hiddenInput('login_step', 'credentials') ?>

            <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'class' => 'form-control']) ?>

            <?= $form->field($model, 'password')->passwordInput(['class' => 'form-control']) ?>

            <?= $form->field($model, 'rememberMe')->checkbox() ?>

            <div class="form-group mt-3 mb-0">
                <?= Html::submitButton('Login', ['class' => 'btn btn-primary w-100']) ?>
            </div>

        <?php ActiveForm::end(); ?>

    <?php endif; ?>

    <div class="fx-login-sep"></div>
    <div class="text-center">
        <p class="text-muted small mb-2">Looking for a new admission?</p>
        <?= Html::a('<i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Submit Admission Enquiry', ['/admission/enquiry/public'], [
            'class' => 'btn btn-ghost w-100',
        ]) ?>
    </div>
</div>
