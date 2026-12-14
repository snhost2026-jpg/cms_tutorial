<?php

use app\modules\exam\models\ExamQuestion;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\exam\models\ExamQuestion */
/* @var $lists array */

$form = ActiveForm::begin();
?>

<style>
.fx-split-sec { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.25rem; margin-bottom: 1.75rem; align-items: start; }
@media (min-width: 992px) { .fx-split-sec { grid-template-columns: minmax(220px, 32%) minmax(0, 1fr); gap: 2rem; } }
.fx-split-aside { position: sticky; top: 1.25rem; }
.fx-split-aside h2 { font-size: 1rem; font-weight: 700; margin: 0 0 .35rem; color: var(--fx-ink); display: flex; align-items: center; gap: .45rem; }
.fx-split-aside h2 i { color: var(--fx-brand); }
.fx-split-aside p { font-size: .84rem; color: var(--fx-muted); margin: 0; line-height: 1.5; }
.fx-split-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); padding: 1.5rem; }
.fx-split-card .form-label { font-size: .78rem; font-weight: 600; color: var(--fx-ink); margin-bottom: .35rem; }
.fx-split-card .form-control, .fx-split-card .form-select { border: 1px solid var(--fx-line); border-radius: 12px; font-size: .88rem; padding: .52rem .8rem; }
.fx-split-card .form-control:focus, .fx-split-card .form-select:focus { border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft); }
.fx-sticky-bar { position: sticky; bottom: 1rem; z-index: 20; display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap; padding: .9rem 1.25rem; background: rgba(255,255,255,.92); backdrop-filter: blur(8px); border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 8px 24px rgba(27,27,58,.08); }
</style>

<?= $form->errorSummary($model, ['class' => 'alert alert-danger rounded-4']) ?>

<div class="fx-split-sec">
    <div class="fx-split-aside">
        <h2><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>Question &amp; Scoring</h2>
        <p>Tag an optional course or subject, set mark weight and difficulty, and write the prompt.</p>
    </div>
    <div class="fx-split-card">
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <?= $form->field($model, 'course_id')->dropDownList($lists['course'], ['prompt' => '— Any Course (Optional) —', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'subject_id')->dropDownList($lists['subject'], ['prompt' => '— Any Subject (Optional) —', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'marks')->input('number', ['step' => '0.25', 'min' => '0.25', 'class' => 'form-control']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'difficulty')->dropDownList(ExamQuestion::difficultyOptions(), ['class' => 'form-select']) ?>
            </div>
        </div>

        <div>
            <?= $form->field($model, 'question_text')->textarea(['rows' => 3, 'class' => 'form-control', 'placeholder' => 'Enter the question statement...']) ?>
        </div>
    </div>
</div>

<div class="fx-split-sec">
    <div class="fx-split-aside">
        <h2><i class="fa-solid fa-list-check" aria-hidden="true"></i>Answer Choices</h2>
        <p>Provide two to four multiple-choice options, pick the right answer, and control availability.</p>
    </div>
    <div class="fx-split-card">
        <div class="row g-3">
            <div class="col-md-6">
                <?= $form->field($model, 'option_a')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Option A text']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'option_b')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Option B text']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'option_c')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Option C text (optional)']) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($model, 'option_d')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'Option D text (optional)']) ?>
            </div>
        </div>

        <div class="row g-3 mt-2 align-items-center">
            <div class="col-md-6">
                <?= $form->field($model, 'correct_option')->dropDownList(ExamQuestion::optionKeys(), ['prompt' => '— Select Correct Option —', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-6 pt-3">
                <div class="form-check form-switch">
                    <?= Html::activeCheckbox($model, 'is_active', ['class' => 'form-check-input', 'label' => 'Active (available in Question Bank)', 'labelOptions' => ['class' => 'form-check-label']]) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="fx-sticky-bar">
    <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-ghost']) ?>
    <?php if ($model->isNewRecord): ?>
        <?= Html::submitButton('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Save & Add Another', ['class' => 'btn btn-ghost', 'name' => 'save_and_add', 'value' => '1']) ?>
    <?php endif; ?>
    <?= Html::submitButton($model->isNewRecord ? '<i class="fa-solid fa-check me-1" aria-hidden="true"></i> Save Question' : '<i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i> Save Changes', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
