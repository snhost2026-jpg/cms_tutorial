<?php

use app\modules\timetable\models\CoachingTimetable;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $context */
/** @var bool $isReady */
/** @var CoachingTimetable[] $rows */
/** @var array<int|string, string> $rowErrors */
/** @var array $lists */
/** @var array $placementMeta */

$this->title = 'Weekly Timetable Builder';
$this->params['breadcrumbs'][] = ['label' => 'Weekly Timetable', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$days = CoachingTimetable::dayOptions();

// Organize loaded/submitted rows by day_of_week preserving original index for error mapping
$rowsByDay = [];
foreach ($days as $dayNum => $dayLabel) {
    $rowsByDay[$dayNum] = [];
}
foreach ($rows as $rowKey => $rowModel) {
    $d = (int) ($rowModel->day_of_week ?: 1);
    if (!isset($rowsByDay[$d])) {
        $d = 1;
    }
    $rowsByDay[$d][$rowKey] = $rowModel;
}

// Filter subject options to the chosen course_id when possible
$courseSubjectOptions = [];
if ($isReady && !empty($lists['subject'])) {
    foreach ($lists['subject'] as $subId => $subLabel) {
        $mappedCourse = $placementMeta['subjectByCourse'][$subId] ?? null;
        if ($mappedCourse === null || (int) $mappedCourse === (int) $context['course_id']) {
            $courseSubjectOptions[$subId] = $subLabel;
        }
    }
}
if (empty($courseSubjectOptions)) {
    $courseSubjectOptions = $lists['subject'] ?? [];
}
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
    border-radius: 12px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .7rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost {
    background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink);
}
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }
.fx .btn-ghost-danger {
    background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-bad-ink);
}
.fx .btn-ghost-danger:hover { background: var(--fx-bad-soft); border-color: var(--fx-bad); color: var(--fx-bad-ink); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 18px; box-shadow: var(--fx-shadow);
}
.fx-card-h {
    display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); flex-wrap: wrap;
}
.fx-card-t { font-size: .95rem; font-weight: 700; margin: 0; color: var(--fx-ink); }
.fx-card-b { padding: 1.25rem; }

.fx .form-label {
    font-size: .74rem; font-weight: 600; color: var(--fx-muted);
    text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem;
}
.fx .form-control, .fx .form-select {
    border: 1px solid var(--fx-line); border-radius: 12px;
    font-size: .86rem; color: var(--fx-ink); background-color: var(--fx-surface);
}
.fx .form-control:focus, .fx .form-select:focus {
    border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft);
}

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .26rem .68rem;
    border-radius: 999px; font-size: .76rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-brand   { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }

.builder-slot-row {
    border: 1px solid var(--fx-line);
    border-radius: 12px;
    padding: .75rem;
    margin-bottom: .5rem;
    background: var(--fx-surface-soft);
    transition: border-color .15s ease, background .15s ease;
}
.builder-slot-row:hover { border-color: var(--fx-brand-line); }
.builder-slot-row.has-error { border-color: var(--fx-bad); background: var(--fx-bad-soft); }
.fx-slot-lbl { font-size: .68rem; font-weight: 600; color: var(--fx-muted); margin-bottom: .15rem; display: block; }

.fx-empty { padding: 3rem 1.25rem; text-align: center; }
.fx-empty-ico {
    width: 52px; height: 52px; border-radius: 14px; margin: 0 auto .85rem;
    background: var(--fx-brand-soft); color: var(--fx-brand);
    display: inline-flex; align-items: center; justify-content: center; font-size: 1.25rem;
}
.fx-empty h6 { font-weight: 700; color: var(--fx-ink); margin-bottom: .3rem; }
.fx-empty p { color: var(--fx-muted); font-size: .88rem; margin: 0; }
</style>

<div class="fx timetable-builder-page">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Timetable</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Create or update a complete Monday–Sunday schedule for a coaching batch in one view.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-calendar-days" aria-hidden="true"></i> View Weekly Grid', array_filter([
                'index',
                'academic_session_id' => $context['academic_session_id'],
                'course_id' => $context['course_id'],
                'batch_id' => $context['batch_id'],
                'section_id' => $context['section_id'],
            ]), ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-plus" aria-hidden="true"></i> Single Slot Form', ['create'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

