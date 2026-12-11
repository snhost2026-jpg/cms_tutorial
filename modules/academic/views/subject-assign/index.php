<?php

use app\modules\academic\models\SubjectAssign;
use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var SubjectAssign $model */
/** @var app\modules\academic\models\SubjectAssignSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var array $courseOptions */
/** @var array $batchOptions */
/** @var array $sectionOptions */
/** @var array $subjectOptions */
/** @var array $teacherOptions */

$this->title = 'Subject Assign Teacher';
$this->params['breadcrumbs'][] = ['label' => 'Academic', 'url' => ['/academic/attendance/index']];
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
    --fx-ok: #0e9f6e;
    --fx-ok-soft: #e6f7ef;
    --fx-ok-ink: #046c4e;
    --fx-warn: #d97706;
    --fx-warn-soft: #fef3e2;
    --fx-warn-ink: #92400e;
    --fx-bad: #e11d48;
    --fx-bad-soft: #ffe9ee;
    --fx-bad-ink: #9f1239;
    --fx-info: #0284c7;
    --fx-info-soft: #e6f4fb;
    --fx-info-ink: #075985;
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

.fx .btn {
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .68rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }
.fx .btn-ghost-danger { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-bad-ink); }
.fx .btn-ghost-danger:hover { background: var(--fx-bad-soft); border-color: var(--fx-bad); color: var(--fx-bad-ink); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 16px; box-shadow: var(--fx-shadow);
}
.fx-card-h {
    display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); flex-wrap: wrap;
}
.fx-card-t { font-size: .95rem; font-weight: 700; margin: 0; color: var(--fx-ink); }
.fx-card-b { padding: 1.25rem; }
.fx-card-f { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); }

.fx .form-label {
    font-size: .78rem; font-weight: 600; color: var(--fx-ink); margin-bottom: .3rem;
}
.fx .form-control, .fx .form-select {
    border: 1px solid var(--fx-line); border-radius: 10px;
    font-size: .86rem; color: var(--fx-ink); background-color: var(--fx-surface);
}
.fx .form-control:focus, .fx .form-select:focus {
    border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft);
}

.fx-table { width: 100%; margin-bottom: 0; border-collapse: separate; border-spacing: 0; }
.fx-table thead th {
    font-size: .7rem; text-transform: uppercase; letter-spacing: .06em; font-weight: 700;
    color: var(--fx-muted); background: var(--fx-surface-soft);
    border-bottom: 1px solid var(--fx-line); padding: .78rem 1rem; white-space: nowrap;
}
.fx-table tbody td {
    padding: .8rem 1rem; border-bottom: 1px solid var(--fx-line);
    vertical-align: middle; font-size: .875rem;
}
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table tbody tr:hover { background: var(--fx-surface-soft); }

.fx .pagination { margin: 0; gap: .3rem; }
.fx .page-link {
    border-radius: 8px; border: 1px solid var(--fx-line); color: var(--fx-ink);
    font-size: .82rem; font-weight: 600; padding: .35rem .7rem;
}
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Academic</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Assign a subject to a teacher for a course, batch, and section.</p>
        </div>
    </div>

