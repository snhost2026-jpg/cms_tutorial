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

<style>
.fx-prof {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface: #ffffff;
    --fx-surface-soft: #f8f7fc;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;
    --fx-ok-soft: #e6f7ef;
    --fx-ok-ink: #046c4e;
    --fx-bad-ink: #9f1239;
    --fx-neutral-soft: #f3f2f8;
    --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx-prof *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx-prof-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 16px; box-shadow: var(--fx-shadow); overflow: hidden;
}
.fx-prof-hero {
    padding: 1.5rem 1.25rem; text-align: center;
    background: var(--fx-surface-soft); border-bottom: 1px solid var(--fx-line);
}
.fx-prof-av {
    width: 84px; height: 84px; border-radius: 999px; margin: 0 auto .85rem;
    background: var(--fx-brand); color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; font-weight: 700; box-shadow: var(--fx-shadow);
}
.fx-prof-name { font-size: 1.05rem; font-weight: 700; margin: 0 0 .2rem; color: var(--fx-ink); }
.fx-prof-role { font-size: .82rem; color: var(--fx-muted); margin-bottom: .6rem; }
.fx-prof-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .68rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600; border: 1px solid transparent;
}
.fx-prof-pill-ok      { background: var(--fx-ok-soft); color: var(--fx-ok-ink); border-color: var(--fx-ok); }
.fx-prof-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }

.fx-prof-kv { width: 100%; border-collapse: collapse; font-size: .82rem; }
.fx-prof-kv th {
    padding: .58rem 1rem; color: var(--fx-muted); font-weight: 600;
    border-bottom: 1px solid var(--fx-line); width: 42%; text-align: left;
}
.fx-prof-kv td {
    padding: .58rem 1rem; color: var(--fx-ink); border-bottom: 1px solid var(--fx-line);
}
.fx-prof-kv tr:last-child th,
.fx-prof-kv tr:last-child td { border-bottom: 0; }

.fx-prof .nav-tabs {
    border-bottom: 1px solid var(--fx-line);
    padding: .5rem 1.25rem 0; gap: .25rem;
}
.fx-prof .nav-tabs .nav-link {
    border: 0; border-bottom: 2px solid transparent; border-radius: 0;
    color: var(--fx-muted); font-size: .84rem; font-weight: 600;
    padding: .65rem .85rem; white-space: nowrap;
}
.fx-prof .nav-tabs .nav-link:hover { color: var(--fx-ink); }
.fx-prof .nav-tabs .nav-link.active {
    color: var(--fx-brand); border-bottom-color: var(--fx-brand); background: transparent;
}
.fx-prof-dl { width: 100%; border-collapse: separate; border-spacing: 0; font-size: .84rem; border: 1px solid var(--fx-line); border-radius: 12px; overflow: hidden; }
.fx-prof-dl th {
    background: var(--fx-surface-soft); color: var(--fx-muted); font-weight: 600;
    padding: .62rem .85rem; border-bottom: 1px solid var(--fx-line); width: 22%;
}
.fx-prof-dl td {
    padding: .62rem .85rem; border-bottom: 1px solid var(--fx-line); color: var(--fx-ink);
}
.fx-prof-dl tr:last-child th,
.fx-prof-dl tr:last-child td { border-bottom: 0; }
.fx-prof-sec { font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; color: var(--fx-brand); margin: 0 0 .5rem; }
.fx-prof .btn-ghost-sm {
    background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink);
    border-radius: 8px; font-size: .78rem; font-weight: 600; padding: .28rem .65rem;
    text-decoration: none; display: inline-flex; align-items: center; gap: .35rem;
}
.fx-prof .btn-ghost-sm:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }
.fx-prof-danger { color: var(--fx-bad-ink); font-weight: 600; }
.fx-prof-note {
    padding: .9rem 1rem; border-radius: 12px; border: 1px solid var(--fx-line);
    background: var(--fx-surface-soft); color: var(--fx-muted); font-size: .85rem;
}
</style>

