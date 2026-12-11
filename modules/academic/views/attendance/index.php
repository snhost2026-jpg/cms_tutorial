<?php

use app\modules\academic\models\StudentAttendance;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $sections array */
/* @var $section app\modules\course\models\Section|null */
/* @var $subjects array */
/* @var $subject app\modules\course\models\Subject|null */
/* @var $students app\modules\student\models\StuMaster[] */
/* @var $attendanceByStudent array */
/* @var $date string */

$this->title = 'Take Attendance';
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
    --fx-info: #0284c7;
    --fx-info-soft: #e6f4fb;
    --fx-info-ink: #075985;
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
.fx-card-h {
    display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); flex-wrap: wrap;
}
.fx-card-t { font-size: 1rem; font-weight: 700; margin: 0; color: var(--fx-ink); }
.fx-card-b { padding: 1.25rem; }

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
.fx-divider { border-top: 1px solid var(--fx-line); margin: 1.25rem 0; }

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid var(--fx-line); background: var(--fx-neutral-soft); color: var(--fx-muted);
}

.fx-table { width: 100%; margin-bottom: 0; border-collapse: separate; border-spacing: 0; }
.fx-table thead th {
    font-size: .7rem; text-transform: uppercase; letter-spacing: .06em; font-weight: 700;
    color: var(--fx-muted); background: var(--fx-surface-soft);
    border-bottom: 1px solid var(--fx-line); padding: .78rem 1rem; white-space: nowrap;
}
.fx-table tbody td {
    padding: .75rem 1rem; border-bottom: 1px solid var(--fx-line);
    vertical-align: middle; font-size: .875rem;
}
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table tbody tr:hover { background: var(--fx-surface-soft); }
.fx-col-idx { width: 64px; color: var(--fx-muted); }
.fx-col-reg { width: 180px; }
.fx-col-stat { width: 240px; }
.fx-card-f {
    display: flex; justify-content: flex-end; padding: 1rem 1.25rem;
    border-top: 1px solid var(--fx-line); background: var(--fx-surface-soft);
    position: sticky; bottom: 0; z-index: 10;
}
</style>

<div class="fx attendance-page">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Academic</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Choose a section, subject, and date to record student attendance.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> View attendance history', ['history'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

