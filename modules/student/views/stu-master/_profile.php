<?php

use app\modules\student\models\StuInfo;
use app\modules\student\models\StuMaster;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var StuMaster $master */
/** @var array $dashboard */

$info = $master->info ?: new StuInfo();
$course = $dashboard['course'] ?? null;
$batch = $dashboard['batch'] ?? null;
$section = $dashboard['section'] ?? null;
$att = $dashboard['attendance'] ?? ['total' => 0, 'present' => 0, 'absent' => 0, 'late' => 0, 'percentage' => 0, 'bySubject' => [], 'recent' => []];
$fees = $dashboard['fees'] ?? ['openDemands' => [], 'recentReceipts' => [], 'totals' => ['net_payable' => 0, 'net_paid' => 0, 'outstanding' => 0, 'overdue' => 0]];
$feeTotals = $fees['totals'];
$lastAttendanceDate = $dashboard['lastAttendanceDate'] ?? null;

$fullName = $info->fullName ?: ('Student #' . $master->stu_master_id);
$initials = strtoupper(substr(trim($fullName), 0, 1) ?: 'S');
$isActive = (int) $master->is_status === StuMaster::STATUS_ACTIVE;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
$val = static function ($v): string {
    return ($v !== null && $v !== '') ? Html::encode((string) $v) : '<span class="text-muted">—</span>';
};
?>