<div class="fx-prof row g-4">
    <!-- Left Summary Card -->
    <div class="col-lg-4 col-xl-3">
        <div class="fx-prof-card h-100">
            <div class="fx-prof-hero">
                <div class="fx-prof-av" aria-hidden="true">
                    <?= Html::encode($initials) ?>
                </div>
                <h5 class="fx-prof-name"><?= Html::encode($fullName) ?></h5>
                <div class="fx-prof-role">
                    <?= Html::encode($info && $info->designation ? $info->designation : $typeLabel) ?>
                </div>
                <span class="fx-prof-pill <?= $isActive ? 'fx-prof-pill-ok' : 'fx-prof-pill-neutral' ?>">
                    <i class="fa-solid <?= $isActive ? 'fa-circle-check' : 'fa-circle-minus' ?>" aria-hidden="true"></i>
                    <?= Html::encode($statusLabel) ?>
                </span>
            </div>

            <table class="fx-prof-kv">
                <tbody>
                    <tr>
                        <th>Employee ID</th>
                        <td class="font-monospace fw-semibold"><?= $val($info ? $info->employee_code : ('#' . $model->emp_master_id)) ?></td>
                    </tr>
                    <tr>
                        <th>Department</th>
                        <td><?= $val($info ? $info->department : null) ?></td>
                    </tr>
                    <tr>
                        <th>Designation</th>
                        <td><?= $val($info ? $info->designation : null) ?></td>
                    </tr>
                    <tr>
                        <th>Category</th>
                        <td><?= Html::encode($typeLabel) ?></td>
                    </tr>
                    <tr>
                        <th>Mobile No</th>
                        <td><?= $val($info ? $info->emp_mobile_no : null) ?></td>
                    </tr>
                    <tr>
                        <th>Email ID</th>
                        <td class="text-break"><?= $val($info ? $info->emp_email_id : null) ?></td>
                    </tr>
                    <tr>
                        <th>Joined</th>
                        <td><?= ($info && $info->emp_joining_date) ? Yii::$app->formatter->asDate($info->emp_joining_date) : '<span class="text-muted">—</span>' ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Tabbed Details Panel -->
    <div class="col-lg-8 col-xl-9">
        <div class="fx-prof-card">
            <?php if ($info === null): ?>
                <div class="p-5 text-center text-muted">
                    Employee detailed information has not been filled out yet.
                </div>
            <?php else: ?>
                <ul class="nav nav-tabs flex-nowrap overflow-auto" id="empProfileTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-personal-btn" data-bs-toggle="tab" data-bs-target="#tab-personal" type="button" role="tab">
                            <i class="fa-solid fa-user me-1" aria-hidden="true"></i> Personal &amp; Identity
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-employment-btn" data-bs-toggle="tab" data-bs-target="#tab-employment" type="button" role="tab">
                            <i class="fa-solid fa-briefcase me-1" aria-hidden="true"></i> Employment &amp; Role
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-contact-btn" data-bs-toggle="tab" data-bs-target="#tab-contact" type="button" role="tab">
                            <i class="fa-solid fa-location-dot me-1" aria-hidden="true"></i> Contact &amp; Address
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-family-btn" data-bs-toggle="tab" data-bs-target="#tab-family" type="button" role="tab">
                            <i class="fa-solid fa-users me-1" aria-hidden="true"></i> Family &amp; Guardians
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-safety-btn" data-bs-toggle="tab" data-bs-target="#tab-safety" type="button" role="tab">
                            <i class="fa-solid fa-shield-heart me-1" aria-hidden="true"></i> Emergency<?= $showAcademicTab ? ' & Teaching' : '' ?>
                        </button>
                    </li>
                </ul>

                <div class="p-4">
                    <div class="tab-content" id="empProfileTabsContent">
                        <!-- TAB 1: Personal & Identity -->
                        <div class="tab-pane fade show active" id="tab-personal" role="tabpanel">
                            <div class="mb-3">
                                <h5 class="fw-bold mb-0">Personal &amp; Identity Information</h5>
                                <small class="text-muted">Core identity, demographic, and government ID records.</small>
                            </div>
                            <div class="table-responsive">
                                <table class="fx-prof-dl">
                                    <tbody>
                                        <tr>
                                            <th>Title</th>
                                            <td><?= $val($info->emp_title) ?></td>
                                            <th>Full Name</th>
                                            <td class="fw-semibold"><?= Html::encode($fullName) ?></td>
                                        </tr>
                                        <tr>
                                            <th>First Name</th>
                                            <td><?= $val($info->emp_first_name) ?></td>
                                            <th>Middle Name</th>
                                            <td><?= $val($info->emp_middle_name) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Last Name</th>
                                            <td><?= $val($info->emp_last_name) ?></td>
                                            <th>Gender</th>
                                            <td><?= $val($info->emp_gender) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Date of Birth</th>
                                            <td><?= $info->emp_dob ? Yii::$app->formatter->asDate($info->emp_dob) : '<span class="text-muted">—</span>' ?></td>
                                            <th>Birth Place</th>
                                            <td><?= $val($info->emp_birthplace) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Religion</th>
                                            <td><?= $val($info->emp_religion) ?></td>
                                            <th>Aadhaar Number</th>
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
                                <table class="fx-prof-dl">
                                    <tbody>
                                        <tr>
                                            <th>Employee Code</th>
                                            <td class="font-monospace fw-semibold"><?= $val($info->employee_code) ?></td>
                                            <th>Application No.</th>
                                            <td class="font-monospace"><?= $val($info->emp_application_no) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Classification</th>
                                            <td><?= Html::encode($typeLabel) ?></td>
                                            <th>Status</th>
                                            <td>
                                                <span class="fx-prof-pill <?= $isActive ? 'fx-prof-pill-ok' : 'fx-prof-pill-neutral' ?>">
                                                    <i class="fa-solid <?= $isActive ? 'fa-circle-check' : 'fa-circle-minus' ?>" aria-hidden="true"></i>
                                                    <?= Html::encode($statusLabel) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Department</th>
                                            <td><?= $val($info->department) ?></td>
                                            <th>Designation</th>
                                            <td><?= $val($info->designation) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Joining Date</th>
                                            <td><?= $info->emp_joining_date ? Yii::$app->formatter->asDate($info->emp_joining_date) : '<span class="text-muted">—</span>' ?></td>
                                            <th>Master Record ID</th>
                                            <td class="font-monospace">#<?= (int) $model->emp_master_id ?></td>
                                        </tr>
                                        <tr>
                                            <th>Previous Employer</th>
                                            <td><?= $val($info->previous_employer_name) ?></td>
                                            <th>Previous Designation</th>
                                            <td><?= $val($info->previous_designation) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Record Created</th>
                                            <td><?= $model->created_at ? Yii::$app->formatter->asDatetime($model->created_at) : '<span class="text-muted">—</span>' ?></td>
                                            <th>Last Updated</th>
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
                                <table class="fx-prof-dl">
                                    <tbody>
                                        <tr>
                                            <th>Mobile Number</th>
                                            <td><?= $val($info->emp_mobile_no) ?></td>
                                            <th>WhatsApp Number</th>
                                            <td><?= $val($info->emp_whatsapp_no) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Email Address</th>
                                            <td colspan="3"><?= $val($info->emp_email_id) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Address Line</th>
                                            <td colspan="3"><?= $val($info->address_line) ?></td>
                                        </tr>
                                        <tr>
                                            <th>City</th>
                                            <td><?= $val($info->city) ?></td>
                                            <th>State</th>
                                            <td><?= $val($info->state) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Pincode</th>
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

                            <h6 class="fx-prof-sec">Father's Details</h6>
                            <div class="table-responsive mb-3">
                                <table class="fx-prof-dl">
                                    <tbody>
                                        <tr>
                                            <th>Name</th>
                                            <td><?= $val($info->emp_father_name) ?></td>
                                            <th>Occupation</th>
                                            <td><?= $val($info->emp_father_occupation) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Mobile</th>
                                            <td><?= $val($info->emp_father_mobile) ?></td>
                                            <th>WhatsApp</th>
                                            <td><?= $val($info->emp_father_whatsapp) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td colspan="3"><?= $val($info->emp_father_email) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="fx-prof-sec">Mother's Details</h6>
                            <div class="table-responsive mb-3">
                                <table class="fx-prof-dl">
                                    <tbody>
                                        <tr>
                                            <th>Name</th>
                                            <td><?= $val($info->emp_mother_name) ?></td>
                                            <th>Occupation</th>
                                            <td><?= $val($info->emp_mother_occupation) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Mobile</th>
                                            <td><?= $val($info->emp_mother_mobile) ?></td>
                                            <th>WhatsApp</th>
                                            <td><?= $val($info->emp_mother_whatsapp) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Email</th>
                                            <td colspan="3"><?= $val($info->emp_mother_email) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <h6 class="fx-prof-sec">Guardian Details</h6>
                            <div class="table-responsive">
                                <table class="fx-prof-dl">
                                    <tbody>
                                        <tr>
                                            <th>Guardian Name</th>
                                            <td><?= $val($info->emp_guardian_name) ?></td>
                                            <th>Relation</th>
                                            <td><?= $val($info->emp_guardian_relation) ?></td>
                                        </tr>
                                        <tr>
                                            <th>Guardian Mobile</th>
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
                                <table class="fx-prof-dl">
                                    <tbody>
                                        <tr>
                                            <th>Emergency Contact Name</th>
                                            <td class="fw-semibold"><?= $val($info->emergency_contact_name) ?></td>
                                            <th>Emergency Phone</th>
                                            <td class="fx-prof-danger"><?= $val($info->emergency_contact_phone) ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <?php if ($showAcademicTab): ?>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fx-prof-sec mb-0">Assigned Subjects &amp; Batches</h6>
                                    <a href="<?= Url::to(['/timetable/timetable/index', 'employee_id' => $model->emp_master_id]) ?>" class="btn-ghost-sm">
                                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i> View Timetable
                                    </a>
                                </div>
                                <?php if (empty($assignedClasses)): ?>
                                    <div class="fx-prof-note">
                                        No subject assignments linked to this employee yet.
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="fx-prof-dl">
                                            <thead>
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
                                                        <td class="text-center">
                                                            <span class="fx-prof-pill fx-prof-pill-neutral"><?= (int) $item['studentCount'] ?></span>
                                                        </td>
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
