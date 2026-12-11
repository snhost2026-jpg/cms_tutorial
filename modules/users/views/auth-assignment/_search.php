<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\users\models\AuthAssignmentSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<style>
.fx-aa-search {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface: #ffffff;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    color: var(--fx-ink);
    margin-bottom: 1rem;
}
.fx-aa-search .form-control {
    border: 1px solid var(--fx-line);
    border-radius: 12px;
    font-size: .86rem;
    color: var(--fx-ink);
}
.fx-aa-search .form-control:focus {
    border-color: var(--fx-brand);
    box-shadow: 0 0 0 3px var(--fx-brand-soft);
}
.fx-aa-search .btn {
    border-radius: 8px;
    font-weight: 600;
    font-size: .8rem;
    padding: .35rem .7rem;
}
.fx-aa-search .btn-primary {
    background: var(--fx-brand);
    border-color: var(--fx-brand);
    color: #fff;
}
.fx-aa-search .btn-primary:hover {
    background: var(--fx-brand-dark);
    border-color: var(--fx-brand-dark);
}
.fx-aa-search .btn-ghost {
    background: var(--fx-surface);
    border: 1px solid var(--fx-line);
    color: var(--fx-ink);
}
.fx-aa-search .btn-ghost:hover {
    background: var(--fx-brand-soft);
    border-color: var(--fx-brand-line);
    color: var(--fx-brand);
}
</style>

<div class="fx fx-aa-search auth-assignment-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <?= $form->field($model, 'item_name')->textInput(['placeholder' => 'Search by Role/Permission name', 'class' => 'form-control form-control-sm'])->label(false) ?>
        </div>
        <div class="col-md-5">
            <?= $form->field($model, 'user_id')->textInput(['placeholder' => 'Search by User ID or Username', 'class' => 'form-control form-control-sm'])->label(false) ?>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <?= Html::submitButton('Search', ['class' => 'btn btn-primary btn-sm flex-grow-1 justify-content-center']) ?>
            <?= Html::a('Reset', ['index'], ['class' => 'btn btn-ghost btn-sm']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
