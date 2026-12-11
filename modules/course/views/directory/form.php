<?php

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $entity */
/** @var array<string, mixed> $definition */
/** @var \app\modules\course\models\CourseRecord $model */
/** @var array{options: array<string, array<int|string, string>>, optionAttributes: array<string, array<int|string, array<string, mixed>>>} $fieldOptions */

$isNewRecord = $model->isNewRecord;
$this->title = ($isNewRecord ? 'Add ' : 'Edit ') . $definition['singular'];
$this->params['breadcrumbs'][] = ['label' => 'Course Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $definition['label'], 'url' => ['records', 'entity' => $entity]];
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
    --fx-bad-ink: #9f1239;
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
    border-radius: 12px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-split-sec { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.25rem; margin-bottom: 1.5rem; align-items: start; }
@media (min-width: 992px) { .fx-split-sec { grid-template-columns: minmax(220px, 32%) minmax(0, 1fr); gap: 2rem; } }
.fx-split-aside { position: sticky; top: 1.25rem; }
.fx-split-aside h2 { font-size: 1rem; font-weight: 700; margin: 0 0 .35rem; color: var(--fx-ink); display: flex; align-items: center; gap: .45rem; }
.fx-split-aside h2 i { color: var(--fx-brand); }
.fx-split-aside p { font-size: .84rem; color: var(--fx-muted); margin: 0; line-height: 1.5; }
.fx-split-card { background: var(--fx-surface); border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); padding: 1.5rem; }
.fx-sticky-bar { position: sticky; bottom: 1rem; z-index: 20; display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap; padding: .9rem 1.25rem; background: rgba(255,255,255,.92); backdrop-filter: blur(8px); border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 8px 24px rgba(27,27,58,.08); }

.fx .form-label { font-size: .78rem; font-weight: 600; color: var(--fx-ink); margin-bottom: .3rem; }
.fx .form-control, .fx .form-select {
    border: 1px solid var(--fx-line); border-radius: 12px;
    font-size: .88rem; color: var(--fx-ink);
}
.fx .form-control:focus, .fx .form-select:focus {
    border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft);
}
.fx .invalid-feedback { color: var(--fx-bad-ink); font-size: .76rem; }
</style>

<div class="fx">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Course</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Configure <?= Html::encode(strtolower($definition['singular'])) ?> details.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to ' . Html::encode($definition['label']), ['records', 'entity' => $entity], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <?php $form = ActiveForm::begin(); ?>
    <div class="fx-split-sec">
        <div class="fx-split-aside">
            <h2><i class="fa-solid fa-layer-group" aria-hidden="true"></i><?= Html::encode($definition['singular']) ?> Details</h2>
            <p>Enter the core fields for this <?= Html::encode(strtolower($definition['singular'])) ?> record. Required fields are validated on save.</p>
        </div>
        <div class="fx-split-card">
            <div class="row g-3">
                <?php foreach ($definition['fields'] as $attribute => $field): ?>
                    <?php $colClass = in_array($field['type'], ['textarea', 'checkbox'], true) ? 'col-12' : 'col-md-6'; ?>
                    <div class="<?= $colClass ?>">
                        <?php
                        $input = $form->field($model, $attribute);
                        switch ($field['type']) {
                            case 'textarea':
                                echo $input->textarea(['rows' => 4]);
                                break;
                            case 'number':
                                echo $input->input('number', ['step' => $attribute === 'fee_amount' ? '0.01' : '1']);
                                break;
                            case 'date':
                                echo $input->input('date');
                                break;
                            case 'checkbox':
                                echo $input->checkbox();
                                break;
                            case 'select':
                                echo $input->dropDownList($fieldOptions['options'][$attribute] ?? [], [
                                    'prompt' => 'Select ' . $model->getAttributeLabel($attribute),
                                    'options' => $fieldOptions['optionAttributes'][$attribute] ?? [],
                                ]);
                                break;
                            default:
                                echo $input->textInput();
                        }
                        ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="fx-sticky-bar">
        <?= Html::a('Cancel', ['records', 'entity' => $entity], ['class' => 'btn btn-ghost']) ?>
        <?= Html::submitButton($isNewRecord ? 'Create ' . Html::encode($definition['singular']) : 'Save Changes', ['class' => 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>

<?php if ($entity === 'sections'): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const courseSelect = document.getElementById('section-course_id');
    const batchSelect = document.getElementById('section-batch_id');

    if (!courseSelect || !batchSelect) {
        return;
    }

    function filterBatches() {
        const selectedCourseId = courseSelect.value;
        let selectedBatchIsValid = false;

        Array.from(batchSelect.options).forEach(function (option) {
            if (option.value === '') {
                option.hidden = false;
                return;
            }

            const matchesCourse = selectedCourseId !== ''
                && option.dataset.courseId === selectedCourseId;
            option.hidden = !matchesCourse;

            if (matchesCourse && option.selected) {
                selectedBatchIsValid = true;
            }
        });

        if (!selectedBatchIsValid) {
            batchSelect.value = '';
        }

        batchSelect.disabled = selectedCourseId === '';
    }

    courseSelect.addEventListener('change', filterBatches);
    filterBatches();
});
</script>
<?php endif; ?>
