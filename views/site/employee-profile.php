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
.employee-profile-page{--pf-pri:#4f46e5;--pf-ink:#0f172a;--pf-sub:#64748b;--pf-line:#e6eaf2;color:var(--pf-ink)}
.employee-profile-page .pf-head{display:flex;flex-wrap:wrap;align-items:center;gap:14px 16px;margin-bottom:22px}
.employee-profile-page .pf-ico{width:52px;height:52px;border-radius:16px;display:grid;place-items:center;color:#fff;font-size:21px;background:linear-gradient(135deg,#4f46e5,#8b5cf6);box-shadow:0 10px 22px rgba(79,70,229,.28)}
.employee-profile-page .pf-title{margin:0;font-size:24px;font-weight:700;letter-spacing:-.02em}
.employee-profile-page .pf-sub{margin:2px 0 0;font-size:13px;color:var(--pf-sub)}
.employee-profile-page .pf-actions{margin-left:auto;display:flex;flex-wrap:wrap;gap:8px}
.employee-profile-page .pf-btn{display:inline-flex;align-items:center;gap:8px;padding:9px 16px;border-radius:12px;font-size:13.5px;font-weight:600;color:var(--pf-ink);background:#fff;border:1px solid var(--pf-line);text-decoration:none;transition:all .18s ease}
.employee-profile-page .pf-btn:hover{color:var(--pf-pri);border-color:#c7d2fe;transform:translateY(-1px);box-shadow:0 6px 14px rgba(79,70,229,.10)}
.employee-profile-page .pf-btn.pri{color:#fff;background:var(--pf-pri);border-color:var(--pf-pri);box-shadow:0 8px 18px rgba(79,70,229,.28)}
.employee-profile-page .pf-btn.pri:hover{color:#fff;background:#4338ca}
.employee-profile-page .card{border:1px solid var(--pf-line)!important;border-radius:18px!important;box-shadow:none!important}
.employee-profile-page .nav-tabs{border-bottom:1px solid var(--pf-line);gap:2px;flex-wrap:nowrap;overflow-x:auto}
.employee-profile-page .nav-tabs .nav-link{border:0;border-bottom:3px solid transparent;border-radius:0;padding:11px 14px;color:var(--pf-sub);font-weight:600;white-space:nowrap}
.employee-profile-page .nav-tabs .nav-link:hover{color:var(--pf-ink)}
.employee-profile-page .nav-tabs .nav-link.active{color:var(--pf-pri);background:none;border-bottom-color:var(--pf-pri)}
.employee-profile-page .table thead th{font-size:11px;letter-spacing:.06em;text-transform:uppercase;color:var(--pf-sub)}
@media(max-width:575.98px){.employee-profile-page .pf-actions{margin-left:0;width:100%}.employee-profile-page .pf-title{font-size:20px}}
</style>

<div class="employee-profile-page">
    <div class="pf-head">
        <div class="pf-ico"><i class="fa-solid fa-id-card"></i></div>
        <div>
            <h1 class="pf-title">Employee Profile</h1>
            <p class="pf-sub">Personal, employment and academic assignment details.</p>
        </div>
        <div class="pf-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard', ['/site/employee-dashboard'], ['class' => 'pf-btn']) ?>
            <?= Html::a('<i class="fa-solid fa-key me-1"></i> Change Password', ['/site/change-password'], ['class' => 'pf-btn']) ?>
            <?php if (!empty($canManage)): ?>
                <?= Html::a('<i class="fa-solid fa-pen me-1"></i> Edit Record', ['/employee/employee/update', 'id' => $model->emp_master_id], ['class' => 'pf-btn pri']) ?>
            <?php endif; ?>
        </div>
    </div>

    <?= $this->render('@app/modules/employee/views/employee/_profile', [
        'model' => $model,
        'assignedClasses' => $assignedClasses ?? [],
        'showAcademicTab' => true,
    ]) ?>
</div>