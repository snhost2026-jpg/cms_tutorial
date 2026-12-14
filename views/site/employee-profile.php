<?php

use app\modules\employee\models\Employee;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Employee $model */
/** @var array $assignedClasses */
/** @var bool $canManage */

$info = $model->info;
$this->title = 'Employee Profile: ' . ($info ? $info->fullName : ('#' . $model->emp_master_id));
$this->params['breadcrumbs'][] = ['label' => 'Employee Dashboard', 'url' => ['/site/employee-dashboard']];
$this->params['breadcrumbs'][] = $info ? $info->fullName : 'Profile';
?>

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface: #ffffff;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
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
</style>

<div class="fx employee-profile-page">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Employee</div>
            <h1 class="fx-title">Employee Profile</h1>
            <p class="fx-sub">Personal, employment and academic assignment details.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Dashboard', ['/site/employee-dashboard'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-key" aria-hidden="true"></i> Change Password', ['/site/change-password'], ['class' => 'btn btn-ghost']) ?>
            <?php if (!empty($canManage)): ?>
                <?= Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i> Edit Record', ['/employee/employee/update', 'id' => $model->emp_master_id], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>
    </div>

    <?= $this->render('@app/modules/employee/views/employee/_profile', [
        'model' => $model,
        'assignedClasses' => $assignedClasses ?? [],
        'showAcademicTab' => true,
    ]) ?>
</div>
