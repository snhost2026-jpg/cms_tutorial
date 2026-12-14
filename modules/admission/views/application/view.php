<?php

use app\modules\admission\models\AdmissionApplication;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\admission\models\AdmissionApplication */

$this->title = $model->getFullName();
$this->params['breadcrumbs'][] = ['label' => 'Admissions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->application_no ?: ('#' . $model->id);

$stTone = $model->status === AdmissionApplication::STATUS_ENROLLED ? 'ok'
    : ($model->status === AdmissionApplication::STATUS_APPROVED ? 'info'
    : ($model->status === AdmissionApplication::STATUS_REJECTED ? 'bad' : 'warn'));
$stIcon = $model->status === AdmissionApplication::STATUS_ENROLLED || $model->status === AdmissionApplication::STATUS_APPROVED
    ? 'fa-circle-check'
    : ($model->status === AdmissionApplication::STATUS_REJECTED ? 'fa-circle-xmark' : 'fa-hourglass-half');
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
    --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
    --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
    --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .75rem; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-card-head { padding: .95rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
.fx-card-body { padding: 1.25rem; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .78rem; font-weight: 600; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-banner-ok {
    display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem;
    padding: .9rem 1.15rem; margin-bottom: 1.5rem;
    border: 1px solid #b7e6d1; border-radius: 12px;
    background: var(--fx-ok-soft); color: var(--fx-ok-ink);
}
</style>

<div class="fx admission-application-view">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Admissions · Application</div>
            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                <h1 class="fx-title mb-0"><?= Html::encode($model->getFullName()) ?></h1>
                <span class="fx-pill fx-tone-neutral fx-mono"><?= Html::encode($model->application_no ?: ('#' . $model->id)) ?></span>
                <span class="fx-pill fx-tone-<?= $stTone ?>">
                    <i class="fa-solid <?= $stIcon ?>" aria-hidden="true"></i>
                    <?= Html::encode(AdmissionApplication::statusOptions()[$model->status] ?? ucfirst($model->status)) ?>
                </span>
            </div>
            <p class="fx-sub">
                Admission Date: <?= $model->admission_date ? Yii::$app->formatter->asDate($model->admission_date) : 'Not set' ?>
                <?php if ($model->enquiry): ?>
                    &bull; Converted from Enquiry <?= Html::a(Html::encode($model->enquiry->enquiry_no), ['/admission/enquiry/view', 'id' => $model->enquiry->id]) ?>
                <?php endif; ?>
            </p>
        </div>

        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back', ['index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-pen me-1" aria-hidden="true"></i> Edit', ['update', 'id' => $model->id], ['class' => 'btn btn-ghost']) ?>
            <?php if ($model->stu_master_id): ?>
                <?= Html::a('<i class="fa-solid fa-user-graduate me-1" aria-hidden="true"></i> View Enrolled Student', ['/student/stu-master/view', 'id' => $model->stu_master_id], ['class' => 'btn btn-primary']) ?>
            <?php else: ?>
                <?php if ($model->status === AdmissionApplication::STATUS_PENDING): ?>
                    <?= Html::a('<i class="fa-solid fa-ban me-1" aria-hidden="true"></i> Reject', ['set-status', 'id' => $model->id, 'status' => AdmissionApplication::STATUS_REJECTED], [
                        'class' => 'btn btn-ghost text-danger',
                        'data' => ['method' => 'post', 'confirm' => 'Reject this admission application?'],
                    ]) ?>
                    <?= Html::a('<i class="fa-solid fa-check me-1" aria-hidden="true"></i> Mark Approved', ['set-status', 'id' => $model->id, 'status' => AdmissionApplication::STATUS_APPROVED], [
                        'class' => 'btn btn-ghost',
                        'data' => ['method' => 'post'],
                    ]) ?>
                <?php endif; ?>
                <?= Html::a('<i class="fa-solid fa-user-plus me-1" aria-hidden="true"></i> Approve &amp; Enroll Student', ['enroll', 'id' => $model->id], [
                    'class' => 'btn btn-primary',
                    'data' => [
                        'method' => 'post',
                        'confirm' => 'Enroll this applicant into the Student module and create their student record?',
                    ],
                ]) ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($model->student): ?>
        <div class="fx-banner-ok">
            <div>
                <i class="fa-solid fa-circle-check me-2" aria-hidden="true"></i>
                <strong>Enrolled in Student Module!</strong>
                <?php if ($model->student->info && $model->student->info->stu_unique_id): ?>
                    Registration No: <span class="fx-pill fx-tone-neutral fx-mono ms-1" style="background:#fff;"><?= Html::encode($model->student->info->stu_unique_id) ?></span>
                <?php endif; ?>
            </div>
            <?= Html::a('Open Student Profile <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>', ['/student/stu-master/view', 'id' => $model->stu_master_id], ['class' => 'btn btn-sm btn-ghost']) ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="fx-card h-100">
                <div class="fx-card-head">
                    <h2><i class="fa-solid fa-id-card me-2" style="color:var(--fx-brand)" aria-hidden="true"></i>Personal &amp; Contact</h2>
                </div>
                <div class="fx-card-body">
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
            <div class="fx-card h-100">
                <div class="fx-card-head">
                    <h2><i class="fa-solid fa-graduation-cap me-2" style="color:var(--fx-brand)" aria-hidden="true"></i>Academic Placement</h2>
                </div>
                <div class="fx-card-body">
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
            <div class="fx-card">
                <div class="fx-card-head">
                    <h2><i class="fa-solid fa-users me-2" style="color:var(--fx-brand)" aria-hidden="true"></i>Family &amp; Address</h2>
                </div>
                <div class="fx-card-body">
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
