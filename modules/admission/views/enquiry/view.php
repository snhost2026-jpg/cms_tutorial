<?php

use app\modules\admission\models\AdmissionEnquiry;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\admission\models\AdmissionEnquiry */

$this->title = 'Enquiry: ' . ($model->enquiry_no ?: ('#' . $model->id));
$this->params['breadcrumbs'][] = ['label' => 'Admissions', 'url' => ['/admission/application/index']];
$this->params['breadcrumbs'][] = ['label' => 'Enquiries', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->enquiry_no ?: ('#' . $model->id);
?>
<div class="admission-enquiry-view">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                <h3 class="fw-bold text-dark mb-0"><?= Html::encode($model->student_name) ?></h3>
                <span class="badge bg-light text-dark border font-monospace"><?= Html::encode($model->enquiry_no ?: ('#' . $model->id)) ?></span>
                <span class="badge <?= $model->getStatusBadgeClass() ?> px-2 py-1">
                    <?= Html::encode(AdmissionEnquiry::statusOptions()[$model->status] ?? ucfirst($model->status)) ?>
                </span>
            </div>
            <p class="text-muted small mb-0">Submitted on <?= $model->created_at ? Yii::$app->formatter->asDatetime($model->created_at) : '—' ?></p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <?php if (!empty($model->applications)): ?>
                <?php $app = $model->applications[0]; ?>
                <?= Html::a('<i class="fa-solid fa-folder-open me-1"></i> View Application (' . Html::encode($app->application_no) . ')', ['/admission/application/view', 'id' => $app->id], ['class' => 'btn btn-success']) ?>
            <?php else: ?>
                <?= Html::a('<i class="fa-solid fa-file-circle-plus me-1"></i> Convert to Admission', ['/admission/application/create', 'enquiry_id' => $model->id], ['class' => 'btn btn-success']) ?>
            <?php endif; ?>
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1"></i> Back', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        </div>
    </div>

    <div class="row g-4">
        <!-- Enquiry Details -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-user text-primary me-2"></i>Enquiry Details</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6"><span class="text-muted small d-block">Student Name</span><strong><?= Html::encode($model->student_name) ?></strong></div>
                        <div class="col-md-6"><span class="text-muted small d-block">Phone / Mobile</span><strong><?= Html::encode($model->phone) ?></strong></div>
                        <div class="col-md-6"><span class="text-muted small d-block">Email</span><strong><?= $model->email ? Html::encode($model->email) : '—' ?></strong></div>
                        <div class="col-md-6"><span class="text-muted small d-block">Guardian Name</span><strong><?= $model->guardian_name ? Html::encode($model->guardian_name) : '—' ?></strong></div>
                        <div class="col-md-6"><span class="text-muted small d-block">Course Interested In</span><strong><?= $model->course ? Html::encode($model->course->name) : 'Not specified' ?></strong></div>
                        <div class="col-md-6"><span class="text-muted small d-block">Previous School</span><strong><?= $model->previous_school ? Html::encode($model->previous_school) : '—' ?></strong></div>
                        <div class="col-12">
                            <span class="text-muted small d-block mb-1">Visitor Message / Query</span>
                            <div class="p-3 bg-light rounded-3 border small">
                                <?= $model->message ? nl2br(Html::encode($model->message)) : '<span class="text-muted">No message provided.</span>' ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Follow-up Panel -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h5 class="fw-bold mb-0"><i class="fa-solid fa-phone-volume text-warning me-2"></i>Follow-up &amp; Status</h5>
                </div>
                <div class="card-body p-4">
                    <?php $form = ActiveForm::begin(); ?>
                    <?= $form->field($model, 'status')->dropDownList(AdmissionEnquiry::statusOptions(), ['class' => 'form-select mb-3']) ?>
                    <?= $form->field($model, 'follow_up_date')->input('date', ['class' => 'form-control mb-3']) ?>
                    <?= $form->field($model, 'staff_remarks')->textarea(['rows' => 4, 'class' => 'form-control mb-3', 'placeholder' => 'Call notes, parent feedback, next step...']) ?>
                    <div class="d-grid">
                        <?= Html::submitButton('<i class="fa-solid fa-floppy-disk me-1"></i> Update Follow-up', ['class' => 'btn btn-primary']) ?>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
