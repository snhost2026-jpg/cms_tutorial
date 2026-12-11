<?php

use app\modules\exam\models\Exam;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\exam\models\Exam */
/* @var $lists array */

$form = ActiveForm::begin(['options' => ['class' => 'fx-split-form']]);
?>

<style>
.fx-split-form .fx-split-sec {
    display: grid;
    grid-template-columns: minmax(220px, 32%) minmax(0, 1fr);
    gap: 1.5rem 2rem;
    padding-bottom: 1.75rem;
    margin-bottom: 1.75rem;
    border-bottom: 1px solid var(--fx-line, #e8e6f0);
    align-items: start;
}
.fx-split-form .fx-split-sec:last-of-type { border-bottom: 0; margin-bottom: 1rem; }
.fx-split-form .fx-split-aside { position: sticky; top: 1rem; }
.fx-split-form .fx-split-title {
    font-size: 1rem; font-weight: 700; color: var(--fx-ink, #1b1b3a);
    display: flex; align-items: center; gap: .5rem; margin: 0 0 .35rem;
}
.fx-split-form .fx-split-title i { color: var(--fx-brand, #5b3fd9); }
.fx-split-form .fx-split-desc { font-size: .84rem; color: var(--fx-muted, #6b6a80); line-height: 1.5; margin: 0; }
.fx-split-form .fx-split-card {
    background: #fff; border: 1px solid var(--fx-line, #e8e6f0);
    border-radius: 16px; padding: 1.35rem 1.5rem;
    box-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 8px 24px -14px rgba(27, 27, 58, .12);
}
.fx-split-form .fx-hr { border: 0; border-top: 1px solid var(--fx-line, #e8e6f0); margin: 1.25rem 0; opacity: 1; }
.fx-split-form .fx-sticky-bar {
    position: sticky; bottom: 1rem; z-index: 20;
    display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap;
    padding: .9rem 1.25rem; border-radius: 14px;
    background: rgba(255, 255, 255, .94); backdrop-filter: blur(8px);
    border: 1px solid var(--fx-line, #e8e6f0);
    box-shadow: 0 8px 24px -8px rgba(27, 27, 58, .14);
}
@media (max-width: 991.98px) {
    .fx-split-form .fx-split-sec { grid-template-columns: 1fr; gap: .85rem; }
    .fx-split-form .fx-split-aside { position: static; }
}
</style>

<?= $form->errorSummary($model, ['class' => 'alert alert-danger rounded-4']) ?>

<!-- Basic Details & Target Audience -->
<section class="fx-split-sec">
    <div class="fx-split-aside">
        <h2 class="fx-split-title"><i class="fa-solid fa-file-signature" aria-hidden="true"></i> Exam Details &amp; Audience</h2>
        <p class="fx-split-desc">Title, publishing status, student instructions, and optional class/subject targeting.</p>
    </div>
    <div class="fx-split-card">
        <div class="row g-3">
            <div class="col-md-8">
                <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'class' => 'form-control', 'placeholder' => 'e.g. Midterm Physics Quiz - Unit 1']) ?>
            </div>
            <div class="col-md-4">
                <?= $form->field($model, 'status')->dropDownList(Exam::statusOptions(), ['class' => 'form-select']) ?>
            </div>
            <div class="col-12">
                <?= $form->field($model, 'description')->textarea(['rows' => 2, 'class' => 'form-control', 'placeholder' => 'Optional instructions shown to students before starting...']) ?>
            </div>
        </div>

        <hr class="fx-hr">
        <h3 class="fx-subhead">Target Class &amp; Subject (Leave blank for all)</h3>
        <div class="row g-3">
            <div class="col-md-3">
                <?= $form->field($model, 'course_id')->dropDownList($lists['course'], ['prompt' => '— All Courses —', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'batch_id')->dropDownList($lists['batch'], ['prompt' => '— All Batches —', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'section_id')->dropDownList($lists['section'], ['prompt' => '— All Sections (Optional) —', 'class' => 'form-select']) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'subject_id')->dropDownList($lists['subject'], ['prompt' => '— Any Subject (Optional) —', 'class' => 'form-select']) ?>
            </div>
        </div>
    </div>
</section>

<!-- Timing, Grading & Options (All Optional) -->
<section class="fx-split-sec">
    <div class="fx-split-aside">
        <h2 class="fx-split-title"><i class="fa-solid fa-sliders" aria-hidden="true"></i> Schedule &amp; Options</h2>
        <p class="fx-split-desc">Optional start/end window, timer duration, pass threshold, and delivery toggles.</p>
    </div>
    <div class="fx-split-card">
        <div class="row g-3">
            <div class="col-md-3">
                <?= $form->field($model, 'start_time')->input('datetime-local', [
                    'class' => 'form-control',
                    'value' => $model->formatForDateTimeInput($model->start_time),
                ]) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'end_time')->input('datetime-local', [
                    'class' => 'form-control',
                    'value' => $model->formatForDateTimeInput($model->end_time),
                ]) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'duration_minutes')->input('number', [
                    'min' => 1,
                    'max' => 600,
                    'class' => 'form-control',
                    'placeholder' => 'e.g. 30 (blank = untimed)',
                ]) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($model, 'pass_percentage')->input('number', [
                    'step' => '0.5',
                    'min' => 0,
                    'max' => 100,
                    'class' => 'form-control',
                    'placeholder' => 'e.g. 40 (optional)',
                ]) ?>
            </div>
        </div>

        <div class="row g-3 mt-3">
            <div class="col-md-6">
                <div class="fx-toggle-box">
                    <div class="form-check form-switch mb-0">
                        <?= Html::activeCheckbox($model, 'shuffle_questions', [
                            'class' => 'form-check-input',
                            'label' => '<strong>Shuffle Questions</strong> <div class="small text-muted">Randomize question order for each student.</div>',
                            'labelOptions' => ['class' => 'form-check-label'],
                        ]) ?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="fx-toggle-box">
                    <div class="form-check form-switch mb-0">
                        <?= Html::activeCheckbox($model, 'show_result', [
                            'class' => 'form-check-input',
                            'label' => '<strong>Show Result Immediately</strong> <div class="small text-muted">Let students view their score &amp; answer review right after submitting.</div>',
                            'labelOptions' => ['class' => 'form-check-label'],
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="fx-sticky-bar">
    <?= Html::a('Cancel', $model->isNewRecord ? ['index'] : ['view', 'id' => $model->id], ['class' => 'btn btn-ghost']) ?>
    <?= Html::submitButton($model->isNewRecord ? '<i class="fa-solid fa-arrow-right me-1" aria-hidden="true"></i> Create & Select Questions' : '<i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i> Save Changes', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
