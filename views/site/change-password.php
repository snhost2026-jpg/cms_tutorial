<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Change Password';
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface: #ffffff;
    --fx-surface-soft: #f8f7fc;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;
    --fx-ok-soft: #e6f7ef;
    --fx-ok-ink: #046c4e;
    --fx-bad: #e11d48;
    --fx-bad-soft: #ffe9ee;
    --fx-bad-ink: #9f1239;
    --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
    max-width: 700px;
    margin: 0 auto;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx-head { margin-bottom: 1.25rem; }
.fx-eyebrow {
    font-size: .72rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: var(--fx-brand); margin-bottom: .25rem;
}
.fx-title { font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; margin: 0; line-height: 1.2; color: var(--fx-ink); }
.fx-sub { font-size: .9rem; color: var(--fx-muted); margin: .25rem 0 0; }

.fx .btn {
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 16px; box-shadow: var(--fx-shadow);
}
.fx-card-h { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-t { font-size: .95rem; font-weight: 700; margin: 0; color: var(--fx-ink); }
.fx-card-b { padding: 1.25rem; }
.fx-card-f {
    display: flex; justify-content: flex-end; gap: .6rem;
    padding: 1rem 1.25rem; border-top: 1px solid var(--fx-line); background: var(--fx-surface-soft);
    border-radius: 0 0 16px 16px;
}

.fx-alert {
    display: flex; align-items: center; gap: .6rem; padding: .75rem 1rem;
    border-radius: 12px; font-size: .875rem; font-weight: 500;
    border: 1px solid var(--fx-line); margin-bottom: 1rem;
}
.fx-alert-success { background: var(--fx-ok-soft); border-color: var(--fx-ok); color: var(--fx-ok-ink); }

.fx .form-label, .fx .control-label { font-size: .78rem; font-weight: 600; color: var(--fx-ink); margin-bottom: .3rem; }
.fx .form-control {
    border: 1px solid var(--fx-line); border-radius: 10px;
    font-size: .88rem; color: var(--fx-ink);
}
.fx .form-control:focus { border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft); }
.fx .help-block { font-size: .76rem; color: var(--fx-bad-ink); margin-top: .25rem; }
.fx .error-summary {
    background: var(--fx-bad-soft); border: 1px solid var(--fx-bad); color: var(--fx-bad-ink);
    border-radius: 12px; padding: .85rem 1rem; margin-bottom: 1rem; font-size: .85rem;
}
</style>

<div class="fx site-change-password">
    <div class="fx-head">
        <div class="fx-eyebrow">Account</div>
        <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
        <p class="fx-sub">Update your account password to keep your access secure.</p>
    </div>

    <?php if (Yii::$app->session->hasFlash('success')): ?>
        <div class="fx-alert fx-alert-success" role="alert">
            <span><?= Yii::$app->session->getFlash('success') ?></span>
        </div>
    <?php endif; ?>

    <div class="fx-card">
        <div class="fx-card-h">
            <h5 class="fx-card-t">Password Credentials</h5>
        </div>
        <?php $form = ActiveForm::begin(); ?>
        <div class="fx-card-b">
            <?= $form->errorSummary($model) ?>

            <div class="row">
                <div class="col-md-12">
                    <?= $form->field($model, 'current_password')->passwordInput(['maxlength' => true, 'class' => 'form-control']) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'new_password')->passwordInput(['maxlength' => true, 'class' => 'form-control']) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'confirm_password')->passwordInput(['maxlength' => true, 'class' => 'form-control']) ?>
                </div>
            </div>
        </div>
        <div class="fx-card-f">
            <?= Html::submitButton('Update Password', ['class' => 'btn btn-primary']) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
