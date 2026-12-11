<?php

use yii\grid\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\academic\models\StudentAttendanceSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $sections array */
/* @var $subjects array */

$this->title = 'Attendance History';
$this->params['breadcrumbs'][] = ['label' => 'Attendance', 'url' => ['/academic/attendance/index']];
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
    --fx-neutral-soft: #f3f2f8;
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
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .68rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 16px; box-shadow: var(--fx-shadow);
}
.fx-card-b { padding: 1.15rem 1.25rem; }

.fx .form-label {
    font-size: .74rem; font-weight: 600; color: var(--fx-muted);
    text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem;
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
.fx-table thead th a { color: var(--fx-muted); text-decoration: none; }
.fx-table thead th a:hover { color: var(--fx-brand); }
.fx-table tbody td {
    padding: .8rem 1rem; border-bottom: 1px solid var(--fx-line);
    vertical-align: middle; font-size: .875rem;
}
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table tbody tr:hover { background: var(--fx-surface-soft); }
.fx-col-idx { width: 56px; color: var(--fx-muted); }

.fx .summary { font-size: .8rem; color: var(--fx-muted); padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx .pagination { margin: 0; padding: .85rem 1.25rem; gap: .3rem; }
.fx .page-link {
    border-radius: 8px; border: 1px solid var(--fx-line); color: var(--fx-ink);
    font-size: .82rem; font-weight: 600; padding: .35rem .7rem;
}
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .empty { padding: 2.5rem 1.25rem; text-align: center; color: var(--fx-muted); }
</style>

<div class="fx attendance-history">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Academic</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Review attendance sessions by section, subject, and date.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-clipboard-check" aria-hidden="true"></i> Take Attendance', ['/academic/attendance/index'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="fx-card mb-3">
        <div class="fx-card-b">
            <?= Html::beginForm(['history'], 'get', ['class' => 'row g-3 align-items-end']) ?>
                <div class="col-md-3">
                    <?= Html::label('Section', 'section_id', ['class' => 'form-label']) ?>
                    <?= Html::activeDropDownList($searchModel, 'section_id', $sections, [
                        'id' => 'section_id',
                        'class' => 'form-select',
                        'prompt' => 'All sections',
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <?= Html::label('Subject', 'subject_id', ['class' => 'form-label']) ?>
                    <?= Html::activeDropDownList($searchModel, 'subject_id', $subjects, [
                        'id' => 'subject_id',
                        'class' => 'form-select',
                        'prompt' => 'All subjects',
                    ]) ?>
                </div>
                <div class="col-md-2">
                    <?= Html::label('From', 'date_from', ['class' => 'form-label']) ?>
                    <?= Html::activeInput('date', $searchModel, 'date_from', ['id' => 'date_from', 'class' => 'form-control']) ?>
                </div>
                <div class="col-md-2">
                    <?= Html::label('To', 'date_to', ['class' => 'form-label']) ?>
                    <?= Html::activeInput('date', $searchModel, 'date_to', ['id' => 'date_to', 'class' => 'form-control']) ?>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <?= Html::submitButton('<i class="fa-solid fa-filter" aria-hidden="true"></i> Filter', ['class' => 'btn btn-primary flex-grow-1 justify-content-center']) ?>
                    <?= Html::a('Clear', ['history'], ['class' => 'btn btn-ghost']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>

    <div class="fx-card overflow-hidden">
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table fx-table'],
                'summaryOptions' => ['class' => 'summary'],
                'emptyText' => 'No attendance sessions match these filters.',
                'emptyTextOptions' => ['class' => 'empty'],
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'headerOptions' => ['class' => 'fx-col-idx'],
                        'contentOptions' => ['class' => 'fx-col-idx'],
                    ],
                    [
                        'attribute' => 'section_name',
                        'label' => 'Section',
                    ],
                    [
                        'attribute' => 'subject_name',
                        'label' => 'Subject',
                    ],
                    [
                        'attribute' => 'attendance_date',
                        'label' => 'Date',
                        'value' => function ($session) {
                            return Yii::$app->formatter->asDate($session['attendance_date'], 'php:M j, Y');
                        },
                    ],
                    [
                        'attribute' => 'total_count',
                        'label' => 'Students',
                        'headerOptions' => ['class' => 'text-end'],
                        'contentOptions' => ['class' => 'text-end fw-semibold'],
                    ],
                    [
                        'attribute' => 'present_count',
                        'label' => 'Present',
                        'headerOptions' => ['class' => 'text-end'],
                        'contentOptions' => ['class' => 'text-end'],
                    ],
                    [
                        'attribute' => 'absent_count',
                        'label' => 'Absent',
                        'headerOptions' => ['class' => 'text-end'],
                        'contentOptions' => ['class' => 'text-end'],
                    ],
                    [
                        'attribute' => 'late_count',
                        'label' => 'Late',
                        'headerOptions' => ['class' => 'text-end'],
                        'contentOptions' => ['class' => 'text-end'],
                    ],
                    [
                        'attribute' => 'excused_count',
                        'label' => 'Excused',
                        'headerOptions' => ['class' => 'text-end'],
                        'contentOptions' => ['class' => 'text-end'],
                    ],
                    [
                        'label' => 'Details',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'text-end'],
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'value' => function ($session) {
                            return Html::a('<i class="fa-solid fa-eye" aria-hidden="true"></i> View students', [
                                'view',
                                'section_id' => $session['section_id'],
                                'subject_id' => $session['subject_id'],
                                'date' => $session['attendance_date'],
                            ], ['class' => 'btn btn-sm btn-ghost']);
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