<div class="fx-card mb-4">
        <div class="fx-card-h">
            <h5 class="fx-card-t">New Subject Assignment</h5>
        </div>
        <div class="fx-card-b">
            <?php $form = ActiveForm::begin(['method' => 'post']); ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <?= $form->field($model, 'course_id')->dropDownList($courseOptions, [
                        'prompt' => 'Select Course',
                        'id' => 'subjectassign-course_id',
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'Batch_id')->dropDownList($batchOptions, [
                        'prompt' => 'Select Batch',
                        'id' => 'subjectassign-batch_id',
                        'disabled' => $model->course_id ? false : true,
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'section_id')->dropDownList($sectionOptions, [
                        'prompt' => 'Select Section',
                        'id' => 'subjectassign-section_id',
                        'disabled' => $model->Batch_id ? false : true,
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'subject_code')->dropDownList($subjectOptions, [
                        'prompt' => 'Select Subject',
                        'id' => 'subjectassign-subject_code',
                        'disabled' => $model->course_id ? false : true,
                    ]) ?>
                </div>
                <div class="col-md-12">
                    <?= $form->field($model, 'employ_master_id')->dropDownList($teacherOptions, [
                        'prompt' => 'Select Teacher',
                    ]) ?>
                </div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-2">
                <?= Html::submitButton('<i class="fa-solid fa-plus" aria-hidden="true"></i> Assign Subject', ['class' => 'btn btn-primary']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <div class="fx-card overflow-hidden">
        <div class="fx-card-h">
            <h5 class="fx-card-t">Assigned Subjects</h5>
            <?= Html::beginForm(['index'], 'get', ['class' => 'row g-2 align-items-center']) ?>
                <div class="col-auto">
                    <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Subject or teacher...']) ?>
                </div>
                <div class="col-auto">
                    <?= Html::activeDropDownList($searchModel, 'course_id', $courseOptions, ['prompt' => 'All Courses', 'class' => 'form-select form-select-sm']) ?>
                </div>
                <div class="col-auto">
                    <?= Html::activeDropDownList($searchModel, 'employ_master_id', $teacherOptions, ['prompt' => 'All Teachers', 'class' => 'form-select form-select-sm']) ?>
                </div>
                <div class="col-auto d-flex gap-1">
                    <?= Html::submitButton('Filter', ['class' => 'btn btn-sm btn-ghost']) ?>
                    <?= Html::a('Reset', ['index'], ['class' => 'btn btn-sm btn-ghost']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
        <div class="table-responsive">
            <table class="table fx-table">
                <thead>
                <tr>
                    <th>Subject</th>
                    <th>Course</th>
                    <th>Batch</th>
                    <th>Section</th>
                    <th>Teacher</th>
                    <th class="text-end">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($dataProvider->getModels() as $assignment): ?>
                    <?php
                    $teacherName = $assignment->employee && $assignment->employee->info
                        ? $assignment->employee->info->fullName
                        : 'Employee #' . $assignment->employ_master_id;
                    ?>
                    <tr>
                        <td class="font-monospace fw-semibold">
                            <?= Html::encode($assignment->subject_code) ?>
                        </td>
                        <td><?= Html::encode($assignment->course ? $assignment->course->name : '-') ?></td>
                        <td><?= Html::encode($assignment->batch ? $assignment->batch->name : '-') ?></td>
                        <td><?= Html::encode($assignment->section ? $assignment->section->name : '-') ?></td>
                        <td><?= Html::encode($teacherName) ?></td>
                        <td class="text-end">
                            <?= Html::a('Remove', ['delete', 'id' => $assignment->id], [
                                'class' => 'btn btn-sm btn-ghost-danger',
                                'data-confirm' => 'Remove this subject assignment?',
                                'data-method' => 'post',
                            ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$dataProvider->getModels()) : ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No subject assignments found.</td>
                </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($dataProvider->pagination && $dataProvider->pagination->pageCount > 1): ?>
            <div class="fx-card-f">
                <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const batchByCourse = <?= json_encode(array_reduce(
        \app\modules\course\models\Batch::find()->select(['id', 'course_id'])->asArray()->all(),
        function ($result, $row) {
            $result[(int) $row['id']] = (int) $row['course_id'];
            return $result;
        },
        []
    )) ?>;
    const sectionByCourseAndBatch = <?= json_encode(array_reduce(
        \app\modules\course\models\Section::find()->select(['id', 'course_id', 'batch_id'])->asArray()->all(),
        function ($result, $row) {
            $result[(int) $row['id']] = [(int) $row['course_id'], (int) $row['batch_id']];
            return $result;
        },
        []
    )) ?>;
    const subjectByCourse = <?= json_encode(array_reduce(
        \app\modules\course\models\Subject::find()->select(['id', 'code', 'course_id'])->asArray()->all(),
        function ($result, $row) {
            $result[$row['code'] ?: (string) $row['id']] = (int) $row['course_id'];
            return $result;
        },
        []
    )) ?>;

    const course = document.getElementById('subjectassign-course_id');
    const batch = document.getElementById('subjectassign-batch_id');
    const section = document.getElementById('subjectassign-section_id');
    const subject = document.getElementById('subjectassign-subject_code');

    function filterOptions() {
        const courseId = course ? course.value : '';
        const batchId = batch ? batch.value : '';

        if (batch) {
            batch.disabled = courseId === '';
            Array.from(batch.options).forEach(function (option) {
                if (!option.value) return;
                option.hidden = batchByCourse[option.value] !== parseInt(courseId, 10);
            });
            if (batchId && batchByCourse[batchId] !== parseInt(courseId, 10)) batch.value = '';
        }

        if (section) {
            section.disabled = courseId === '' || !batch.value;
            Array.from(section.options).forEach(function (option) {
                if (!option.value) return;
                const placement = sectionByCourseAndBatch[option.value];
                option.hidden = !placement || placement[0] !== parseInt(courseId, 10) || placement[1] !== parseInt(batch.value, 10);
            });
        }

        if (subject) {
            subject.disabled = courseId === '';
            Array.from(subject.options).forEach(function (option) {
                if (!option.value) return;
                option.hidden = subjectByCourse[option.value] !== parseInt(courseId, 10);
            });
        }
    }

    [course, batch].forEach(function (select) {
        if (select) select.addEventListener('change', filterOptions);
    });
    filterOptions();
});
</script>
