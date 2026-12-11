<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $master app\modules\student\models\StuMaster */
/* @var $info app\modules\student\models\StuInfo */
/* @var $lists array */

$fullName = $info ? $info->fullName : '';
$this->title = 'Update: ' . ($fullName ?: ('Student #' . $master->stu_master_id));
$this->params['breadcrumbs'][] = ['label' => 'Students', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $fullName ?: ('#' . $master->stu_master_id), 'url' => ['view', 'id' => $master->stu_master_id]];
$this->params['breadcrumbs'][] = 'Update';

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
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); margin-bottom: 1.25rem; overflow: hidden; }
.fx-card-head { padding: .95rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
.fx-card-body { padding: 1.25rem; }
.fx-subhead { margin: 0 0 .75rem; color: var(--fx-muted); font-size: .78rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; }
.fx-thumb-preview { width: 96px; height: 96px; object-fit: cover; border-radius: 12px; border: 1px solid var(--fx-line); }
.fx-actions-bar { display: flex; justify-content: flex-end; gap: .5rem; margin-top: .5rem; margin-bottom: 1.5rem; }
.fx .form-label { font-size: .82rem; font-weight: 600; color: var(--fx-ink); }
</style>

<div class="fx student-update">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Students · Edit</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Update profile, class placement, family details and emergency contact.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-eye me-1" aria-hidden="true"></i> View Profile', ['view', 'id' => $master->stu_master_id], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back', ['index'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

<?= $this->render('_form', ['master' => $master, 'info' => $info, 'lists' => $lists]) ?>
</div>
