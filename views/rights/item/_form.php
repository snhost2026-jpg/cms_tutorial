<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
use mdm\admin\components\RouteRule;
use mdm\admin\AutocompleteAsset;
use yii\helpers\Json;
use mdm\admin\components\Configs;

/* @var $this yii\web\View */
/* @var $model mdm\admin\models\AuthItem */
/* @var $form yii\bootstrap5\ActiveForm */
/* @var $context mdm\admin\components\ItemController */

$context = $this->context;
$labels = $context->labels();
$rules = Configs::authManager()->getRules();
unset($rules[RouteRule::RULE_NAME]);
$source = Json::htmlEncode(array_keys($rules));

$js = <<<JS
    $('#rule_name').autocomplete({
        source: $source,
    });
JS;
AutocompleteAsset::register($this);
$this->registerJs($js);
?>

<style>
.fx-item-form .fx-card {
    background: var(--fx-surface, #ffffff);
    border: 1px solid var(--fx-line, #e8e6f0);
    border-radius: 18px;
    box-shadow: var(--fx-shadow, 0 1px 2px rgba(27, 27, 58, .04));
}
.fx-item-form .fx-card-b { padding: 1.25rem; }
.fx-item-form .fx-card-f {
    display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap;
    padding: 1rem 1.25rem; border-top: 1px solid var(--fx-line, #e8e6f0);
    background: var(--fx-surface-soft, #f8f7fc); border-radius: 0 0 16px 16px;
}
.fx-item-form .form-label { font-size: .78rem; font-weight: 600; color: var(--fx-ink, #1b1b3a); margin-bottom: .3rem; }
.fx-item-form .form-control {
    border: 1px solid var(--fx-line, #e8e6f0); border-radius: 12px;
    font-size: .88rem; color: var(--fx-ink, #1b1b3a);
}
.fx-item-form .form-control:focus {
    border-color: var(--fx-brand, #5b3fd9); box-shadow: 0 0 0 3px var(--fx-brand-soft, #f1eeff);
}
</style>

<div class="auth-item-form fx-item-form">
    <div class="fx-card">
        <?php $form = ActiveForm::begin(['id' => 'item-form']); ?>
        <div class="fx-card-b">
            <div class="row g-3">
                <div class="col-md-6">
                    <?= $form->field($model, 'name')->textInput([
                        'maxlength' => 64,
                        'class' => 'form-control',
                        'placeholder' => 'e.g. SalesSpecialist or manageReports',
                    ])->hint('Unique identifier for this ' . strtolower($labels['Item'])) ?>

                    <?= $form->field($model, 'description')->textarea([
                        'rows' => 4,
                        'class' => 'form-control',
                        'placeholder' => 'Brief description of what this ' . strtolower($labels['Item']) . ' is for...',
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'ruleName')->textInput([
                        'id' => 'rule_name',
                        'class' => 'form-control',
                        'placeholder' => 'Optional business rule class/name',
                    ])->hint('Leave blank if no custom business rule applies.') ?>

                    <?= $form->field($model, 'data')->textarea([
                        'rows' => 4,
                        'class' => 'form-control font-monospace',
                        'placeholder' => 'Optional serialized extra data',
                    ]) ?>
                </div>
            </div>
        </div>
        <div class="fx-card-f">
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::submitButton('<i class="fa-solid fa-check" aria-hidden="true"></i> ' . ($model->isNewRecord ? 'Create ' . $labels['Item'] : 'Save Changes'), [
                'class' => 'btn btn-primary px-4',
                'name' => 'submit-button',
            ]) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
