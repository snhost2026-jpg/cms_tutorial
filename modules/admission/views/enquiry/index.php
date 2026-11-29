<?php

use app\modules\admission\models\AdmissionEnquiry;
use yii\grid\GridView;
use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\admission\models\AdmissionEnquirySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $lists array */
/* @var $counts array */

$this->title = 'Admission Enquiries';
$this->params['breadcrumbs'][] = ['label' => 'Admissions', 'url' => ['/admission/application/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admission-enquiry-index">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="fa-solid fa-inbox text-primary me-2"></i><?= Html::encode($this->title) ?>
            </h3>
            <p class="text-muted small mb-0">Track public &amp; walk-in admission enquiries, log follow-ups, and convert leads into applications.</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <?= Html::a('<i class="fa-solid fa-up-right-from-square me-1"></i> Public Form', ['public'], ['class' => 'btn btn-outline-secondary', 'target' => '_blank']) ?>
            <?= Html::a('<i class="fa-solid fa-folder-open me-1"></i> Applications', ['/admission/application/index'], ['class' => 'btn btn-outline-primary']) ?>
            <?= Html::a('<i class="fa-solid fa-plus me-1"></i> Add Enquiry', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <!-- KPI Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-3">
                <div class="text-muted small">Total Enquiries</div>
                <div class="fs-4 fw-bold text-dark mt-1"><?= $counts['total'] ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-3">
                <div class="text-muted small">New Leads</div>
                <div class="fs-4 fw-bold text-primary mt-1"><?= $counts['new'] ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-3">
                <div class="text-muted small">Contacted</div>
                <div class="fs-4 fw-bold text-warning mt-1"><?= $counts['contacted'] ?></div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4"><div class="card-body p-3">
                <div class="text-muted small">Converted</div>
                <div class="fs-4 fw-bold text-success mt-1"><?= $counts['converted'] ?></div>
            </div></div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="get" action="<?= Url::to(['index']) ?>" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-muted mb-1">Search</label>
                    <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Enquiry no, name, phone, email...']) ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Course</label>
                    <?= Html::activeDropDownList($searchModel, 'course_id', $lists['course'], ['prompt' => 'All Courses', 'class' => 'form-select form-select-sm']) ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Status</label>
                    <?= Html::activeDropDownList($searchModel, 'status', AdmissionEnquiry::statusOptions(), ['prompt' => 'All Statuses', 'class' => 'form-select form-select-sm']) ?>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i class="fa-solid fa-filter me-1"></i> Filter</button>
                    <a href="<?= Url::to(['index']) ?>" class="btn btn-sm btn-outline-secondary" title="Reset"><i class="fa-solid fa-rotate-left"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Enquiries Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table table-hover align-middle mb-0'],
                'headerRowOptions' => ['class' => 'table-light text-uppercase small text-muted border-bottom'],
                'layout' => "{items}\n<div class='p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2'>{summary}{pager}</div>",
                'emptyText' => '<div class="text-center py-5 text-muted"><i class="fa-solid fa-inbox fa-2x mb-2 d-block"></i>No enquiries found yet.</div>',
                'columns' => [
                    [
                        'attribute' => 'enquiry_no',
                        'format' => 'raw',
                        'headerOptions' => ['style' => 'width: 140px;'],
                        'value' => function (AdmissionEnquiry $m) {
                            return Html::a('<span class="badge bg-light text-dark border font-monospace">' . Html::encode($m->enquiry_no ?: ('#' . $m->id)) . '</span>', ['view', 'id' => $m->id]);
                        },
                    ],
                    [
                        'attribute' => 'student_name',
                        'label' => 'Applicant',
                        'format' => 'raw',
                        'value' => function (AdmissionEnquiry $m) {
                            $sub = $m->guardian_name ? ('Guardian: ' . Html::encode($m->guardian_name)) : '';
                            return '<div class="fw-semibold text-dark">' . Html::encode($m->student_name) . '</div>'
                                . ($sub ? '<small class="text-muted">' . $sub . '</small>' : '');
                        },
                    ],
                    [
                        'attribute' => 'phone',
                        'label' => 'Contact',
                        'format' => 'raw',
                        'value' => function (AdmissionEnquiry $m) {
                            return '<div><i class="fa-solid fa-phone text-muted me-1 small"></i>' . Html::encode($m->phone) . '</div>'
                                . ($m->email ? '<small class="text-muted">' . Html::encode($m->email) . '</small>' : '');
                        },
                    ],
                    [
                        'attribute' => 'course_id',
                        'label' => 'Course',
                        'value' => function (AdmissionEnquiry $m) {
                            return $m->course ? $m->course->name : '—';
                        },
                    ],
                    [
                        'attribute' => 'follow_up_date',
                        'value' => function (AdmissionEnquiry $m) {
                            return $m->follow_up_date ? Yii::$app->formatter->asDate($m->follow_up_date) : '—';
                        },
                    ],
                    [
                        'attribute' => 'status',
                        'format' => 'raw',
                        'value' => function (AdmissionEnquiry $m) {
                            $label = AdmissionEnquiry::statusOptions()[$m->status] ?? ucfirst($m->status);
                            return '<span class="badge ' . $m->getStatusBadgeClass() . ' px-2 py-1">' . Html::encode($label) . '</span>';
                        },
                    ],
                    [
                        'label' => 'Actions',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'text-end px-3', 'style' => 'width: 170px;'],
                        'contentOptions' => ['class' => 'text-end px-3'],
                        'value' => function (AdmissionEnquiry $m) {
                            $btns = Html::a('<i class="fa-solid fa-eye"></i>', ['view', 'id' => $m->id], [
                                'class' => 'btn btn-sm btn-outline-primary me-1',
                                'title' => 'View & Follow-up',
                            ]);
                            if ($m->status !== AdmissionEnquiry::STATUS_CONVERTED) {
                                $btns .= Html::a('<i class="fa-solid fa-file-circle-plus"></i>', ['/admission/application/create', 'enquiry_id' => $m->id], [
                                    'class' => 'btn btn-sm btn-outline-success me-1',
                                    'title' => 'Convert to Admission',
                                ]);
                            }
                            $btns .= Html::a('<i class="fa-solid fa-trash"></i>', ['delete', 'id' => $m->id], [
                                'class' => 'btn btn-sm btn-outline-danger',
                                'title' => 'Delete',
                                'data' => ['method' => 'post', 'confirm' => 'Delete this enquiry?'],
                            ]);
                            return $btns;
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
