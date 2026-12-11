<?php

use app\components\DashboardDataService;
use app\modules\student\models\StuInfo;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $master app\modules\student\models\StuMaster */
/* @var $lists array */

$info = $master->info ? $master->info : new StuInfo();
$this->title = $info->fullName ?: 'Student #' . $master->stu_master_id;
$this->params['breadcrumbs'][] = ['label' => 'Student Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$dashboard = DashboardDataService::buildStudentDashboard($master);

$flashIcons = [
    'success' => 'fa-circle-check',
    'danger' => 'fa-circle-exclamation',
    'warning' => 'fa-triangle-exclamation',
    'info' => 'fa-circle-info',
];
?>

<style>
.fx-view-wrap {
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
.fx-view-wrap *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx-view-wrap .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx-view-wrap .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx-view-wrap .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
</style>

<div class="fx-view-wrap student-view">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Students · Profile</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Organized student identity, academic, guardian, fee, and attendance records.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to List', ['index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-trash me-1" aria-hidden="true"></i> Delete', ['delete', 'id' => $master->stu_master_id], [
                'class' => 'btn btn-ghost text-danger',
                'data' => ['confirm' => 'Move this student to the trash?', 'method' => 'post'],
            ]) ?>
            <?= Html::a('<i class="fa-solid fa-pen-to-square me-1" aria-hidden="true"></i> Edit', ['update', 'id' => $master->stu_master_id], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

<?= $this->render('_profile', [
        'master' => $master,
        'dashboard' => $dashboard,
    ]) ?>
</div>