<div class="row g-4">
    <!-- Left Summary Card -->
    <div class="col-lg-4 col-xl-3">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="card-body p-4 text-center border-bottom bg-light bg-opacity-50">
                <?php if (!empty($info->Profile_image)): ?>
                    <img src="<?= Html::encode($info->Profile_image) ?>" alt="Student photo"
                         class="mx-auto mb-3 d-block shadow-sm"
                         style="width: 96px; height: 96px; border-radius: 50%; object-fit: cover; border: 3px solid #fff;">
                <?php else: ?>
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle text-white fw-bold shadow-sm"
                         style="width: 96px; height: 96px; font-size: 36px; background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                        <?= Html::encode($initials) ?>
                    </div>
                <?php endif; ?>

                <h5 class="fw-bold text-dark mb-1"><?= Html::encode($fullName) ?></h5>
                <div class="text-muted small mb-2">
                    <?= Html::encode($course ? $course->name : 'Unassigned Course') ?>
                </div>
                <span class="badge <?= $isActive ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border' ?> px-3 py-1 rounded-pill">
                    <?= Html::encode($master->statusLabel) ?>
                </span>
            </div>

            <?php if ($lastAttendanceDate): ?>
                <div class="px-3 py-2 bg-warning-subtle text-warning-emphasis text-center small border-bottom">
                    <div>Last Date of Class Attendance:</div>
                    <strong><?= Yii::$app->formatter->asDate($lastAttendanceDate) ?></strong>
                </div>
            <?php endif; ?>

            <div class="card-body p-0">
                <table class="table table-sm table-striped align-middle mb-0 small">
                    <tbody>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold" style="width: 44%;">Registration No</th>
                            <td class="pe-3 py-2 font-monospace fw-semibold"><?= $val($info->stu_unique_id) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Course</th>
                            <td class="pe-3 py-2"><?= $val($course ? $course->name : null) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Batch</th>
                            <td class="pe-3 py-2"><?= $val($batch ? $batch->name : null) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Section</th>
                            <td class="pe-3 py-2"><?= $val($section ? $section->name : null) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Email ID</th>
                            <td class="pe-3 py-2 text-break"><?= $val($info->stu_email_id) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Mobile No</th>
                            <td class="pe-3 py-2"><?= $val($info->stu_mobile_no) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">WhatsApp No</th>
                            <td class="pe-3 py-2"><?= $val($info->stu_whatsapp_no) ?></td>
                        </tr>
                        <tr>
                            <th class="ps-3 py-2 text-muted fw-semibold">Aadhaar No.</th>
                            <td class="pe-3 py-2 font-monospace"><?= $val($info->stu_aadhaar) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Tabbed Profile Details -->
    <div class="col-lg-8 col-xl-9">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-bottom pt-3 px-4 pb-0">
                <ul class="nav nav-tabs card-header-tabs flex-nowrap overflow-auto" id="stuProfileTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-semibold text-nowrap" data-bs-toggle="tab" data-bs-target="#stu-tab-personal" type="button" role="tab">
                            <i class="fa-solid fa-user me-1 text-primary"></i> Personal
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold text-nowrap" data-bs-toggle="tab" data-bs-target="#stu-tab-academic" type="button" role="tab">
                            <i class="fa-solid fa-graduation-cap me-1 text-success"></i> Academic
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold text-nowrap" data-bs-toggle="tab" data-bs-target="#stu-tab-guardians" type="button" role="tab">
                            <i class="fa-solid fa-users me-1 text-warning"></i> Guardians
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold text-nowrap" data-bs-toggle="tab" data-bs-target="#stu-tab-address" type="button" role="tab">
                            <i class="fa-solid fa-location-dot me-1 text-info"></i> Address &amp; Safety
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold text-nowrap" data-bs-toggle="tab" data-bs-target="#stu-tab-fees" type="button" role="tab">
                            <i class="fa-solid fa-indian-rupee-sign me-1 text-primary"></i> Fees
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold text-nowrap" data-bs-toggle="tab" data-bs-target="#stu-tab-attendance" type="button" role="tab">
                            <i class="fa-solid fa-clipboard-check me-1 text-success"></i> Attendance
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4">
                <div class="tab-content" id="stuProfileTabsContent">
                    <!-- TAB 1: Personal -->
                    <div class="tab-pane fade show active" id="stu-tab-personal" role="tabpanel">
                        <div class="mb-3">
                            <h5 class="fw-bold mb-0">Personal &amp; Identity Details</h5>
                            <small class="text-muted">Core personal profile, birth details, and identification numbers.</small>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0 small">
                                <tbody>
                                    <tr>
                                        <th class="bg-light text-muted w-25">Registration No.</th>
                                        <td class="w-25 font-monospace fw-semibold"><?= $val($info->stu_unique_id) ?></td>
                                        <th class="bg-light text-muted w-25">Application No.</th>
                                        <td class="w-25 font-monospace"><?= $val($info->application_no) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Title</th>
                                        <td><?= $val($info->stu_title) ?></td>
                                        <th class="bg-light text-muted">Admission Date</th>
                                        <td><?= $info->stu_admission_date ? Yii::$app->formatter->asDate($info->stu_admission_date) : '<span class="text-muted">—</span>' ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">First Name</th>
                                        <td><?= $val($info->stu_first_name) ?></td>
                                        <th class="bg-light text-muted">Middle Name</th>
                                        <td><?= $val($info->stu_middle_name) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Last Name</th>
                                        <td><?= $val($info->stu_last_name) ?></td>
                                        <th class="bg-light text-muted">Gender</th>
                                        <td><?= $val($info->stu_gender) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Date of Birth</th>
                                        <td><?= $info->stu_dob ? Yii::$app->formatter->asDate($info->stu_dob) : '<span class="text-muted">—</span>' ?></td>
                                        <th class="bg-light text-muted">Birthplace</th>
                                        <td><?= $val($info->stu_birthplace) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Religion</th>
                                        <td><?= $val($info->stu_religion) ?></td>
                                        <th class="bg-light text-muted">Aadhaar Number</th>
                                        <td class="font-monospace"><?= $val($info->stu_aadhaar) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: Academic -->
                    <div class="tab-pane fade" id="stu-tab-academic" role="tabpanel">
                        <div class="mb-3">
                            <h5 class="fw-bold mb-0">Academic Placement &amp; Previous School</h5>
                            <small class="text-muted">Enrolled program, batch, section, prior schooling, and account audit.</small>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0 small">
                                <tbody>
                                    <tr>
                                        <th class="bg-light text-muted w-25">Course</th>
                                        <td class="w-25 fw-semibold"><?= $val($course ? $course->name : null) ?></td>
                                        <th class="bg-light text-muted w-25">Batch / Year</th>
                                        <td class="w-25"><?= $val($batch ? $batch->name : null) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Section</th>
                                        <td><?= $val($section ? $section->name : null) ?></td>
                                        <th class="bg-light text-muted">Status</th>
                                        <td><span class="badge <?= $isActive ? 'bg-success' : 'bg-secondary' ?>"><?= Html::encode($master->statusLabel) ?></span></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Previous School</th>
                                        <td><?= $val($info->prev_school_name) ?></td>
                                        <th class="bg-light text-muted">Previous Class</th>
                                        <td><?= $val($info->prev_class) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Login User ID</th>
                                        <td class="font-monospace"><?= $val($master->stu_master_user_id) ?></td>
                                        <th class="bg-light text-muted">Master Record ID</th>
                                        <td class="font-monospace">#<?= (int) $master->stu_master_id ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Created At</th>
                                        <td><?= $master->created_at ? Yii::$app->formatter->asDatetime($master->created_at) : '<span class="text-muted">—</span>' ?></td>
                                        <th class="bg-light text-muted">Updated At</th>
                                        <td><?= $master->updated_at ? Yii::$app->formatter->asDatetime($master->updated_at) : '<span class="text-muted">—</span>' ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 3: Guardians -->
                    <div class="tab-pane fade" id="stu-tab-guardians" role="tabpanel">
                        <div class="mb-3">
                            <h5 class="fw-bold mb-0">Parent &amp; Guardian Details</h5>
                            <small class="text-muted">Father, mother, and legal guardian contact records.</small>
                        </div>

                        <h6 class="fw-bold text-primary small text-uppercase mb-2">Father's Details</h6>
                        <div class="table-responsive mb-3">
                            <table class="table table-bordered align-middle mb-0 small">
                                <tbody>
                                    <tr>
                                        <th class="bg-light text-muted w-25">Name</th>
                                        <td class="w-25"><?= $val($info->father_name) ?></td>
                                        <th class="bg-light text-muted w-25">Occupation</th>
                                        <td class="w-25"><?= $val($info->father_occupation) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Mobile</th>
                                        <td><?= $val($info->father_mobile) ?></td>
                                        <th class="bg-light text-muted">WhatsApp</th>
                                        <td><?= $val($info->father_whatsapp) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Email</th>
                                        <td colspan="3"><?= $val($info->father_email) ?></td>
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
                                        <td class="w-25"><?= $val($info->mother_name) ?></td>
                                        <th class="bg-light text-muted w-25">Occupation</th>
                                        <td class="w-25"><?= $val($info->mother_occupation) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Mobile</th>
                                        <td><?= $val($info->mother_mobile) ?></td>
                                        <th class="bg-light text-muted">WhatsApp</th>
                                        <td><?= $val($info->mother_whatsapp) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Email</th>
                                        <td colspan="3"><?= $val($info->mother_email) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h6 class="fw-bold text-primary small text-uppercase mb-2">Legal Guardian</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle mb-0 small">
                                <tbody>
                                    <tr>
                                        <th class="bg-light text-muted w-25">Guardian Name</th>
                                        <td class="w-25"><?= $val($info->guardian_name) ?></td>
                                        <th class="bg-light text-muted w-25">Relation</th>
                                        <td class="w-25"><?= $val($info->guardian_relation) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Guardian Mobile</th>
                                        <td colspan="3"><?= $val($info->guardian_mobile) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 4: Address & Safety -->
                    <div class="tab-pane fade" id="stu-tab-address" role="tabpanel">
                        <div class="mb-3">
                            <h5 class="fw-bold mb-0">Contact, Address &amp; Emergency Contact</h5>
                            <small class="text-muted">Student contact channels, home address, and emergency point of contact.</small>
                        </div>

                        <div class="table-responsive mb-4">
                            <table class="table table-bordered align-middle mb-0 small">
                                <tbody>
                                    <tr>
                                        <th class="bg-light text-muted w-25">Student Mobile</th>
                                        <td class="w-25"><?= $val($info->stu_mobile_no) ?></td>
                                        <th class="bg-light text-muted w-25">WhatsApp</th>
                                        <td class="w-25"><?= $val($info->stu_whatsapp_no) ?></td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light text-muted">Email Address</th>
                                        <td colspan="3"><?= $val($info->stu_email_id) ?></td>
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
                                    <tr>
                                        <th class="bg-light text-muted">Emergency Contact</th>
                                        <td class="fw-semibold"><?= $val($info->emergency_contact_name) ?></td>
                                        <th class="bg-light text-muted">Emergency Phone</th>
                                        <td class="fw-semibold text-danger"><?= $val($info->emergency_contact_phone) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 5: Fees -->
                    <div class="tab-pane fade" id="stu-tab-fees" role="tabpanel">
                        <div class="mb-3">
                            <h5 class="fw-bold mb-0">Fee Summary &amp; Receipts</h5>
                            <small class="text-muted">Current fee account totals, pending installments, and payment receipts.</small>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-info-subtle text-info-emphasis border border-info-subtle">
                                    <div class="small">Total Net Fees</div>
                                    <div class="fs-5 fw-bold"><?= $fmt($feeTotals['net_payable']) ?></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 bg-success-subtle text-success border border-success-subtle">
                                    <div class="small">Total Paid</div>
                                    <div class="fs-5 fw-bold"><?= $fmt($feeTotals['net_paid']) ?></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-3 <?= $feeTotals['outstanding'] > 0.009 ? 'bg-danger-subtle text-danger border border-danger-subtle' : 'bg-light text-dark border' ?>">
                                    <div class="small">Outstanding Dues</div>
                                    <div class="fs-5 fw-bold"><?= $fmt($feeTotals['outstanding']) ?></div>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Pending Installments</h6>
                        <div class="table-responsive mb-4">
                            <table class="table table-sm table-bordered align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Installment / Fee</th>
                                        <th>Due Date</th>
                                        <th class="text-end">Outstanding</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($fees['openDemands'] as $dState): ?>
                                        <?php $d = $dState['demand']; ?>
                                        <tr>
                                            <td class="fw-semibold"><?= Html::encode($d->demand_name) ?></td>
                                            <td>
                                                <?= Html::encode($d->due_date) ?>
                                                <?php if ($dState['is_overdue']): ?><span class="badge bg-danger-subtle text-danger ms-1">Overdue</span><?php endif; ?>
                                            </td>
                                            <td class="text-end fw-bold text-primary"><?= $fmt($dState['outstanding']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($fees['openDemands'])): ?>
                                        <tr><td colspan="3" class="text-center text-muted py-3">No pending fee dues.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Confirmed Receipts</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th>Receipt No.</th>
                                        <th>Date</th>
                                        <th class="text-end">Amount Paid</th>
                                        <th class="text-end">Print</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($fees['recentReceipts'] as $pState): ?>
                                        <?php $p = $pState['payment']; ?>
                                        <tr>
                                            <td class="font-monospace fw-semibold"><?= Html::encode($p->receipt_no ?: '-') ?></td>
                                            <td><?= Html::encode(substr((string) $p->payment_date, 0, 10)) ?></td>
                                            <td class="text-end fw-semibold text-success"><?= $fmt($p->amount_paid) ?></td>
                                            <td class="text-end">
                                                <?= Html::a('<i class="fa-solid fa-print"></i>', ['/site/my-receipt', 'id' => $p->id], ['class' => 'btn btn-sm btn-outline-primary py-0 px-2']) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($fees['recentReceipts'])): ?>
                                        <tr><td colspan="4" class="text-center text-muted py-3">No fee receipts issued yet.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 6: Attendance -->
                    <div class="tab-pane fade" id="stu-tab-attendance" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <div>
                                <h5 class="fw-bold mb-0">Attendance Summary</h5>
                                <small class="text-muted">Overall and subject-wise class attendance rate.</small>
                            </div>
                            <span class="badge <?= $att['percentage'] >= 75 || $att['total'] === 0 ? 'bg-success' : 'bg-danger' ?> fs-6 px-3 py-2 rounded-pill">
                                Overall: <?= Html::encode((string) $att['percentage']) ?>%
                            </span>
                        </div>

                        <?php if (empty($att['bySubject'])): ?>
                            <div class="p-4 bg-light rounded-3 text-center text-muted small">
                                No attendance records marked yet.
                            </div>
                        <?php else: ?>
                            <?php foreach ($att['bySubject'] as $subAtt): ?>
                                <?php $barClass = $subAtt['percentage'] >= 75 ? 'bg-success' : 'bg-danger'; ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="fw-semibold"><?= Html::encode($subAtt['subject_name']) ?></span>
                                        <span class="text-muted">
                                            <strong><?= Html::encode((string) $subAtt['percentage']) ?>%</strong>
                                            (<?= (int) $subAtt['attended'] ?>/<?= (int) $subAtt['total'] ?>)
                                        </span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar <?= $barClass ?>" role="progressbar" style="width: <?= min(100, (float) $subAtt['percentage']) ?>%"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
