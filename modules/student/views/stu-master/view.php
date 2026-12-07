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
?>
<div class="student-view">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h3 class="mb-0 fw-bold"><i class="fa-solid fa-user-graduate text-primary me-2"></i>Student Profile</h3>
            <p class="text-muted small mb-0">Organized student identity, academic, guardian, fee, and attendance records.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1"></i> Back to List', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            <?= Html::a('<i class="fa-solid fa-pen-to-square me-1"></i> Edit', ['update', 'id' => $master->stu_master_id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('<i class="fa-solid fa-trash me-1"></i> Delete', ['delete', 'id' => $master->stu_master_id], [
                'class' => 'btn btn-outline-danger',
                'data' => ['confirm' => 'Move this student to the trash?', 'method' => 'post'],
            ]) ?>
        </div>
    </div>

    <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
        <div class="alert alert-<?= $type === 'error' ? 'danger' : Html::encode($type) ?> alert-dismissible fade show shadow-sm" role="alert">
            <?= Html::encode($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endforeach; ?>

    <?= $this->render('_profile', [
        'master' => $master,
        'dashboard' => $dashboard,
    ]) ?>
</div>
