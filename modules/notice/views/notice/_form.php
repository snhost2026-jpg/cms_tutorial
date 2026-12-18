<?php

use app\modules\notice\models\Notice;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var Notice $model */
/** @var bool $isAdmin */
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
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1.05rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); padding: 1.5rem; }
.fx-sec-title { font-size: 1.05rem; font-weight: 700; margin: 0 0 .2rem; }
.fx-sec-sub { color: var(--fx-muted); font-size: .85rem; margin: 0 0 1.25rem; }
.fx .form-label { font-weight: 600; font-size: .85rem; color: var(--fx-ink); margin-bottom: .35rem; }
.fx .form-control, .fx .form-select { border-radius: 12px; border-color: var(--fx-line); padding: .55rem .8rem; font-size: .9rem; }
.fx .form-control:focus, .fx .form-select:focus { border-color: var(--fx-brand); box-shadow: 0 0 0 3px rgba(91,63,217,.12); }
.fx .help-block { color: #9f1239; font-size: .78rem; margin-top: .25rem; }
.fx-form-bar { display: flex; justify-content: flex-end; gap: .6rem; padding-top: 1.25rem; margin-top: 1.25rem; border-top: 1px solid var(--fx-line); }
</style>

<?php $form = ActiveForm::begin(); ?>
    <div class="fx-card">
        <h2 class="fx-sec-title">Notice Details</h2>
        <p class="fx-sec-sub">Choose who should receive this notice, its urgency, and when it expires.</p>

        <div class="row g-3">
            <div class="col-12">
                <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'e.g., Semester Exam Schedule Update']) ?>
            </div>
            <div class="col-12 col-md-4">
                <?= $form->field($model, 'audience')->dropDownList(Notice::audienceOptions()) ?>
            </div>
            <div class="col-12 col-md-4">
                <?= $form->field($model, 'priority')->dropDownList(Notice::priorityOptions()) ?>
            </div>
            <div class="col-12 col-md-4">
                <?= $form->field($model, 'status')->dropDownList(Notice::statusOptions()) ?>
            </div>
            <div class="col-12 col-md-6">
                <?= $form->field($model, 'expires_at')->input('date') ?>
            </div>
            <?php if ($isAdmin): ?>
                <div class="col-12 col-md-6 d-flex align-items-center pt-md-3">
                    <?= $form->field($model, 'is_pinned')->checkbox(['label' => 'Pin this notice to the top of the Notice Board']) ?>
                </div>
            <?php endif; ?>
            <div class="col-12">
                <?= $form->field($model, 'body')->textarea(['rows' => 6, 'placeholder' => 'Write the notice announcement here...']) ?>
            </div>
        </div>

        <div class="fx-form-bar">
            <?= Html::a('Cancel', $model->isNewRecord ? ['index'] : ['view', 'id' => $model->id], ['class' => 'btn btn-ghost']) ?>
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-paper-plane me-1" aria-hidden="true"></i>
                <?= $model->isNewRecord ? 'Post notice' : 'Save changes' ?>
            </button>
        </div>
    </div>
<?php ActiveForm::end(); ?>
