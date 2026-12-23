<?php

use app\models\User;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$isTempMode = !empty($model->is_temporary);
$this->title = $isTempMode ? 'Create Temporary User (24h)' : 'Add User';

$roleList = [];
foreach ($roles as $role) {
    $roleList[$role->name] = ucfirst($role->name);
}

$durationOptions = [
    1 => '1 Hour',
    6 => '6 Hours',
    12 => '12 Hours',
    24 => '24 Hours (Recommended)',
    48 => '48 Hours (2 Days)',
    72 => '72 Hours (3 Days)',
];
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
    --fx-warn-soft: #fef3e2;
    --fx-warn-ink: #92400e;
    --fx-bad-ink: #9f1239;
    --fx-bad-soft: #ffe9ee;
    --fx-bad: #e11d48;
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
    border-radius: 12px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .65rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-split-sec { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.25rem; margin-bottom: 1.75rem; align-items: start; }
@media (min-width: 992px) { .fx-split-sec { grid-template-columns: minmax(220px, 32%) minmax(0, 1fr); gap: 2rem; } }
.fx-split-aside { position: sticky; top: 1.25rem; }
.fx-split-aside h2 { font-size: 1rem; font-weight: 700; margin: 0 0 .35rem; color: var(--fx-ink); display: flex; align-items: center; gap: .45rem; }
.fx-split-aside h2 i { color: var(--fx-brand); }
.fx-split-aside p { font-size: .84rem; color: var(--fx-muted); margin: 0; line-height: 1.5; }
.fx-split-card { background: var(--fx-surface); border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); padding: 1.5rem; }
.fx-sticky-bar { position: sticky; bottom: 1rem; z-index: 20; display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap; padding: .9rem 1.25rem; background: rgba(255,255,255,.92); backdrop-filter: blur(8px); border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 8px 24px rgba(27,27,58,.08); }

.fx .form-label, .fx .control-label { font-size: .78rem; font-weight: 600; color: var(--fx-ink); margin-bottom: .3rem; }
.fx .form-control, .fx .form-select {
    border: 1px solid var(--fx-line); border-radius: 12px;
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
.fx-temp-box {
    background: var(--fx-surface-soft);
    border: 1px solid var(--fx-brand-line);
    border-radius: 14px;
    padding: 1rem 1.1rem;
    margin-top: .75rem;
}
.fx-hidden { display: none; }
</style>

<div class="fx">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Users</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Create a permanent account or a 24-hour temporary user ID that disappears automatically after expiry.</p>
        </div>
        <div class="fx-actions">
            <button type="button" id="btn-generate-temp-creds" class="btn btn-ghost">
                <i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i> Generate 24h Temp ID
            </button>
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Users', ['index'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <?php $form = ActiveForm::begin(); ?>
    <?= $form->errorSummary($model) ?>

    <div class="fx-split-sec">
        <div class="fx-split-aside">
            <h2><i class="fa-solid fa-user-shield" aria-hidden="true"></i>Account &amp; Role</h2>
            <p>Choose a unique username, password, and RBAC role. For 24-hour temporary accounts, email is optional and the account auto-deletes upon expiry.</p>
        </div>
        <div class="fx-split-card">
            <div class="row g-3">
                <div class="col-md-6">
                    <?= $form->field($model, 'username')->textInput(['class' => 'form-control', 'id' => 'usercreateform-username', 'autocomplete' => 'off']) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'email')->textInput(['class' => 'form-control', 'id' => 'usercreateform-email', 'placeholder' => 'Optional for temporary users']) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'password')->textInput(['class' => 'form-control', 'id' => 'usercreateform-password', 'autocomplete' => 'new-password']) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'role')->dropDownList($roleList, ['prompt' => 'Select Role', 'class' => 'form-select']) ?>
                </div>
            </div>

            <div class="fx-temp-box">
                <div class="row g-3 align-items-center">
                    <div class="col-md-7">
                        <div class="form-check form-switch mb-0">
                            <?= Html::activeCheckbox($model, 'is_temporary', [
                                'class' => 'form-check-input',
                                'id' => 'usercreateform-is_temporary',
                                'label' => '<strong>Temporary Account</strong> <span class="text-muted small d-block">Automatically locks out &amp; removes the user ID after the lifespan ends.</span>',
                            ]) ?>
                        </div>
                    </div>
                    <div class="col-md-5 <?= $isTempMode ? '' : 'fx-hidden' ?>" id="temp-duration-wrap">
                        <?= $form->field($model, 'expiry_hours')->dropDownList($durationOptions, [
                            'class' => 'form-select',
                            'id' => 'usercreateform-expiry_hours',
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="fx-sticky-bar">
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-ghost']) ?>
        <?= Html::submitButton('<i class="fa-solid fa-check" aria-hidden="true"></i> Create User', ['class' => 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tempCheckbox = document.getElementById('usercreateform-is_temporary');
    const durationWrap = document.getElementById('temp-duration-wrap');
    const genBtn = document.getElementById('btn-generate-temp-creds');
    const usernameInput = document.getElementById('usercreateform-username');
    const passwordInput = document.getElementById('usercreateform-password');
    const hoursSelect = document.getElementById('usercreateform-expiry_hours');

    function syncTempVisibility() {
        if (!tempCheckbox || !durationWrap) return;
        durationWrap.classList.toggle('fx-hidden', !tempCheckbox.checked);
    }

    function randomToken(len, charset) {
        const bytes = new Uint8Array(len);
        (window.crypto || window.msCrypto).getRandomValues(bytes);
        let out = '';
        for (let i = 0; i < len; i++) {
            out += charset[bytes[i] % charset.length];
        }
        return out;
    }

    if (tempCheckbox) {
        tempCheckbox.addEventListener('change', syncTempVisibility);
        syncTempVisibility();
    }

    if (genBtn) {
        genBtn.addEventListener('click', function () {
            if (tempCheckbox) {
                tempCheckbox.checked = true;
                syncTempVisibility();
            }
            if (hoursSelect) {
                hoursSelect.value = '<?= User::DEFAULT_TEMP_HOURS ?>';
            }
            if (usernameInput) {
                usernameInput.value = 'temp_' + randomToken(6, 'abcdefghjkmnpqrstuvwxyz23456789');
            }
            if (passwordInput) {
                passwordInput.value = randomToken(10, 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789@#');
            }
        });
    }
});
</script>
