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

$stTone = $model->status === AdmissionEnquiry::STATUS_CONVERTED ? 'ok'
    : ($model->status === AdmissionEnquiry::STATUS_NEW ? 'info'
    : ($model->status === AdmissionEnquiry::STATUS_CONTACTED ? 'warn' : 'neutral'));
$stIcon = $model->status === AdmissionEnquiry::STATUS_CONVERTED ? 'fa-circle-check'
    : ($model->status === AdmissionEnquiry::STATUS_NEW ? 'fa-hourglass-half' : 'fa-phone-volume');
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
    --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-card-head { padding: .95rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
.fx-card-body { padding: 1.25rem; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .78rem; font-weight: 600; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-msg-box { padding: .85rem 1rem; border: 1px solid var(--fx-line); border-radius: 12px; background: var(--fx-surface-soft, #f8f7fc); font-size: .875rem; }
.fx .form-label { font-size: .82rem; font-weight: 600; color: var(--fx-ink); }
</style>

<div class="fx admission-enquiry-view">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Admissions · Enquiry Detail</div>
            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                <h1 class="fx-title mb-0"><?= Html::encode($model->student_name) ?></h1>
                <span class="fx-pill fx-tone-neutral fx-mono"><?= Html::encode($model->enquiry_no ?: ('#' . $model->id)) ?></span>
                <span class="fx-pill fx-tone-<?= $stTone ?>">
                    <i class="fa-solid <?= $stIcon ?>" aria-hidden="true"></i>
                    <?= Html::encode(AdmissionEnquiry::statusOptions()[$model->status] ?? ucfirst($model->status)) ?>
                </span>
            </div>
            <p class="fx-sub">Submitted on <?= $model->created_at ? Yii::$app->formatter->asDatetime($model->created_at) : '—' ?></p>
        </div>

        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back', ['index'], ['class' => 'btn btn-ghost']) ?>
            <?php if (!empty($model->applications)): ?>
                <?php $app = $model->applications[0]; ?>
                <?= Html::a('<i class="fa-solid fa-folder-open me-1" aria-hidden="true"></i> View Application (' . Html::encode($app->application_no) . ')', ['/admission/application/view', 'id' => $app->id], ['class' => 'btn btn-primary']) ?>
            <?php else: ?>
                <?= Html::a('<i class="fa-solid fa-file-circle-plus me-1" aria-hidden="true"></i> Convert to Admission', ['/admission/application/create', 'enquiry_id' => $model->id], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        <!-- Enquiry Details -->
        <div class="col-lg-7">
            <div class="fx-card h-100">
                <div class="fx-card-head">
                    <h2><i class="fa-solid fa-user me-2" style="color:var(--fx-brand)" aria-hidden="true"></i>Enquiry Details</h2>
                </div>
                <div class="fx-card-body">
                    <div class="row g-3">
                        <div class="col-md-6"><span class="text-muted small d-block">Student Name</span><strong><?= Html::encode($model->student_name) ?></strong></div>
                        <div class="col-md-6"><span class="text-muted small d-block">Phone / Mobile</span><strong><?= Html::encode($model->phone) ?></strong></div>
                        <div class="col-md-6"><span class="text-muted small d-block">Email</span><strong><?= $model->email ? Html::encode($model->email) : '—' ?></strong></div>
                        <div class="col-md-6"><span class="text-muted small d-block">Guardian Name</span><strong><?= $model->guardian_name ? Html::encode($model->guardian_name) : '—' ?></strong></div>
                        <div class="col-md-6"><span class="text-muted small d-block">Course Interested In</span><strong><?= $model->course ? Html::encode($model->course->name) : 'Not specified' ?></strong></div>
                        <div class="col-md-6"><span class="text-muted small d-block">Previous School</span><strong><?= $model->previous_school ? Html::encode($model->previous_school) : '—' ?></strong></div>
                        <div class="col-12">
                            <span class="text-muted small d-block mb-1">Visitor Message / Query</span>
                            <div class="fx-msg-box">
                                <?= $model->message ? nl2br(Html::encode($model->message)) : '<span class="text-muted">No message provided.</span>' ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Follow-up Panel -->
        <div class="col-lg-5">
            <div class="fx-card h-100">
                <div class="fx-card-head">
                    <h2><i class="fa-solid fa-phone-volume me-2" style="color:var(--fx-brand)" aria-hidden="true"></i>Follow-up &amp; Status</h2>
                </div>
                <div class="fx-card-body">
                    <?php $form = ActiveForm::begin(); ?>
                    <?= $form->field($model, 'status')->dropDownList(AdmissionEnquiry::statusOptions(), ['class' => 'form-select mb-3']) ?>
                    <?= $form->field($model, 'follow_up_date')->input('date', ['class' => 'form-control mb-3']) ?>
                    <?= $form->field($model, 'staff_remarks')->textarea(['rows' => 4, 'class' => 'form-control mb-3', 'placeholder' => 'Call notes, parent feedback, next step...']) ?>
                    <div class="d-grid">
                        <?= Html::submitButton('<i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i> Update Follow-up', ['class' => 'btn btn-primary']) ?>
                    </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
