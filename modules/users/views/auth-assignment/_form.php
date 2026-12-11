<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\users\models\AuthAssignment */
/* @var $form yii\widgets\ActiveForm */
/* @var $itemsList array */
/* @var $usersList array */

$isCreate = $model->isNewRecord;
?>

<style>
.fx-aa-form .fx-note-box {
    background: var(--fx-surface-soft, #f8f7fc);
    border: 1px solid var(--fx-line, #e8e6f0);
    border-radius: 12px;
    padding: 1rem;
    margin-top: 1rem;
}
.fx-aa-form .fx-note-t {
    font-size: .74rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .06em; color: var(--fx-muted, #6b6a80); margin-bottom: .5rem;
}
.fx-aa-form .fx-note-list {
    font-size: .82rem; color: var(--fx-muted, #6b6a80);
    line-height: 1.6; margin-bottom: 0; padding-left: 1.15rem;
}
.fx-aa-form #auth-item-selector {
    border-radius: 12px;
    border: 1px solid var(--fx-line, #e8e6f0);
}
</style>

<div class="auth-assignment-form fx-aa-form">

    <?php $form = ActiveForm::begin(['id' => 'auth-assignment-form']); ?>

    <div class="row g-3">
        <div class="col-md-5">
            <?php if (!empty($usersList)): ?>
                <?= $form->field($model, 'user_id')->dropDownList($usersList, [
                    'prompt' => '-- Select User --',
                    'class' => 'form-select',
                    'disabled' => !$isCreate,
                ]) ?>
            <?php else: ?>
                <?= $form->field($model, 'user_id')->textInput(['maxlength' => 64, 'class' => 'form-control', 'placeholder' => 'Enter user ID']) ?>
            <?php endif; ?>

            <div class="fx-note-box">
                <h6 class="fx-note-t"><i class="fa-solid fa-circle-info me-1" aria-hidden="true"></i> CMS Access Rules</h6>
                <ul class="fx-note-list">
                    <li><strong>Roles:</strong> Assign complete pre-defined roles (e.g. <code>SuperAdmin</code>, <code>Employee</code>, <code>bde</code>).</li>
                    <li><strong>Page Routes:</strong> Grant access to specific pages or entire controller sections (e.g. <code>/sales/*</code>, <code>/sales/lead/index</code>).</li>
                    <li><strong>Multi-Select:</strong> Hold <kbd>Ctrl</kbd> (or <kbd>Cmd</kbd>) to select multiple items at once.</li>
                </ul>
            </div>
        </div>

        <div class="col-md-7">
            <?php if ($isCreate): ?>
                <div class="mb-3">
                    <label class="form-label fw-bold">Select Roles, Permissions &amp; Page Routes <span class="text-danger">*</span></label>
                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                        <span class="small text-muted">Hold Ctrl to select multiple:</span>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-ghost btn-sm" onclick="filterItems('')">All</button>
                            <button type="button" class="btn btn-ghost btn-sm" onclick="filterItems('Page Access: Sales')">Sales</button>
                            <button type="button" class="btn btn-ghost btn-sm" onclick="filterItems('Page Access: Financial')">Finance</button>
                            <button type="button" class="btn btn-ghost btn-sm" onclick="filterItems('System Roles')">Roles</button>
                        </div>
                    </div>
                    <?= Html::dropDownList('AuthAssignment[item_names][]', [], $itemsList, [
                        'id' => 'auth-item-selector',
                        'multiple' => true,
                        'class' => 'form-select font-monospace small',
                        'size' => 16,
                    ]) ?>
                </div>
            <?php else: ?>
                <div class="mb-3">
                    <?= $form->field($model, 'item_name')->dropDownList($itemsList, [
                        'prompt' => '-- Select Role, Permission or Page Route --',
                        'class' => 'form-select font-monospace small',
                    ]) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-ghost']) ?>
        <?= Html::submitButton($isCreate ? '<i class="fa-solid fa-check" aria-hidden="true"></i> Save Selected Assignments' : '<i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Update Assignment', [
            'class' => 'btn btn-primary px-4',
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<script>
function filterItems(keyword) {
    var select = document.getElementById('auth-item-selector');
    if (!select) return;
    var optgroups = select.getElementsByTagName('optgroup');
    for (var i = 0; i < optgroups.length; i++) {
        var og = optgroups[i];
        if (!keyword || og.label.toLowerCase().includes(keyword.toLowerCase())) {
            og.style.display = '';
        } else {
            og.style.display = 'none';
        }
    }
}
</script>
