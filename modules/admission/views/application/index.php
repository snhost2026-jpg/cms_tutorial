<?php

use app\modules\admission\models\AdmissionApplication;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\admission\models\AdmissionApplicationSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $lists array */
/* @var $counts array */

$this->title = 'Admission Applications';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admission-application-index">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="fa-solid fa-user-check text-primary me-2"></i><?= Html::encode($this->title) ?>
            </h3>
            <p class="text-muted small mb-0">Review admission forms, approve candidates, and enroll students directly into the Student module.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <?= Html::a('<i class="fa-solid fa-inbox me-1"></i> Enquiries', ['/admission/enquiry/index'], ['class' => 'btn btn-outline-secondary']) ?>
            <?= Html::a('<i class="fa-solid fa-up-right-from-square me-1"></i> Public Enquiry Page', ['/admission/enquiry/public'], ['class' => 'btn btn-outline-primary', 'target' => '_blank']) ?>
            <?= Html::a('<i class="fa-solid fa-plus me-1"></i> New Admission', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <!-- KPI Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-3">
                <div class="text-muted small">Total Applications</div>
                <div class="fs-4 fw-bold text-dark mt-1"><?= $counts['total'] ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-3">
                <div class="text-muted small">Pending Review</div>
                <div class="fs-4 fw-bold text-warning mt-1"><?= $counts['pending'] ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-3">
                <div class="text-muted small">Approved</div>
                <div class="fs-4 fw-bold text-info mt-1"><?= $counts['approved'] ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-3">
                <div class="text-muted small">Enrolled Students</div>
                <div class="fs-4 fw-bold text-success mt-1"><?= $counts['enrolled'] ?></div>
            </div></div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="get" action="<?= Url::to(['index']) ?>" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Search</label>
                    <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Application no, name, phone, email...']) ?>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Course</label>
                    <?= Html::activeDropDownList($searchModel, 'course_id', $lists['course'], ['prompt' => 'All Courses', 'class' => 'form-select form-select-sm']) ?>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Batch</label>
                    <?= Html::activeDropDownList($searchModel, 'batch_id', $lists['batch'], ['prompt' => 'All Batches', 'class' => 'form-select form-select-sm']) ?>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Status</label>
                    <?= Html::activeDropDownList($searchModel, 'status', AdmissionApplication::statusOptions(), ['prompt' => 'All Statuses', 'class' => 'form-select form-select-sm']) ?>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                    <a href="<?= Url::to(['index']) ?>" class="btn btn-sm btn-outline-secondary" title="Reset"><i class="fa-solid fa-rotate-left"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Applications Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover align-middle mb-0'],
                'headerRowOptions' => ['class' => 'table-light text-uppercase small text-muted border-bottom'],
                'layout' => "{items}\n<div class='p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2'>{summary}{pager}</div>",
                'emptyText' => '<div class="text-center py-5 text-muted"><i class="fa-solid fa-folder-open fa-2x mb-2 d-block"></i>No admission applications yet. Click <strong>New Admission</strong> or convert an enquiry.</div>',
                'columns' => [
                    [
                        'attribute' => 'application_no',
                        'format' => 'raw',
                        'headerOptions' => ['style' => 'width: 145px;'],
                        'value' => function (AdmissionApplication $m) {
                            return Html::a('<span class="badge bg-light text-dark border font-monospace">' . Html::encode($m->application_no ?: ('#' . $m->id)) . '</span>', ['view', 'id' => $m->id]);
                        },
                    ],
                    [
                        'label' => 'Applicant',
                        'format' => 'raw',
                        'value' => function (AdmissionApplication $m) {
                            return '<div class="fw-semibold text-dark">' . Html::encode($m->getFullName()) . '</div>'
                                . '<small class="text-muted">' . Html::encode($m->phone) . ($m->email ? ' • ' . Html::encode($m->email) : '') . '</small>';
                        },
                    ],
                    [
                        'label' => 'Class Placement',
                        'format' => 'raw',
                        'value' => function (AdmissionApplication $m) {
                            $parts = [];
                            if ($m->course) $parts[] = $m->course->name;
                            if ($m->batch) $parts[] = $m->batch->name;
                            if ($m->section) $parts[] = 'Sec ' . $m->section->name;
                            return $parts ? Html::encode(implode(' • ', $parts)) : '<span class="text-muted">Not assigned</span>';
                        },
                    ],
                    [
                        'attribute' => 'admission_date',
                        'value' => function (AdmissionApplication $m) {
                            return $m->admission_date ? Yii::$app->formatter->asDate($m->admission_date) : '—';
                        },
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function (AdmissionApplication $m) {
                            $label = AdmissionApplication::statusOptions()[$m->status] ?? ucfirst($m->status);
                            $html = '<span class="badge ' . $m->getStatusBadgeClass() . ' px-2 py-1">' . Html::encode($label) . '</span>';
                            if ($m->student && $m->student->info && $m->student->info->stu_unique_id) {
                                $html .= '<div class="small text-muted font-monospace mt-1">' . Html::encode($m->student->info->stu_unique_id) . '</div>';
                            }
                            return $html;
                        },
                    ],
                    [
                        'label' => 'Actions',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'text-end px-3', 'style' => 'width: 170px;'],
                        'contentOptions' => ['class' => 'text-end px-3'],
                        'value' => function (AdmissionApplication $m) {
                            $btns = Html::a('<i class="fa-solid fa-eye"></i>', ['view', 'id' => $m->id], ['class' => 'btn btn-sm btn-outline-secondary me-1', 'title' => 'View']);
                            $btns .= Html::a('<i class="fa-solid fa-pen"></i>', ['update', 'id' => $m->id], ['class' => 'btn btn-sm btn-outline-primary me-1', 'title' => 'Edit']);
                            $btns .= Html::a('<i class="fa-solid fa-trash"></i>', ['delete', 'id' => $m->id], [
                                'class' => 'btn btn-sm btn-outline-danger',
                                'title' => 'Delete',
                                'data' => ['method' => 'post', 'confirm' => 'Delete this admission application?'],
                            ]);
                            return $btns;
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