<div class="fx-card mb-4">
        <div class="fx-card-b">
            <?= Html::beginForm(['index'], 'get', ['class' => 'row g-3 align-items-end']) ?>
                <div class="col-md-8">
                    <?= Html::label('Section', 'section_id', ['class' => 'form-label']) ?>
                    <?= Html::dropDownList('section_id', $section ? $section->id : null, $sections, [
                        'id' => 'section_id',
                        'class' => 'form-select',
                        'prompt' => 'Choose a section',
                    ]) ?>
                </div>
                <div class="col-md-4">
                    <?= Html::submitButton('Load section', ['class' => 'btn btn-ghost w-100 justify-content-center']) ?>
                </div>
            <?= Html::endForm() ?>

            <?php if ($section): ?>
                <div class="fx-divider"></div>
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div>
                        <div class="text-muted small">Selected section</div>
                        <div class="fw-bold"><?= Html::encode($sections[$section->id] ?? $section->name) ?></div>
                    </div>
                    <?= Html::a('Change section', ['index'], ['class' => 'btn btn-sm btn-ghost']) ?>
                </div>

                <?= Html::beginForm(['index'], 'get', ['class' => 'row g-3 align-items-end']) ?>
                    <?= Html::hiddenInput('section_id', $section->id) ?>
                    <div class="col-md-6">
                        <?= Html::label('Subject', 'subject_id', ['class' => 'form-label']) ?>
                        <?= Html::dropDownList('subject_id', $subject ? $subject->id : null, $subjects, [
                            'id' => 'subject_id',
                            'class' => 'form-select',
                            'prompt' => 'Choose a subject',
                            'required' => true,
                        ]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= Html::label('Attendance date', 'date', ['class' => 'form-label']) ?>
                        <?= Html::input('date', 'date', $date, [
                            'id' => 'date',
                            'class' => 'form-control',
                            'required' => true,
                        ]) ?>
                    </div>
                    <div class="col-md-3">
                        <?= Html::submitButton('Load students', ['class' => 'btn btn-primary w-100 justify-content-center']) ?>
                    </div>
                <?= Html::endForm() ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($section && $subject): ?>
        <div class="fx-card overflow-hidden">
            <div class="fx-card-h">
                <div>
                    <h5 class="fx-card-t"><?= Html::encode($subject->name) ?></h5>
                    <div class="text-muted small mt-1">
                        <?= Html::encode($sections[$section->id] ?? $section->name) ?>
                        <span class="mx-1">·</span>
                        <?= Html::encode(Yii::$app->formatter->asDate($date, 'php:M j, Y')) ?>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="fx-pill"><?= count($students) ?> active students</span>
                    <span class="fx-pill" id="att-summary-pill">Present: 0 · Absent: 0 · Late: 0</span>
                    <?php if ($students): ?>
                        <button type="button" class="btn btn-sm btn-ghost" id="btn-mark-all-present">
                            <i class="fa-solid fa-check-double" aria-hidden="true"></i> Mark all present
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!$students): ?>
                <div class="fx-card-b text-muted">There are no active students assigned to this section.</div>
            <?php else: ?>
                <?= Html::beginForm(['index'], 'post', ['class' => 'attendance-form']) ?>
                    <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
                    <?= Html::hiddenInput('section_id', $section->id) ?>
                    <?= Html::hiddenInput('subject_id', $subject->id) ?>
                    <?= Html::hiddenInput('attendance_date', $date) ?>
                    <div class="table-responsive">
                        <table class="table fx-table">
                            <thead>
                                <tr>
                                    <th class="fx-col-idx">#</th>
                                    <th class="fx-col-reg">Registration No.</th>
                                    <th>Student</th>
                                    <th class="fx-col-stat">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $index => $student): ?>
                                    <?php
                                    $studentId = (int) $student->stu_master_id;
                                    $info = $student->info;
                                    ?>
                                    <tr>
                                        <td class="fx-col-idx"><?= $index + 1 ?></td>
                                        <td class="font-monospace"><?= Html::encode($info ? ($info->stu_unique_id ?: '-') : '-') ?></td>
                                        <td class="fw-semibold"><?= Html::encode($info ? $info->fullName : '(No profile)') ?></td>
                                        <td>
                                            <?= Html::dropDownList(
                                                'attendance[' . $studentId . ']',
                                                isset($attendanceByStudent[$studentId]) ? $attendanceByStudent[$studentId] : '',
                                                StudentAttendance::statusOptions(),
                                                [
                                                    'class' => 'form-select form-select-sm att-status-select',
                                                    'prompt' => 'Select status',
                                                    'required' => true,
                                                ]
                                            ) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="fx-card-f">
                        <?= Html::submitButton('<i class="fa-solid fa-check" aria-hidden="true"></i> Save attendance', ['class' => 'btn btn-primary px-4']) ?>
                    </div>
                <?= Html::endForm() ?>
                <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const selects = document.querySelectorAll('.att-status-select');
                    const summaryPill = document.getElementById('att-summary-pill');
                    const markAllBtn = document.getElementById('btn-mark-all-present');
                    function refreshSummary() {
                        let p = 0, a = 0, l = 0;
                        selects.forEach(function (s) {
                            if (s.value === '<?= StudentAttendance::STATUS_PRESENT ?>') p++;
                            else if (s.value === '<?= StudentAttendance::STATUS_ABSENT ?>') a++;
                            else if (s.value === '<?= StudentAttendance::STATUS_LATE ?>') l++;
                        });
                        if (summaryPill) summaryPill.textContent = 'Present: ' + p + ' · Absent: ' + a + ' · Late: ' + l;
                    }
                    selects.forEach(function (s) { s.addEventListener('change', refreshSummary); });
                    if (markAllBtn) {
                        markAllBtn.addEventListener('click', function () {
                            selects.forEach(function (s) { s.value = '<?= StudentAttendance::STATUS_PRESENT ?>'; });
                            refreshSummary();
                        });
                    }
                    refreshSummary();
                });
                </script>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
