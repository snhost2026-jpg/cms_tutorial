<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Add User';

$roleList = [];
foreach ($roles as $role) {
    $roleList[$role->name] = ucfirst($role->name);
}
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
    --fx-bad-ink: #9f1239;
    --fx-bad-soft: #ffe9ee;
    --fx-bad: #e11d48;
    --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx-head {
    display: flex; align-items: flex-end; justify-content: space-between;
    gap: 1rem; flex-wrap: wrap; margin-bottom: 1.25rem;
}
.fx-eyebrow {
    font-size: .72rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: var(--fx-brand); margin-bottom: .25rem;
}
.fx-title { font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; margin: 0; line-height: 1.2; color: var(--fx-ink); }
.fx-sub { font-size: .9rem; color: var(--fx-muted); margin: .25rem 0 0; }
.fx-actions { display: flex; gap: .5rem; flex-wrap: wrap; }

.fx .btn {
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 16px; box-shadow: var(--fx-shadow);
}
.fx-card-h { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-t { font-size: .95rem; font-weight: 700; margin: 0; color: var(--fx-ink); }
.fx-card-b { padding: 1.25rem; }
.fx-card-f {
    display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap;
    padding: 1rem 1.25rem; border-top: 1px solid var(--fx-line); background: var(--fx-surface-soft);
    border-radius: 0 0 16px 16px;
}

.fx .form-label, .fx .control-label { font-size: .78rem; font-weight: 600; color: var(--fx-ink); margin-bottom: .3rem; }
.fx .form-control, .fx .form-select {
    border: 1px solid var(--fx-line); border-radius: 10px;
    font-size: .88rem; color: var(--fx-ink);
}
.fx .form-control:focus, .fx .form-select:focus {
    border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft);
}
.fx .help-block { font-size: .76rem; color: var(--fx-bad-ink); margin-top: .25rem; }
.fx .error-summary {
    background: var(--fx-bad-soft); border: 1px solid var(--fx-bad); color: var(--fx-bad-ink);
    border-radius: 12px; padding: .85rem 1rem; margin-bottom: 1rem; font-size: .85rem;
}
</style>

<div class="fx">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Users</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Create a new system account and assign an initial RBAC role.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Users', ['index'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <div class="fx-card">
        <div class="fx-card-h">
            <h5 class="fx-card-t">Account Credentials &amp; Role</h5>
        </div>
        <?php $form = ActiveForm::begin(); ?>
        <div class="fx-card-b">
            <?= $form->errorSummary($model) ?>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'username')->textInput(['class' => 'form-control']) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'email')->textInput(['class' => 'form-control']) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'password')->passwordInput(['class' => 'form-control']) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'role')->dropDownList($roleList, ['prompt' => 'Select Role', 'class' => 'form-select']) ?>
                </div>
            </div>
        </div>
        <div class="fx-card-f">
            <?= Html::a('Back', ['index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::submitButton('Create User', ['class' => 'btn btn-primary']) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
