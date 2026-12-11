<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\timetable\models\CoachingTimetable $model */
/** @var array $lists */
/** @var array $placementMeta */

$this->title = 'Update Timetable Slot #' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Weekly Timetable', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Slot #' . $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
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
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .78rem; padding: .3rem .65rem; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); margin-bottom: 1.25rem; overflow: hidden; }
.fx-card-head { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .5rem; padding: .95rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
.fx-card-body { padding: 1.25rem; }
.fx-actions-bar { display: flex; justify-content: flex-end; gap: .5rem; margin-bottom: 1.5rem; }
.fx .form-label { font-size: .82rem; font-weight: 600; color: var(--fx-ink); }
</style>

<div class="fx timetable-update-page">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Timetable · Edit Slot</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Modify day, time, teacher, room, or validity dates for this scheduled period.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-calendar-days me-1" aria-hidden="true"></i> Weekly View', [
                'index',
                'academic_session_id' => $model->academic_session_id,
                'course_id' => $model->course_id,
                'batch_id' => $model->batch_id,
            ], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <?= $this->render('_form', [
        'model' => $model,
        'lists' => $lists,
        'placementMeta' => $placementMeta,
    ]) ?>
</div>
