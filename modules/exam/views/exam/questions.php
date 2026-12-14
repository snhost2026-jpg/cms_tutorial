<?php

use app\modules\exam\models\ExamQuestion;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $exam app\modules\exam\models\Exam */
/* @var $bankQuestions app\modules\exam\models\ExamQuestion[] */
/* @var $assignedIds int[] */
/* @var $quickQuestion app\modules\exam\models\ExamQuestion */
/* @var $lists array */
/* @var $filters array */

$this->title = 'Select Questions: ' . $exam->title;
$this->params['breadcrumbs'][] = ['label' => 'Online Exams', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $exam->title, 'url' => ['view', 'id' => $exam->id]];
$this->params['breadcrumbs'][] = 'Questions';

$flashIcons = [
    'success' => 'fa-circle-check',
    'danger' => 'fa-circle-exclamation',
    'warning' => 'fa-triangle-exclamation',
    'info' => 'fa-circle-info',
];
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
    --fx-ok: #0e9f6e; --fx-ok-soft: #e6f7ef; --fx-ok-ink: #046c4e;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .75rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    --bs-btn-active-bg: var(--fx-brand-dark); --bs-btn-active-border-color: var(--fx-brand-dark);
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-card.is-accent { border-left: 4px solid var(--fx-ok); }
.fx-card-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; padding: .95rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
.fx-card-body { padding: 1.25rem; }
.fx-card-foot { padding: .95rem 1.25rem; border-top: 1px solid var(--fx-line); display: flex; justify-content: flex-end; }
.fx-filter { padding: 1.1rem 1.25rem; margin-bottom: 1.25rem; }
.fx-filter .form-label { color: var(--fx-muted); font-size: .75rem; font-weight: 600; margin-bottom: .3rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: var(--fx-surface-soft, #f8f7fc); color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table tbody tr.is-picked { background: var(--fx-brand-soft); }
.fx-col-pick { width: 50px; text-align: center; }
.fx-col-ans { width: 90px; text-align: center; }
.fx-col-marks { width: 85px; text-align: center; }
.fx-col-diff { width: 100px; text-align: center; }
.fx-pill { display: inline-flex; align-items: center; gap: .3rem; padding: .2rem .55rem; border-radius: 999px; font-size: .74rem; font-weight: 600; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
</style>

<div class="fx exam-questions-picker">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Online Examination · Question Picker</div>
            <h1 class="fx-title">Assign Questions</h1>
            <p class="fx-sub">
                Exam: <strong><?= Html::encode($exam->title) ?></strong> &bull; Currently selected: <span id="selectedCountBadge" class="fx-pill fx-tone-brand"><?= count($assignedIds) ?></span>
            </p>
        </div>
        <div class="fx-actions">
            <button type="button" class="btn btn-ghost" data-bs-toggle="collapse" data-bs-target="#quickAddPanel">
                <i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Quick-Add New Question
            </button>
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to Exam', ['view', 'id' => $exam->id], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

<!-- Quick-Add New Question Directly Into Exam -->
    <div class="collapse <?= $quickQuestion->hasErrors() ? 'show' : '' ?> mb-4" id="quickAddPanel">
        <div class="fx-card is-accent">
            <div class="fx-card-head">
                <h2><i class="fa-solid fa-bolt me-2" style="color:var(--fx-ok)" aria-hidden="true"></i>Quick-Add Question Directly to This Exam</h2>
            </div>
            <div class="fx-card-body">
                <?php $qForm = ActiveForm::begin(); ?>
                <?= Html::hiddenInput('action_type', 'quick_add') ?>
                <?= $qForm->errorSummary($quickQuestion, ['class' => 'alert alert-danger rounded-4']) ?>

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <?= $qForm->field($quickQuestion, 'course_id')->dropDownList($lists['course'], ['prompt' => '— Any Course —', 'class' => 'form-select']) ?>
                    </div>
                    <div class="col-md-4">
                        <?= $qForm->field($quickQuestion, 'subject_id')->dropDownList($lists['subject'], ['prompt' => '— Any Subject —', 'class' => 'form-select']) ?>
                    </div>
                    <div class="col-md-2">
                        <?= $qForm->field($quickQuestion, 'marks')->input('number', ['step' => '0.25', 'min' => '0.25', 'class' => 'form-control']) ?>
                    </div>
                    <div class="col-md-2">
                        <?= $qForm->field($quickQuestion, 'difficulty')->dropDownList(ExamQuestion::difficultyOptions(), ['class' => 'form-select']) ?>
                    </div>
                </div>

                <?= $qForm->field($quickQuestion, 'question_text')->textarea(['rows' => 2, 'class' => 'form-control', 'placeholder' => 'Enter question text...']) ?>

                <div class="row g-3 mt-1">
                    <div class="col-md-6"><?= $qForm->field($quickQuestion, 'option_a')->textInput(['class' => 'form-control']) ?></div>
                    <div class="col-md-6"><?= $qForm->field($quickQuestion, 'option_b')->textInput(['class' => 'form-control']) ?></div>
                    <div class="col-md-6"><?= $qForm->field($quickQuestion, 'option_c')->textInput(['class' => 'form-control']) ?></div>
                    <div class="col-md-6"><?= $qForm->field($quickQuestion, 'option_d')->textInput(['class' => 'form-control']) ?></div>
                </div>

                <div class="row g-3 mt-2 align-items-end">
                    <div class="col-md-4">
                        <?= $qForm->field($quickQuestion, 'correct_option')->dropDownList(ExamQuestion::optionKeys(), ['prompt' => '— Correct Answer —', 'class' => 'form-select']) ?>
                    </div>
                    <div class="col-md-8 pb-3">
                        <?= Html::submitButton('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Create & Attach to Exam', ['class' => 'btn btn-primary']) ?>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>

    <!-- Filter Bank -->
    <div class="fx-card fx-filter">
        <form method="get" action="<?= Url::to(['questions', 'id' => $exam->id]) ?>" class="row g-2 align-items-end">
            <div class="col-md-3 col-sm-6">
                <label class="form-label" for="qb-course">Course</label>
                <?= Html::dropDownList('course_id', $filters['course_id'], $lists['course'], ['prompt' => 'All Courses', 'class' => 'form-select form-select-sm', 'id' => 'qb-course']) ?>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label" for="qb-subject">Subject</label>
                <?= Html::dropDownList('subject_id', $filters['subject_id'], $lists['subject'], ['prompt' => 'All Subjects', 'class' => 'form-select form-select-sm', 'id' => 'qb-subject']) ?>
            </div>
            <div class="col-md-2 col-sm-4">
                <label class="form-label" for="qb-diff">Difficulty</label>
                <?= Html::dropDownList('difficulty', $filters['difficulty'], ExamQuestion::difficultyOptions(), ['prompt' => 'All', 'class' => 'form-select form-select-sm', 'id' => 'qb-diff']) ?>
            </div>
            <div class="col-md-4 col-sm-8 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary"><i class="fa-solid fa-filter me-1" aria-hidden="true"></i> Filter Bank</button>
                <a href="<?= Url::to(['questions', 'id' => $exam->id, 'show_all' => 1]) ?>" class="btn btn-sm btn-ghost">Show All Questions</a>
            </div>
        </form>
    </div>

    <!-- Question Selection Form -->
    <?= Html::beginForm(['questions', 'id' => $exam->id], 'post') ?>
    <?= Html::hiddenInput('action_type', 'sync_bank') ?>
    <div class="fx-card mb-4">
        <div class="fx-card-head">
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" id="toggleAllQuestions">
                <label class="form-check-label fw-semibold" for="toggleAllQuestions">Select All Visible (<?= count($bankQuestions) ?>)</label>
            </div>
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i> Save Selected Questions
            </button>
        </div>
        <div>
            <?php if (empty($bankQuestions)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fa-solid fa-inbox fa-2x mb-2 d-block" aria-hidden="true"></i>
                    No matching questions in the Question Bank. Use <strong>Quick-Add New Question</strong> above or click <strong>Show All Questions</strong>.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle fx-table">
                        <thead>
                            <tr>
                                <th class="fx-col-pick">Pick</th>
                                <th>Question</th>
                                <th class="fx-col-ans">Answer</th>
                                <th class="fx-col-marks">Marks</th>
                                <th class="fx-col-diff">Difficulty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bankQuestions as $q): ?>
                                <?php $checked = in_array((int) $q->id, $assignedIds, true); ?>
                                <tr class="<?= $checked ? 'is-picked' : '' ?>">
                                    <td class="fx-col-pick">
                                        <input class="form-check-input q-checkbox" type="checkbox" name="question_ids[]" value="<?= $q->id ?>" <?= $checked ? 'checked' : '' ?> aria-label="Select question <?= (int) $q->id ?>">
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= Html::encode($q->question_text) ?></div>
                                        <div class="small text-muted mt-1">
                                            <?php if ($q->course): ?><span class="fx-pill fx-tone-neutral me-1"><?= Html::encode($q->course->name) ?></span><?php endif; ?>
                                            <?php if ($q->subject): ?><span class="fx-pill fx-tone-brand me-1"><?= Html::encode($q->subject->name) ?></span><?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="fx-col-ans"><span class="fx-pill fx-tone-ok"><?= Html::encode($q->correct_option) ?></span></td>
                                    <td class="fx-col-marks"><?= rtrim(rtrim(number_format((float) $q->marks, 2), '0'), '.') ?></td>
                                    <td class="fx-col-diff"><span class="fx-pill fx-tone-neutral"><?= ucfirst(Html::encode($q->difficulty)) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php if (!empty($bankQuestions)): ?>
            <div class="fx-card-foot">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i> Save Selected Questions
                </button>
            </div>
        <?php endif; ?>
    </div>
    <?= Html::endForm() ?>
</div>

<?php
$js = <<<JS
(function() {
    var toggleAll = document.getElementById('toggleAllQuestions');
    var boxes = document.querySelectorAll('.q-checkbox');
    var badge = document.getElementById('selectedCountBadge');

    function updateCount() {
        var count = document.querySelectorAll('.q-checkbox:checked').length;
        if (badge) badge.textContent = count;
    }

    if (toggleAll) {
        toggleAll.addEventListener('change', function() {
            boxes.forEach(function(cb) { cb.checked = toggleAll.checked; });
            updateCount();
        });
    }
    boxes.forEach(function(cb) {
        cb.addEventListener('change', updateCount);
    });
})();
JS;
$this->registerJs($js);
?>