<!-- STEP 1: SELECT PLACEMENT CONTEXT -->
    <div class="fx-card mb-4">
        <div class="fx-card-h">
            <h6 class="fx-card-t">
                <i class="fa-solid fa-sliders me-2 text-muted" aria-hidden="true"></i>1. Select Batch &amp; Effective Period
            </h6>
        </div>
        <div class="fx-card-b">
            <?= Html::beginForm(['builder'], 'get', ['class' => 'row g-3 align-items-end']) ?>
                <div class="col-md-2">
                    <label class="form-label">Academic Session <span class="text-danger">*</span></label>
                    <?php if (!empty($lists['academic_session'])): ?>
                        <?= Html::dropDownList('academic_session_id', $context['academic_session_id'], $lists['academic_session'], [
                            'class' => 'form-select',
                            'required' => true,
                        ]) ?>
                    <?php else: ?>
                        <?= Html::input('number', 'academic_session_id', $context['academic_session_id'], [
                            'class' => 'form-control',
                            'min' => 1,
                            'required' => true,
                        ]) ?>
                    <?php endif; ?>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Course <span class="text-danger">*</span></label>
                    <?= Html::dropDownList('course_id', $context['course_id'], $lists['course'], [
                        'id' => 'builder-course-id',
                        'class' => 'form-select',
                        'prompt' => 'Select Course',
                        'required' => true,
                    ]) ?>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Batch <span class="text-danger">*</span></label>
                    <?= Html::dropDownList('batch_id', $context['batch_id'], $lists['batch'], [
                        'id' => 'builder-batch-id',
                        'class' => 'form-select',
                        'prompt' => 'Select Batch',
                        'required' => true,
                    ]) ?>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Section <span class="text-muted fw-normal">(Optional)</span></label>
                    <?= Html::dropDownList('section_id', $context['section_id'], $lists['section'], [
                        'id' => 'builder-section-id',
                        'class' => 'form-select',
                        'prompt' => 'Whole Batch',
                    ]) ?>
                </div>

                <div class="col-md-2">
                    <?= Html::submitButton('<i class="fa-solid fa-calendar-check" aria-hidden="true"></i> Load Week', [
                        'class' => 'btn btn-primary w-100 justify-content-center',
                    ]) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>

    <?php if (!$isReady): ?>
        <div class="fx-card">
            <div class="fx-empty">
                <div class="fx-empty-ico"><i class="fa-solid fa-arrow-up-long" aria-hidden="true"></i></div>
                <h6>Choose an Academic Session, Course, and Batch above</h6>
                <p>Once loaded, you can add, edit, copy, or remove periods across Monday–Sunday and save the entire weekly timetable together.</p>
            </div>
        </div>
    <?php else: ?>
        <!-- STEP 2: MONDAY–SUNDAY WEEKLY SCHEDULE EDITOR -->
        <?= Html::beginForm([
            'builder',
            'academic_session_id' => $context['academic_session_id'],
            'course_id' => $context['course_id'],
            'batch_id' => $context['batch_id'],
            'section_id' => $context['section_id'],
        ], 'post', ['id' => 'weekly-builder-form']) ?>

            <?= Html::hiddenInput('context[academic_session_id]', $context['academic_session_id']) ?>
            <?= Html::hiddenInput('context[course_id]', $context['course_id']) ?>
            <?= Html::hiddenInput('context[batch_id]', $context['batch_id']) ?>
            <?= Html::hiddenInput('context[section_id]', $context['section_id'] ?? '') ?>
            <?= Html::hiddenInput('deleted_ids', '', ['id' => 'builder-deleted-ids']) ?>

            <!-- Default Effective Date Range Bar -->
            <div class="fx-card mb-4">
                <div class="fx-card-b">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <div class="small text-muted">Editing Weekly Timetable For</div>
                            <div class="fw-bold mt-1">
                                <?= Html::encode($lists['course'][$context['course_id']] ?? ('Course #' . $context['course_id'])) ?>
                                <span class="text-muted mx-1">/</span>
                                <?= Html::encode($lists['batch'][$context['batch_id']] ?? ('Batch #' . $context['batch_id'])) ?>
                                <?php if ($context['section_id']): ?>
                                    <span class="fx-pill fx-pill-brand ms-1">
                                        <?= Html::encode($lists['section'][$context['section_id']] ?? ('Section #' . $context['section_id'])) ?>
                                    </span>
                                <?php else: ?>
                                    <span class="fx-pill fx-pill-neutral ms-1">Whole Batch</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Effective From <span class="text-danger">*</span></label>
                            <?= Html::input('date', 'context[effective_from]', $context['effective_from'], [
                                'class' => 'form-control form-control-sm',
                                'required' => true,
                            ]) ?>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Effective To <span class="text-muted fw-normal">(Optional)</span></label>
                            <?= Html::input('date', 'context[effective_to]', $context['effective_to'], [
                                'class' => 'form-control form-control-sm',
                            ]) ?>
                        </div>
                        <div class="col-md-2 text-md-end">
                            <?= Html::submitButton('<i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save Week', [
                                'class' => 'btn btn-primary w-100 justify-content-center',
                            ]) ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Day Sections (Monday .. Sunday) -->
            <?php foreach ($days as $dayNum => $dayName): ?>
                <?php $dayRows = $rowsByDay[$dayNum] ?? []; ?>
                <div class="fx-card mb-3 builder-day-card" data-day="<?= $dayNum ?>">
                    <div class="fx-card-h">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fx-pill fx-pill-brand"><?= Html::encode($dayName) ?></span>
                            <span class="text-muted small builder-day-count" id="day-count-<?= $dayNum ?>">
                                <?= count($dayRows) ?> <?= count($dayRows) === 1 ? 'slot' : 'slots' ?>
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-ghost dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fa-regular fa-copy" aria-hidden="true"></i> Copy <?= Html::encode(CoachingTimetable::dayShortOptions()[$dayNum]) ?> to...
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <?php foreach ($days as $targetDayNum => $targetDayName): ?>
                                        <?php if ($targetDayNum === $dayNum) continue; ?>
                                        <li>
                                            <button type="button" class="dropdown-item builder-copy-day-btn"
                                                    data-from-day="<?= $dayNum ?>" data-to-day="<?= $targetDayNum ?>">
                                                Copy to <?= Html::encode($targetDayName) ?>
                                            </button>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <button type="button" class="btn btn-sm btn-ghost builder-add-slot-btn" data-day="<?= $dayNum ?>">
                                <i class="fa-solid fa-plus" aria-hidden="true"></i> Add Period
                            </button>
                        </div>
                    </div>

                    <div class="fx-card-b">
                        <div class="builder-rows-container" id="builder-rows-day-<?= $dayNum ?>">
                            <?php foreach ($dayRows as $rowKey => $slot): ?>
                                <?php $err = $rowErrors[$rowKey] ?? null; ?>
                                <div class="builder-slot-row <?= $err ? 'has-error' : '' ?>" data-row-index="<?= Html::encode((string) $rowKey) ?>">
                                    <?= Html::hiddenInput("slots[{$rowKey}][id]", $slot->id ?: '', ['class' => 'slot-id-input']) ?>
                                    <?= Html::hiddenInput("slots[{$rowKey}][day_of_week]", $dayNum, ['class' => 'slot-day-input']) ?>

                                    <div class="row g-2 align-items-center">
                                        <div class="col-6 col-md-2">
                                            <label class="fx-slot-lbl">Start</label>
                                            <?= Html::input('time', "slots[{$rowKey}][start_time]", $slot->getInputTime('start_time'), [
                                                'class' => 'form-control form-control-sm slot-start',
                                                'required' => true,
                                            ]) ?>
                                        </div>
                                        <div class="col-6 col-md-2">
                                            <label class="fx-slot-lbl">End</label>
                                            <?= Html::input('time', "slots[{$rowKey}][end_time]", $slot->getInputTime('end_time'), [
                                                'class' => 'form-control form-control-sm slot-end',
                                                'required' => true,
                                            ]) ?>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="fx-slot-lbl">Subject</label>
                                            <?php if (!empty($courseSubjectOptions)): ?>
                                                <?= Html::dropDownList("slots[{$rowKey}][subject_id]", $slot->subject_id, $courseSubjectOptions, [
                                                    'class' => 'form-select form-select-sm slot-subject',
                                                    'prompt' => 'Select Subject',
                                                    'required' => true,
                                                ]) ?>
                                            <?php else: ?>
                                                <?= Html::input('number', "slots[{$rowKey}][subject_id]", $slot->subject_id, [
                                                    'class' => 'form-control form-control-sm slot-subject',
                                                    'placeholder' => 'Subject ID',
                                                    'min' => 1,
                                                    'required' => true,
                                                ]) ?>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="fx-slot-lbl">Teacher</label>
                                            <?php if (!empty($lists['employee'])): ?>
                                                <?= Html::dropDownList("slots[{$rowKey}][employee_id]", $slot->employee_id, $lists['employee'], [
                                                    'class' => 'form-select form-select-sm slot-employee',
                                                    'prompt' => 'Select Teacher',
                                                    'required' => true,
                                                ]) ?>
                                            <?php else: ?>
                                                <?= Html::input('number', "slots[{$rowKey}][employee_id]", $slot->employee_id, [
                                                    'class' => 'form-control form-control-sm slot-employee',
                                                    'placeholder' => 'Employee ID',
                                                    'min' => 1,
                                                    'required' => true,
                                                ]) ?>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-6 col-md-1">
                                            <label class="fx-slot-lbl">Type</label>
                                            <?= Html::dropDownList("slots[{$rowKey}][class_type]", $slot->class_type ?: CoachingTimetable::TYPE_THEORY, CoachingTimetable::classTypeOptions(), [
                                                'class' => 'form-select form-select-sm slot-type',
                                            ]) ?>
                                        </div>
                                        <div class="col-4 col-md-1">
                                            <label class="fx-slot-lbl">Room</label>
                                            <?php if (!empty($lists['room'])): ?>
                                                <?= Html::dropDownList("slots[{$rowKey}][room_id]", $slot->room_id, $lists['room'], [
                                                    'class' => 'form-select form-select-sm slot-room',
                                                    'prompt' => '-',
                                                ]) ?>
                                            <?php else: ?>
                                                <?= Html::input('number', "slots[{$rowKey}][room_id]", $slot->room_id, [
                                                    'class' => 'form-control form-control-sm slot-room',
                                                    'placeholder' => '#',
                                                    'min' => 1,
                                                ]) ?>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-2 col-md-1 d-flex align-items-end justify-content-end gap-1 pt-3">
                                            <?= Html::hiddenInput("slots[{$rowKey}][status]", $slot->status ?? CoachingTimetable::STATUS_ACTIVE, ['class' => 'slot-status']) ?>
                                            <button type="button" class="btn btn-sm btn-ghost-danger builder-remove-row-btn" aria-label="Remove slot" title="Remove slot">
                                                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <?php if ($err): ?>
                                        <div class="text-danger small fw-semibold mt-1">
                                            <i class="fa-solid fa-triangle-exclamation me-1" aria-hidden="true"></i><?= Html::encode($err) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="text-muted small text-center py-2 builder-empty-msg <?= !empty($dayRows) ? 'd-none' : '' ?>" id="builder-empty-<?= $dayNum ?>">
                            No periods scheduled on <?= Html::encode($dayName) ?>. Click <strong>+ Add Period</strong> to add one.
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="d-flex justify-content-end gap-2 mt-4 mb-5">
                <?= Html::a('Cancel', array_filter([
                    'index',
                    'academic_session_id' => $context['academic_session_id'],
                    'course_id' => $context['course_id'],
                    'batch_id' => $context['batch_id'],
                ]), ['class' => 'btn btn-ghost px-4']) ?>
                <?= Html::submitButton('<i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Save Weekly Timetable', [
                    'class' => 'btn btn-primary px-4',
                ]) ?>
            </div>
        <?= Html::endForm() ?>

        <!-- Hidden Row Template for Client-Side Period Addition -->
        <template id="builder-row-template">
            <div class="builder-slot-row">
                <input type="hidden" name="slots[__IDX__][id]" value="" class="slot-id-input">
                <input type="hidden" name="slots[__IDX__][day_of_week]" value="__DAY__" class="slot-day-input">
                <div class="row g-2 align-items-center">
                    <div class="col-6 col-md-2">
                        <label class="fx-slot-lbl">Start</label>
                        <input type="time" name="slots[__IDX__][start_time]" value="__START__" class="form-control form-control-sm slot-start" required>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="fx-slot-lbl">End</label>
                        <input type="time" name="slots[__IDX__][end_time]" value="__END__" class="form-control form-control-sm slot-end" required>
                    </div>
                    <div class="col-md-3">
                        <label class="fx-slot-lbl">Subject</label>
                        <?php if (!empty($courseSubjectOptions)): ?>
                            <?= Html::dropDownList('slots[__IDX__][subject_id]', null, $courseSubjectOptions, [
                                'class' => 'form-select form-select-sm slot-subject',
                                'prompt' => 'Select Subject',
                                'required' => true,
                            ]) ?>
                        <?php else: ?>
                            <input type="number" name="slots[__IDX__][subject_id]" class="form-control form-control-sm slot-subject" placeholder="Subject ID" min="1" required>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-2">
                        <label class="fx-slot-lbl">Teacher</label>
                        <?php if (!empty($lists['employee'])): ?>
                            <?= Html::dropDownList('slots[__IDX__][employee_id]', null, $lists['employee'], [
                                'class' => 'form-select form-select-sm slot-employee',
                                'prompt' => 'Select Teacher',
                                'required' => true,
                            ]) ?>
                        <?php else: ?>
                            <input type="number" name="slots[__IDX__][employee_id]" class="form-control form-control-sm slot-employee" placeholder="Employee ID" min="1" required>
                        <?php endif; ?>
                    </div>
                    <div class="col-6 col-md-1">
                        <label class="fx-slot-lbl">Type</label>
                        <?= Html::dropDownList('slots[__IDX__][class_type]', CoachingTimetable::TYPE_THEORY, CoachingTimetable::classTypeOptions(), [
                            'class' => 'form-select form-select-sm slot-type',
                        ]) ?>
                    </div>
                    <div class="col-4 col-md-1">
                        <label class="fx-slot-lbl">Room</label>
                        <?php if (!empty($lists['room'])): ?>
                            <?= Html::dropDownList('slots[__IDX__][room_id]', null, $lists['room'], [
                                'class' => 'form-select form-select-sm slot-room',
                                'prompt' => '-',
                            ]) ?>
                        <?php else: ?>
                            <input type="number" name="slots[__IDX__][room_id]" class="form-control form-control-sm slot-room" placeholder="#" min="1">
                        <?php endif; ?>
                    </div>
                    <div class="col-2 col-md-1 d-flex align-items-end justify-content-end gap-1 pt-3">
                        <input type="hidden" name="slots[__IDX__][status]" value="1" class="slot-status">
                        <button type="button" class="btn btn-sm btn-ghost-danger builder-remove-row-btn" aria-label="Remove slot" title="Remove slot">
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const meta = <?= json_encode($placementMeta) ?>;
    const courseSelect = document.getElementById('builder-course-id');
    const batchSelect = document.getElementById('builder-batch-id');
    const sectionSelect = document.getElementById('builder-section-id');

    function syncContextSelectors() {
        const cId = courseSelect && courseSelect.value ? parseInt(courseSelect.value, 10) : null;
        if (batchSelect && Object.keys(meta.batchByCourse || {}).length > 0) {
            Array.from(batchSelect.options).forEach(function (opt) {
                if (!opt.value) return;
                opt.hidden = Boolean(cId && meta.batchByCourse[opt.value] !== cId);
            });
            if (batchSelect.value && cId && meta.batchByCourse[batchSelect.value] !== cId) {
                batchSelect.value = '';
            }
        }
        const bId = batchSelect && batchSelect.value ? parseInt(batchSelect.value, 10) : null;
        if (sectionSelect && Object.keys(meta.sectionByCourseAndBatch || {}).length > 0) {
            Array.from(sectionSelect.options).forEach(function (opt) {
                if (!opt.value) return;
                const pair = meta.sectionByCourseAndBatch[opt.value];
                opt.hidden = Boolean((cId && (!pair || pair[0] !== cId)) || (bId && (!pair || pair[1] !== bId)));
            });
            if (sectionSelect.value) {
                const pair = meta.sectionByCourseAndBatch[sectionSelect.value];
                if ((cId && (!pair || pair[0] !== cId)) || (bId && (!pair || pair[1] !== bId))) {
                    sectionSelect.value = '';
                }
            }
        }
    }

    if (courseSelect) courseSelect.addEventListener('change', syncContextSelectors);
    if (batchSelect) batchSelect.addEventListener('change', syncContextSelectors);
    syncContextSelectors();

    const rowTemplate = document.getElementById('builder-row-template');
    if (!rowTemplate) return;

    let nextIdx = 1000;
    const deletedIds = [];
    const deletedInput = document.getElementById('builder-deleted-ids');
    const activeCourseId = <?= (int) ($context['course_id'] ?? 0) ?>;
    const activeBatchId = <?= (int) ($context['batch_id'] ?? 0) ?>;
    const activeSectionId = <?= (int) ($context['section_id'] ?? 0) ?>;

    function addHour(hhmm) {
        if (!hhmm || !/^\d{2}:\d{2}/.test(hhmm)) return '10:00';
        const parts = hhmm.split(':');
        const h = Math.min(23, parseInt(parts[0], 10) + 1);
        return String(h).padStart(2, '0') + ':' + parts[1].slice(0, 2);
    }

    function refreshDayCount(day) {
        const container = document.getElementById('builder-rows-day-' + day);
        const badge = document.getElementById('day-count-' + day);
        const emptyMsg = document.getElementById('builder-empty-' + day);
        if (!container) return;
        const count = container.querySelectorAll('.builder-slot-row').length;
        if (badge) badge.textContent = count + (count === 1 ? ' slot' : ' slots');
        if (emptyMsg) emptyMsg.classList.toggle('d-none', count > 0);
    }

    function appendPeriodRow(day, preset) {
        const container = document.getElementById('builder-rows-day-' + day);
        if (!container) return;

        let startTime = '09:00';
        const existingEnds = container.querySelectorAll('.slot-end');
        if (existingEnds.length > 0) {
            const lastEnd = existingEnds[existingEnds.length - 1].value;
            if (lastEnd) startTime = lastEnd.slice(0, 5);
        }
        let endTime = addHour(startTime);

        if (preset) {
            startTime = preset.start || startTime;
            endTime = preset.end || endTime;
        }

        const idx = 'new_' + (++nextIdx);
        const html = rowTemplate.innerHTML
            .replaceAll('__IDX__', idx)
            .replaceAll('__DAY__', String(day))
            .replaceAll('__START__', startTime)
            .replaceAll('__END__', endTime);

        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const rowEl = wrapper.firstElementChild;

        if (preset) {
            if (preset.subject) rowEl.querySelector('.slot-subject').value = preset.subject;
            if (preset.employee) rowEl.querySelector('.slot-employee').value = preset.employee;
            if (preset.type) rowEl.querySelector('.slot-type').value = preset.type;
            if (preset.room) rowEl.querySelector('.slot-room').value = preset.room;
        }

        container.appendChild(rowEl);
        refreshDayCount(day);
    }

    document.querySelectorAll('.builder-add-slot-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            appendPeriodRow(btn.getAttribute('data-day'), null);
        });
    });

    document.querySelectorAll('.builder-copy-day-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const fromDay = btn.getAttribute('data-from-day');
            const toDay = btn.getAttribute('data-to-day');
            const fromContainer = document.getElementById('builder-rows-day-' + fromDay);
            if (!fromContainer) return;

            fromContainer.querySelectorAll('.builder-slot-row').forEach(function (srcRow) {
                appendPeriodRow(toDay, {
                    start: srcRow.querySelector('.slot-start').value,
                    end: srcRow.querySelector('.slot-end').value,
                    subject: srcRow.querySelector('.slot-subject').value,
                    employee: srcRow.querySelector('.slot-employee').value,
                    type: srcRow.querySelector('.slot-type').value,
                    room: srcRow.querySelector('.slot-room').value
                });
            });
        });
    });

    document.getElementById('weekly-builder-form').addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.builder-remove-row-btn');
        if (!removeBtn) return;

        const rowEl = removeBtn.closest('.builder-slot-row');
        const dayCard = removeBtn.closest('.builder-day-card');
        const idInput = rowEl.querySelector('.slot-id-input');
        if (idInput && idInput.value) {
            deletedIds.push(idInput.value);
            deletedInput.value = deletedIds.join(',');
        }
        rowEl.remove();
        if (dayCard) refreshDayCount(dayCard.getAttribute('data-day'));
    });

    // Auto-suggest assigned teacher when subject changes
    document.getElementById('weekly-builder-form').addEventListener('change', function (e) {
        if (!e.target.classList.contains('slot-subject')) return;
        const rowEl = e.target.closest('.builder-slot-row');
        const empInput = rowEl ? rowEl.querySelector('.slot-employee') : null;
        if (!empInput || empInput.value) return;

        const subId = e.target.value;
        const assignedMap = meta.assignedTeachers || {};
        const exactKey = activeCourseId + ':' + activeBatchId + ':' + activeSectionId + ':' + subId;
        const batchKey = activeCourseId + ':' + activeBatchId + ':0:' + subId;
        const suggestedEmp = assignedMap[exactKey] || assignedMap[batchKey];
        if (suggestedEmp) {
            empInput.value = String(suggestedEmp);
        }
    });
});
</script>
