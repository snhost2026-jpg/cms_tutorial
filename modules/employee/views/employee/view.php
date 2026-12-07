<?php

use app\components\DashboardDataService;
use app\modules\employee\models\Employee;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Employee $model */

$info = $model->info;
$this->title = $info === null ? 'Employee' : $info->fullName;
$this->params['breadcrumbs'][] = ['label' => 'Employee Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$dashboard = DashboardDataService::buildEmployeeDashboard($model);
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-0"><i class="fa-solid fa-user-tie text-primary me-2"></i>Employee Profile</h3>
    </div>
    <div class="d-flex gap-2">
        <?= Html::a('<i class="fa-solid fa-arrow-left me-1"></i> Back', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::a('<i class="fa-solid fa-pen me-1"></i> Edit', ['update', 'id' => $model->emp_master_id], ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<?= $this->render('_profile', [
    'model' => $model,
    'assignedClasses' => $dashboard['assignedClasses'] ?? [],
    'showAcademicTab' => true,
]) ?>
