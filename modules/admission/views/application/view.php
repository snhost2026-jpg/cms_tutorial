<?php

use app\modules\admission\models\AdmissionApplication;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\admission\models\AdmissionApplication */

$this->title = $model->getFullName();
$this->params['breadcrumbs'][] = ['label' => 'Admissions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->application_no ?: ('#' . $model->id);
?>
<div class="admission-application-view">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                <h3 class="fw-bold text-dark mb-0"><?= Html::encode($model->getFullName()) ?></h3>
                <span class="badge bg-light text-dark border font-monospace"><?= Html::encode($model->application_no ?: ('#' . $model->id)) ?></span>
                <span class="badge <?= $model->getStatusBadgeClass() ?> px-2 py-1">
                    <?= Html::encode(AdmissionApplication::statusOptions()[$model->status] ?? ucfirst($model->status)) ?>
                </span>
            </div>
            <p class="text-muted small mb-0">
                Admission Date: <?= $model->admission_date ? Yii::$app->formatter->asDate($model->admission_date) : 'Not set' ?>
                <?php if ($model->enquiry): ?>
                    &bull; Converted from Enquiry <?= Html::a(Html::encode($model->enquiry->enquiry_no), ['/admission/enquiry/view', 'id' => $model->enquiry->id]) ?>
                <?php endif; ?>
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <?php if ($model->stu_master_id): ?>
                <?= Html::a('<i class="fa-solid fa-user-graduate me-1"></i> View Enrolled Student', ['/student/stu-master/view', 'id' => $model->stu_master_id], ['class' => 'btn btn-success']) ?>
            <?php else: ?>
                <?= Html::a('<i class="fa-solid fa-user-plus me-1"></i> Approve &amp; Enroll Student', ['enroll', 'id' => $model->id], [
                    'class' => 'btn btn-success fw-semibold',
                    'data' => [
                        'method' => 'post',
                        'confirm' => 'Enroll this applicant into the Student module and create their student record?',
                    ],
                ]) ?>
                <?php if ($model->status === AdmissionApplication::STATUS_PENDING): ?>
                    <?= Html::a('<i class="fa-solid fa-check me-1"></i> Mark Approved', ['set-status', 'id' => $model->id, 'status' => AdmissionApplication::STATUS_APPROVED], [
                        'class' => 'btn btn-outline-info',
                        'data' => ['method' => 'post'],
                    ]) ?>
                    <?= Html::a('<i class="fa-solid fa-ban me-1"></i> Reject', ['set-status', 'id' => $model->id, 'status' => AdmissionApplication::STATUS_REJECTED], [
                        'class' => 'btn btn-outline-danger',
                        'data' => ['method' => 'post', 'confirm' => 'Reject this admission application?'],
                    ]) ?>
                <?php endif; ?>
            <?php endif; ?>
            <?= Html::a('<i class="fa-solid fa-pen me-1"></i> Edit', ['update', 'id' => $model->id], ['class' => 'btn btn-outline-dark']) ?>
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1"></i> Back', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    </div>

    <?php if ($model->student): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <i class="fa-solid fa-circle-check me-2"></i>
                <strong>Enrolled in Student Module!</strong>
                <?php if ($model->student->info && $model->student->info->stu_unique_id): ?>
                    Registration No: <span class="badge bg-white text-success font-monospace ms-1"><?= Html::encode($model->student->info->stu_unique_id) ?></span>
                <?php endif; ?>
            </div>
            <?= Html::a('Open Student Profile <i class="fa-solid fa-arrow-right ms-1"></i>', ['/student/stu-master/view', 'id' => $model->stu_master_id], ['class' => 'btn btn-sm btn-light text-success fw-semibold rounded-pill px-3']) ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-id-card text-primary me-2"></i>Personal &amp; Contact</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-6"><span class="text-muted small d-block">Full Name</span><strong><?= Html::encode($model->getFullName()) ?></strong></div>
                        <div class="col-6"><span class="text-muted small d-block">Gender</span><strong><?= $model->gender ? Html::encode($model->gender) : '—' ?></strong></div>
                        <div class="col-6"><span class="text-muted small d-block">Date of Birth</span><strong><?= $model->dob ? Yii::$app->formatter->asDate($model->dob) : '—' ?></strong></div>
                        <div class="col-6"><span class="text-muted small d-block">Mobile</span><strong><?= Html::encode($model->phone) ?></strong></div>
                        <div class="col-6"><span class="text-muted small d-block">WhatsApp</span><strong><?= $model->whatsapp_no ? Html::encode($model->whatsapp_no) : '—' ?></strong></div>
                        <div class="col-6"><span class="text-muted small d-block">Email</span><strong><?= $model->email ? Html::encode($model->email) : '—' ?></strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-graduation-cap text-success me-2"></i>Academic Placement</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-6"><span class="text-muted small d-block">Course</span><strong><?= $model->course ? Html::encode($model->course->name) : '—' ?></strong></div>
                        <div class="col-6"><span class="text-muted small d-block">Batch</span><strong><?= $model->batch ? Html::encode($model->batch->name) : '—' ?></strong></div>
                        <div class="col-6"><span class="text-muted small d-block">Section</span><strong><?= $model->section ? Html::encode($model->section->name) : '—' ?></strong></div>
                        <div class="col-6"><span class="text-muted small d-block">Previous School</span><strong><?= $model->prev_school_name ? Html::encode($model->prev_school_name) : '—' ?></strong></div>
                        <div class="col-6"><span class="text-muted small d-block">Previous Class</span><strong><?= $model->prev_class ? Html::encode($model->prev_class) : '—' ?></strong></div>
                        <div class="col-6"><span class="text-muted small d-block">Remarks</span><strong><?= $model->remarks ? Html::encode($model->remarks) : '—' ?></strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-users text-info me-2"></i>Family &amp; Address</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-3"><span class="text-muted small d-block">Father Name</span><strong><?= $model->father_name ? Html::encode($model->father_name) : '—' ?></strong></div>
                        <div class="col-md-3"><span class="text-muted small d-block">Father Mobile</span><strong><?= $model->father_mobile ? Html::encode($model->father_mobile) : '—' ?></strong></div>
                        <div class="col-md-3"><span class="text-muted small d-block">Mother Name</span><strong><?= $model->mother_name ? Html::encode($model->mother_name) : '—' ?></strong></div>
                        <div class="col-md-3"><span class="text-muted small d-block">Guardian Name</span><strong><?= $model->guardian_name ? Html::encode($model->guardian_name) : '—' ?></strong></div>
                        <div class="col-md-12">
                            <span class="text-muted small d-block">Address</span>
                            <strong>
                                <?php
                                $addr = array_filter([$model->address_line, $model->city, $model->state, $model->pincode]);
                                echo $addr ? Html::encode(implode(', ', $addr)) : '—';
                                ?>
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
