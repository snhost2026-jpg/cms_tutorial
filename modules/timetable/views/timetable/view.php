<?php

use app\modules\timetable\models\CoachingTimetable;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var CoachingTimetable $model */
/** @var array $lists */
/** @var bool $canManage */

$this->title = $model->getDayLabel() . ' · ' . $model->getFormattedTimeRange();
$this->params['breadcrumbs'][] = ['label' => 'Weekly Timetable', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Slot #' . $model->id;

$meta = CoachingTimetable::classTypeMeta($model->class_type);
$sessionLabel = $lists['academic_session'][$model->academic_session_id] ?? ('Session #' . $model->academic_session_id);
$courseLabel = $model->course ? $model->course->name : ($lists['course'][$model->course_id] ?? ('Course #' . $model->course_id));
$batchLabel = $model->batch ? $model->batch->name : ($lists['batch'][$model->batch_id] ?? ('Batch #' . $model->batch_id));
$sectionLabel = $model->section
    ? $model->section->name
    : ($model->section_id ? ($lists['section'][$model->section_id] ?? ('Section #' . $model->section_id)) : 'Whole Batch (All Sections)');
$subjectLabel = $model->subject ? $model->subject->name : ($lists['subject'][$model->subject_id] ?? ('Subject #' . $model->subject_id));
$roomLabel = $model->room_id ? ($lists['room'][$model->room_id] ?? ('Room #' . $model->room_id)) : 'Not Assigned';
$isActive = (int) $model->status === CoachingTimetable::STATUS_ACTIVE;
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
    --fx-ok-soft: #e6f7ef; --fx-ok-ink: #046c4e;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); padding: 1.5rem; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .28rem .7rem; border-radius: 999px; font-size: .78rem; font-weight: 600; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-kv { padding: 1rem; border: 1px solid var(--fx-line); border-radius: 12px; background: var(--fx-surface-soft, #f8f7fc); height: 100%; }
.fx-kv-label { color: var(--fx-muted); font-size: .72rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
</style>

<div class="fx timetable-view-page">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Timetable · Slot #<?= (int) $model->id ?></div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub"><?= Html::encode($subjectLabel) ?> — <?= Html::encode($batchLabel) ?></p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-calendar-days me-1" aria-hidden="true"></i> Weekly View', [
                'index',
                'academic_session_id' => $model->academic_session_id,
                'course_id' => $model->course_id,
                'batch_id' => $model->batch_id,
            ], ['class' => 'btn btn-ghost']) ?>
            <?php if ($canManage): ?>
                <?= Html::a(
                    $isActive ? 'Deactivate' : 'Activate',
                    ['toggle-status', 'id' => $model->id],
                    [
                        'class' => 'btn btn-ghost',
                        'data-method' => 'post',
                    ]
                ) ?>
                <?= Html::a('<i class="fa-solid fa-trash-can me-1" aria-hidden="true"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-ghost text-danger',
                    'data-confirm' => 'Are you sure you want to delete this timetable slot?',
                    'data-method' => 'post',
                ]) ?>
                <?= Html::a('<i class="fa-solid fa-pen me-1" aria-hidden="true"></i> Update', ['update', 'id' => $model->id], [
                    'class' => 'btn btn-primary',
                ]) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="fx-card">
        <div class="d-flex align-items-center gap-2 mb-4 flex-wrap">
            <span class="fx-pill fx-tone-brand">
                <i class="fa-solid <?= $meta['icon'] ?>" aria-hidden="true"></i><?= Html::encode($model->class_type) ?>
            </span>
            <?php if ($isActive): ?>
                <span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Active</span>
            <?php else: ?>
                <span class="fx-pill fx-tone-neutral">Inactive</span>
            <?php endif; ?>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="fx-kv">
                    <div class="fx-kv-label">Academic Session</div>
                    <div class="fw-bold mt-1"><?= Html::encode($sessionLabel) ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fx-kv">
                    <div class="fx-kv-label">Course</div>
                    <div class="fw-bold mt-1"><?= Html::encode($courseLabel) ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fx-kv">
                    <div class="fx-kv-label">Batch &amp; Section</div>
                    <div class="fw-bold mt-1"><?= Html::encode($batchLabel) ?> · <?= Html::encode($sectionLabel) ?></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="fx-kv">
                    <div class="fx-kv-label">Subject</div>
                    <div class="fw-bold mt-1"><?= Html::encode($subjectLabel) ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fx-kv">
                    <div class="fx-kv-label">Teacher / Faculty</div>
                    <div class="fw-bold mt-1"><?= Html::encode($model->getTeacherDisplayName()) ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fx-kv">
                    <div class="fx-kv-label">Room</div>
                    <div class="fw-bold mt-1"><?= Html::encode($roomLabel) ?></div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="fx-kv">
                    <div class="fx-kv-label">Day &amp; Time</div>
                    <div class="fw-bold mt-1">
                        <?= Html::encode($model->getDayLabel()) ?> (<?= Html::encode($model->getFormattedTimeRange()) ?>)
                    </div>
                    <div class="text-muted small"><?= $model->getDurationMinutes() ?> minutes</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fx-kv">
                    <div class="fx-kv-label">Effective Period</div>
                    <div class="fw-bold mt-1">
                        <?= Html::encode($model->effective_from) ?> → <?= Html::encode($model->effective_to ?: 'Ongoing') ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="fx-kv">
                    <div class="fx-kv-label">Audit</div>
                    <div class="small mt-1 text-muted">
                        Created: <?= Html::encode($model->created_at ?: '-') ?><br>
                        Updated: <?= Html::encode($model->updated_at ?: '-') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
