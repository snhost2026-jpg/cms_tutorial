<?php

use app\modules\employee\models\Employee;
use app\modules\employee\models\EmployeeInfo;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var Employee $model */
/** @var array $assignedClasses */
/** @var bool $showAcademicTab */

$info = $model->info;
$assignedClasses = $assignedClasses ?? [];
$showAcademicTab = $showAcademicTab ?? true;

$fullName = $info ? $info->fullName : ('Employee #' . $model->emp_master_id);
$initials = strtoupper(substr(trim($fullName), 0, 1) ?: 'E');
$typeLabel = ($info && $info->employee_type)
    ? (EmployeeInfo::getTypeOptions()[$info->employee_type] ?? ucfirst(str_replace('_', ' ', $info->employee_type)))
    : '-';
$statusLabel = Employee::getStatusOptions()[$model->is_status] ?? '-';
$isActive = (int) $model->is_status === Employee::STATUS_ACTIVE;

$val = static function ($v): string {
    return ($v !== null && $v !== '') ? Html::encode((string) $v) : '<span class="text-muted">—</span>';
};
?>

<div class="row g-4">
    <!-- Left Summary Card -->
    <div class="col-lg-4 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4 text-center border-bottom bg-light bg-opacity-50">
                <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle text-white fw-bold shadow-sm"
                     style="width: 96px; height: 96px; font-size: 36px; background: linear-gradient(135deg, #0d6efd 0%, #1e40af 100%);">
                    <?= Html::encode($initials) ?>
                </div>
                <h5 class="fw-bold text-dark mb-1"><?= Html::encode($fullName) ?></h5>
                <div class="text-muted small mb-2">
                    <?= Html::encode($info && $info->designation ? $info->designation : $typeLabel) ?>
                </div>
                <span class="badge <?= $isActive ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border' ?> px-3 py-1 rounded-pill">
                    <?= Html::encode($statusLabel) ?>
                </span>
            </div>

            <div class="card-body p-0">
                <table class="table table-sm table-striped align-middle mb-0 small">
                    <tbody>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold" style="width: 44%;">Employee ID</th>
                            <td class="pe-3 py-2 font-monospace fw-semibold"><?= $val($info ? $info->employee_code : ('#' . $model->emp_master_id)) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Department</th>
                            <td class="pe-3 py-2"><?= $val($info ? $info->department : null) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Designation</th>
                            <td class="pe-3 py-2"><?= $val($info ? $info->designation : null) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Category</th>
                            <td class="pe-3 py-2"><?= Html::encode($typeLabel) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Mobile No</th>
                            <td class="pe-3 py-2"><?= $val($info ? $info->emp_mobile_no : null) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Email ID</th>
                            <td class="pe-3 py-2 text-break"><?= $val($info ? $info->emp_email_id : null) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Joined</th>
                            <td class="pe-3 py-2"><?= ($info && $info->emp_joining_date) ? Yii::$app->formatter->asDate($info->emp_joining_date) : '<span class="text-muted">—</span>' ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Tabbed Details Panel -->
    <div class="col-lg-8 col-xl-9">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <?php if ($info === null): ?>
                <div class="card-body p-5 text-center text-muted">
                    Employee detailed information has not been filled out yet.
                </div>
            <?php else: ?>
                <div class="card-header bg-white border-bottom pt-3 px-4 pb-0">
                    <ul class="nav nav-tabs card-header-tabs flex-nowrap overflow-auto" id="empProfileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-semibold text-nowrap" id="tab-personal-btn" data-bs-toggle="tab" data-bs-target="#tab-personal" type="button" role="tab">
                                <i class="fa-solid fa-user me-1 text-primary"></i> Personal &amp; Identity
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold text-nowrap" id="tab-employment-btn" data-bs-toggle="tab" data-bs-target="#tab-employment" type="button" role="tab">
                                <i class="fa-solid fa-briefcase me-1 text-success"></i> Employment &amp; Role
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold text-nowrap" id="tab-contact-btn" data-bs-toggle="tab" data-bs-target="#tab-contact" type="button" role="tab">
                                <i class="fa-solid fa-location-dot me-1 text-info"></i> Contact &amp; Address
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold text-nowrap" id="tab-family-btn" data-bs-toggle="tab" data-bs-target="#tab-family" type="button" role="tab">
                                <i class="fa-solid fa-users me-1 text-warning"></i> Family &amp; Guardians
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold text-nowrap" id="tab-safety-btn" data-bs-toggle="tab" data-bs-target="#tab-safety" type="button" role="tab">
                                <i class="fa-solid fa-shield-heart me-1 text-danger"></i> Emergency<?= $showAcademicTab ? ' & Teaching' : '' ?>
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-4">
                    <div class="tab-content" id="empProfileTabsContent">
                        <!-- TAB 1: Personal & Identity -->
                        <div class="tab-pane fade show active" id="tab-personal" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="fw-bold mb-0">Personal &amp; Identity Information</h5>
                                    <small class="text-muted">Core identity, demographic, and government ID records.</small>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0 small">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light text-muted w-25">Title</th>
                                            <td class="w-25"><?= $val($info->emp_title) ?></td>
                                            <th class="bg-light text-muted w-25">Full Name</th>
                                            <td class="w-25 fw-semibold"><?= Html::encode($fullName) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">First Name</th>
                                            <td><?= $val($info->emp_first_name) ?></td>
                                            <th class="bg-light text-muted">Middle Name</th>
                                            <td><?= $val($info->emp_middle_name) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Last Name</th>
                                            <td><?= $val($info->emp_last_name) ?></td>
                                            <th class="bg-light text-muted">Gender</th>
                                            <td><?= $val($info->emp_gender) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Date of Birth</th>
                                            <td><?= $info->emp_dob ? Yii::$app->formatter->asDate($info->emp_dob) : '<span class="text-muted">—</span>' ?></td>
                                            <th class="bg-light text-muted">Birth Place</th>
                                            <td><?= $val($info->emp_birthplace) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Religion</th>
                                            <td><?= $val($info->emp_religion) ?></td>
                                            <th class="bg-light text-muted">Aadhaar Number</th>
                                            <td class="font-monospace"><?= $val($info->emp_aadhaar) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB 2: Employment & Role -->
                        <div class="tab-pane fade" id="tab-employment" role="tabpanel">
                            <div class="mb-3">
                                <h5 class="fw-bold mb-0">Employment &amp; Career Details</h5>
                                <small class="text-muted">Official designation, department placement, and previous employment history.</small>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0 small">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light text-muted w-25">Employee Code</th>
                                            <td class="w-25 font-monospace fw-semibold"><?= $val($info->employee_code) ?></td>
                                            <th class="bg-light text-muted w-25">Application No.</th>
                                            <td class="w-25 font-monospace"><?= $val($info->emp_application_no) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Classification</th>
                                            <td><?= Html::encode($typeLabel) ?></td>
                                            <th class="bg-light text-muted">Status</th>
                                            <td><span class="badge <?= $isActive ? 'bg-success' : 'bg-secondary' ?>"><?= Html::encode($statusLabel) ?></span></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Department</th>
                                            <td><?= $val($info->department) ?></td>
                                            <th class="bg-light text-muted">Designation</th>
                                            <td><?= $val($info->designation) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Joining Date</th>
                                            <td><?= $info->emp_joining_date ? Yii::$app->formatter->asDate($info->emp_joining_date) : '<span class="text-muted">—</span>' ?></td>
                                            <th class="bg-light text-muted">Master Record ID</th>
                                            <td class="font-monospace">#<?= (int) $model->emp_master_id ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Previous Employer</th>
                                            <td><?= $val($info->previous_employer_name) ?></td>
                                            <th class="bg-light text-muted">Previous Designation</th>
                                            <td><?= $val($info->previous_designation) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Record Created</th>
                                            <td><?= $model->created_at ? Yii::$app->formatter->asDatetime($model->created_at) : '<span class="text-muted">—</span>' ?></td>
                                            <th class="bg-light text-muted">Last Updated</th>
                                            <td><?= $model->updated_at ? Yii::$app->formatter->asDatetime($model->updated_at) : '<span class="text-muted">—</span>' ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB 3: Contact & Address -->
                        <div class="tab-pane fade" id="tab-contact" role="tabpanel">
                            <div class="mb-3">
                                <h5 class="fw-bold mb-0">Contact &amp; Residential Address</h5>
                                <small class="text-muted">Official communication channels and current residential details.</small>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0 small">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light text-muted w-25">Mobile Number</th>
                                            <td class="w-25"><?= $val($info->emp_mobile_no) ?></td>
                                            <th class="bg-light text-muted w-25">WhatsApp Number</th>
                                            <td class="w-25"><?= $val($info->emp_whatsapp_no) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Email Address</th>
                                            <td colspan="3"><?= $val($info->emp_email_id) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Address Line</th>
                                            <td colspan="3"><?= $val($info->address_line) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">City</th>
                                            <td><?= $val($info->city) ?></td>
                                            <th class="bg-light text-muted">State</th>
                                            <td><?= $val($info->state) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Pincode</th>
                                            <td colspan="3" class="font-monospace"><?= $val($info->pincode) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB 4: Family & Guardians -->
                        <div class="tab-pane fade" id="tab-family" role="tabpanel">
                            <div class="mb-3">
                                <h5 class="fw-bold mb-0">Family &amp; Guardian Records</h5>
                                <small class="text-muted">Parents and local guardian contact information.</small>
                            </div>

                            <h6 class="fw-bold text-primary small text-uppercase mb-2">Father's Details</h6>
                            <div class="table-responsive mb-3">
                                <table class="table table-bordered align-middle mb-0 small">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light text-muted w-25">Name</th>
                                            <td class="w-25"><?= $val($info->emp_father_name) ?></td>
                                            <th class="bg-light text-muted w-25">Occupation</th>
                                            <td class="w-25"><?= $val($info->emp_father_occupation) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Mobile</th>
                                            <td><?= $val($info->emp_father_mobile) ?></td>
                                            <th class="bg-light text-muted">WhatsApp</th>
                                            <td><?= $val($info->emp_father_whatsapp) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Email</th>
                                            <td colspan="3"><?= $val($info->emp_father_email) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="fw-bold text-primary small text-uppercase mb-2">Mother's Details</h6>
                            <div class="table-responsive mb-3">
                                <table class="table table-bordered align-middle mb-0 small">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light text-muted w-25">Name</th>
                                            <td class="w-25"><?= $val($info->emp_mother_name) ?></td>
                                            <th class="bg-light text-muted w-25">Occupation</th>
                                            <td class="w-25"><?= $val($info->emp_mother_occupation) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Mobile</th>
                                            <td><?= $val($info->emp_mother_mobile) ?></td>
                                            <th class="bg-light text-muted">WhatsApp</th>
                                            <td><?= $val($info->emp_mother_whatsapp) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Email</th>
                                            <td colspan="3"><?= $val($info->emp_mother_email) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="fw-bold text-primary small text-uppercase mb-2">Guardian Details</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle mb-0 small">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light text-muted w-25">Guardian Name</th>
                                            <td class="w-25"><?= $val($info->emp_guardian_name) ?></td>
                                            <th class="bg-light text-muted w-25">Relation</th>
                                            <td class="w-25"><?= $val($info->emp_guardian_relation) ?></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light text-muted">Guardian Mobile</th>
                                            <td colspan="3"><?= $val($info->emp_guardian_mobile) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB 5: Emergency & Teaching -->
                        <div class="tab-pane fade" id="tab-safety" role="tabpanel">
                            <div class="mb-3">
                                <h5 class="fw-bold mb-0">Emergency Contact<?= $showAcademicTab ? ' & Teaching Assignments' : '' ?></h5>
                                <small class="text-muted">Urgent contact person and current academic responsibilities.</small>
                            </div>

                            <div class="table-responsive mb-4">
                                <table class="table table-bordered align-middle mb-0 small">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light text-muted w-25">Emergency Contact Name</th>
                                            <td class="w-25 fw-semibold"><?= $val($info->emergency_contact_name) ?></td>
                                            <th class="bg-light text-muted w-25">Emergency Phone</th>
                                            <td class="w-25 fw-semibold text-danger"><?= $val($info->emergency_contact_phone) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <?php if ($showAcademicTab): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold text-primary small text-uppercase mb-0">Assigned Subjects &amp; Batches</h6>
                                    <a href="<?= Url::to(['/timetable/timetable/index', 'employee_id' => $model->emp_master_id]) ?>" class="btn btn-sm btn-outline-primary py-0 px-2">
                                        <i class="fa-solid fa-calendar-days me-1"></i> View Timetable
                                    </a>
                                </div>
                                <?php if (empty($assignedClasses)): ?>
                                    <div class="p-3 bg-light rounded-3 border text-muted small">
                                        No subject assignments linked to this employee yet.
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered align-middle mb-0 small">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Subject</th>
                                                    <th>Course</th>
                                                    <th>Batch / Section</th>
                                                    <th class="text-center">Active Students</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($assignedClasses as $item): ?>
                                                    <?php $asgn = $item['assignment']; $sub = $item['subject']; ?>
                                                    <tr>
                                                        <td class="fw-semibold">
                                                            <?= Html::encode($sub ? $sub->name : $asgn->subject_code) ?>
                                                            <span class="text-muted font-monospace ms-1">(<?= Html::encode($asgn->subject_code) ?>)</span>
                                                        </td>
                                                        <td><?= Html::encode($asgn->course ? $asgn->course->name : '-') ?></td>
                                                        <td>
                                                            <?= Html::encode($asgn->batch ? $asgn->batch->name : '-') ?>
                                                            <?= $asgn->section ? (' / ' . Html::encode($asgn->section->name)) : '' ?>
                                                        </td>
                                                        <td class="text-center"><span class="badge bg-light text-dark border"><?= (int) $item['studentCount'] ?></span></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
