<?php

use app\modules\student\models\StuInfo;
use app\modules\student\models\StuMaster;
use yii\helpers\Html;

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

<style>
.fx-prof {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-brand: #5b3fd9;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;   --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
    --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-bad: #e11d48;  --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
    --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx-prof *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx-prof .fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-prof-top { padding: 1.5rem 1.25rem; text-align: center; border-bottom: 1px solid var(--fx-line); background: #faf9fd; }
.fx-prof-img { width: 92px; height: 92px; border-radius: 999px; object-fit: cover; border: 2px solid #fff; box-shadow: 0 2px 8px rgba(27, 27, 58, .1); display: block; margin: 0 auto .85rem; }
.fx-prof-avatar { width: 92px; height: 92px; border-radius: 999px; margin: 0 auto .85rem; display: flex; align-items: center; justify-content: center; background: var(--fx-brand); color: #fff; font-size: 2rem; font-weight: 700; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .65rem; border-radius: 999px; font-size: .75rem; font-weight: 600; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-att-note { padding: .6rem .9rem; background: var(--fx-warn-soft); color: var(--fx-warn-ink); font-size: .8rem; text-align: center; border-bottom: 1px solid var(--fx-line); }
.fx-kv-table { margin: 0; font-size: .825rem; }
.fx-kv-table th { width: 44%; padding: .6rem .9rem; color: var(--fx-muted); font-weight: 600; border-bottom: 1px solid var(--fx-line); }
.fx-kv-table td { padding: .6rem .9rem; border-bottom: 1px solid var(--fx-line); }
.fx-kv-table tr:last-child th, .fx-kv-table tr:last-child td { border-bottom: 0; }
.fx-tabs { display: flex; gap: .25rem; padding: 0 1.25rem; border-bottom: 1px solid var(--fx-line); overflow-x: auto; scrollbar-width: none; }
.fx-tabs::-webkit-scrollbar { display: none; }
.fx-tabs .nav-link { border: 0; border-bottom: 2px solid transparent; border-radius: 0; padding: .85rem .9rem; color: var(--fx-muted); font-size: .85rem; font-weight: 600; white-space: nowrap; background: transparent; }
.fx-tabs .nav-link:hover { color: var(--fx-ink); }
.fx-tabs .nav-link.active { color: var(--fx-brand); border-bottom-color: var(--fx-brand); background: transparent; }
.fx-dl-table { margin: 0; font-size: .85rem; }
.fx-dl-table th { width: 22%; background: #faf9fd; color: var(--fx-muted); font-weight: 600; padding: .65rem .85rem; border-color: var(--fx-line); }
.fx-dl-table td { width: 28%; padding: .65rem .85rem; border-color: var(--fx-line); }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-weight: 600; }
.fx-kpi-box { padding: .9rem 1rem; border: 1px solid var(--fx-line); border-radius: 12px; background: #fff; }
.fx-kpi-box.is-bad { background: var(--fx-bad-soft); border-color: #fbc3d0; color: var(--fx-bad-ink); }
.fx-kpi-box.is-ok  { background: var(--fx-ok-soft); border-color: #b7e6d1; color: var(--fx-ok-ink); }
.fx-kpi-box.is-info { background: var(--fx-info-soft); border-color: #b5dcf0; color: var(--fx-info-ink); }
.fx-sub-title { font-size: .75rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--fx-brand); margin-bottom: .5rem; }
.fx-progress { height: 7px; border-radius: 999px; background: var(--fx-line); overflow: hidden; }
.fx-progress-bar { height: 100%; border-radius: 999px; }
</style>

<div class="row g-4 fx-prof">
    <!-- Left Summary Card -->
    <div class="col-lg-4 col-xl-3">
        <div class="fx-card h-100">
            <div class="fx-prof-top">
                <?php if (!empty($info->Profile_image)): ?>
                    <img src="<?= Html::encode($info->Profile_image) ?>" alt="Student photo" class="fx-prof-img">
                <?php else: ?>
                    <div class="fx-prof-avatar" aria-hidden="true"><?= Html::encode($initials) ?></div>
                <?php endif; ?>

                <h2 class="h5 fw-bold mb-1"><?= Html::encode($fullName) ?></h2>
                <div class="text-muted small mb-2">
                    <?= Html::encode($course ? $course->name : 'Unassigned Course') ?>
                </div>
                <span class="fx-pill <?= $isActive ? 'fx-tone-ok' : 'fx-tone-neutral' ?>">
                    <i class="fa-solid <?= $isActive ? 'fa-circle-check' : 'fa-box-archive' ?>" aria-hidden="true"></i>
                    <?= Html::encode($master->statusLabel) ?>
                </span>
            </div>

            <?php if ($lastAttendanceDate): ?>
                <div class="fx-att-note">
                    <div>Last Date of Class Attendance:</div>
                    <strong><?= Yii::$app->formatter->asDate($lastAttendanceDate) ?></strong>
                </div>
            <?php endif; ?>

            <div>
                <table class="table align-middle fx-kv-table">
                    <tbody>
                        <tr><th>Registration No</th><td class="fx-mono"><?= $val($info->stu_unique_id) ?></td></tr>
                        <tr><th>Course</th><td><?= $val($course ? $course->name : null) ?></td></tr>
                        <tr><th>Batch</th><td><?= $val($batch ? $batch->name : null) ?></td></tr>
                        <tr><th>Section</th><td><?= $val($section ? $section->name : null) ?></td></tr>
                        <tr><th>Email ID</th><td class="text-break"><?= $val($info->stu_email_id) ?></td></tr>
                        <tr><th>Mobile No</th><td><?= $val($info->stu_mobile_no) ?></td></tr>
                        <tr><th>WhatsApp No</th><td><?= $val($info->stu_whatsapp_no) ?></td></tr>
                        <tr><th>Aadhaar No.</th><td class="fx-mono"><?= $val($info->stu_aadhaar) ?></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Tabbed Profile Details -->
    <div class="col-lg-8 col-xl-9">
        <div class="fx-card">
            <ul class="nav fx-tabs" id="stuProfileTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#stu-tab-personal" type="button" role="tab">
                        <i class="fa-solid fa-user me-1" aria-hidden="true"></i> Personal
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#stu-tab-academic" type="button" role="tab">
                        <i class="fa-solid fa-graduation-cap me-1" aria-hidden="true"></i> Academic
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#stu-tab-guardians" type="button" role="tab">
                        <i class="fa-solid fa-users me-1" aria-hidden="true"></i> Guardians
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#stu-tab-address" type="button" role="tab">
                        <i class="fa-solid fa-location-dot me-1" aria-hidden="true"></i> Address &amp; Safety
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#stu-tab-fees" type="button" role="tab">
                        <i class="fa-solid fa-indian-rupee-sign me-1" aria-hidden="true"></i> Fees
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#stu-tab-attendance" type="button" role="tab">
                        <i class="fa-solid fa-clipboard-check me-1" aria-hidden="true"></i> Attendance
                    </button>
                </li>
            </ul>

            <div class="p-4">
                <div class="tab-content" id="stuProfileTabsContent">
                    <!-- TAB 1: Personal -->
                    <div class="tab-pane fade show active" id="stu-tab-personal" role="tabpanel">
                        <div class="mb-3">
                            <h3 class="h5 fw-bold mb-0">Personal &amp; Identity Details</h3>
                            <small class="text-muted">Core personal profile, birth details, and identification numbers.</small>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle fx-dl-table">
                                <tbody>
                                    <tr>
                                        <th>Registration No.</th><td class="fx-mono"><?= $val($info->stu_unique_id) ?></td>
                                        <th>Application No.</th><td class="fx-mono"><?= $val($info->application_no) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Title</th><td><?= $val($info->stu_title) ?></td>
                                        <th>Admission Date</th><td><?= $info->stu_admission_date ? Yii::$app->formatter->asDate($info->stu_admission_date) : '<span class="text-muted">—</span>' ?></td>
                                    </tr>
                                    <tr>
                                        <th>First Name</th><td><?= $val($info->stu_first_name) ?></td>
                                        <th>Middle Name</th><td><?= $val($info->stu_middle_name) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Last Name</th><td><?= $val($info->stu_last_name) ?></td>
                                        <th>Gender</th><td><?= $val($info->stu_gender) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Date of Birth</th><td><?= $info->stu_dob ? Yii::$app->formatter->asDate($info->stu_dob) : '<span class="text-muted">—</span>' ?></td>
                                        <th>Birthplace</th><td><?= $val($info->stu_birthplace) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Religion</th><td><?= $val($info->stu_religion) ?></td>
                                        <th>Aadhaar Number</th><td class="fx-mono"><?= $val($info->stu_aadhaar) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 2: Academic -->
                    <div class="tab-pane fade" id="stu-tab-academic" role="tabpanel">
                        <div class="mb-3">
                            <h3 class="h5 fw-bold mb-0">Academic Placement &amp; Previous School</h3>
                            <small class="text-muted">Enrolled program, batch, section, prior schooling, and account audit.</small>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle fx-dl-table">
                                <tbody>
                                    <tr>
                                        <th>Course</th><td class="fw-semibold"><?= $val($course ? $course->name : null) ?></td>
                                        <th>Batch / Year</th><td><?= $val($batch ? $batch->name : null) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Section</th><td><?= $val($section ? $section->name : null) ?></td>
                                        <th>Status</th>
                                        <td><span class="fx-pill <?= $isActive ? 'fx-tone-ok' : 'fx-tone-neutral' ?>"><?= Html::encode($master->statusLabel) ?></span></td>
                                    </tr>
                                    <tr>
                                        <th>Previous School</th><td><?= $val($info->prev_school_name) ?></td>
                                        <th>Previous Class</th><td><?= $val($info->prev_class) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Login User ID</th><td class="fx-mono"><?= $val($master->stu_master_user_id) ?></td>
                                        <th>Master Record ID</th><td class="fx-mono">#<?= (int) $master->stu_master_id ?></td>
                                    </tr>
                                    <tr>
                                        <th>Created At</th><td><?= $master->created_at ? Yii::$app->formatter->asDatetime($master->created_at) : '<span class="text-muted">—</span>' ?></td>
                                        <th>Updated At</th><td><?= $master->updated_at ? Yii::$app->formatter->asDatetime($master->updated_at) : '<span class="text-muted">—</span>' ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 3: Guardians -->
                    <div class="tab-pane fade" id="stu-tab-guardians" role="tabpanel">
                        <div class="mb-3">
                            <h3 class="h5 fw-bold mb-0">Parent &amp; Guardian Details</h3>
                            <small class="text-muted">Father, mother, and legal guardian contact records.</small>
                        </div>

                        <div class="fx-sub-title">Father's Details</div>
                        <div class="table-responsive mb-3">
                            <table class="table table-bordered align-middle fx-dl-table">
                                <tbody>
                                    <tr><th>Name</th><td><?= $val($info->father_name) ?></td><th>Occupation</th><td><?= $val($info->father_occupation) ?></td></tr>
                                    <tr><th>Mobile</th><td><?= $val($info->father_mobile) ?></td><th>WhatsApp</th><td><?= $val($info->father_whatsapp) ?></td></tr>
                                    <tr><th>Email</th><td colspan="3"><?= $val($info->father_email) ?></td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="fx-sub-title">Mother's Details</div>
                        <div class="table-responsive mb-3">
                            <table class="table table-bordered align-middle fx-dl-table">
                                <tbody>
                                    <tr><th>Name</th><td><?= $val($info->mother_name) ?></td><th>Occupation</th><td><?= $val($info->mother_occupation) ?></td></tr>
                                    <tr><th>Mobile</th><td><?= $val($info->mother_mobile) ?></td><th>WhatsApp</th><td><?= $val($info->mother_whatsapp) ?></td></tr>
                                    <tr><th>Email</th><td colspan="3"><?= $val($info->mother_email) ?></td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="fx-sub-title">Legal Guardian</div>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle fx-dl-table">
                                <tbody>
                                    <tr><th>Guardian Name</th><td><?= $val($info->guardian_name) ?></td><th>Relation</th><td><?= $val($info->guardian_relation) ?></td></tr>
                                    <tr><th>Guardian Mobile</th><td colspan="3"><?= $val($info->guardian_mobile) ?></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 4: Address & Safety -->
                    <div class="tab-pane fade" id="stu-tab-address" role="tabpanel">
                        <div class="mb-3">
                            <h3 class="h5 fw-bold mb-0">Contact, Address &amp; Emergency Contact</h3>
                            <small class="text-muted">Student contact channels, home address, and emergency point of contact.</small>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle fx-dl-table">
                                <tbody>
                                    <tr><th>Student Mobile</th><td><?= $val($info->stu_mobile_no) ?></td><th>WhatsApp</th><td><?= $val($info->stu_whatsapp_no) ?></td></tr>
                                    <tr><th>Email Address</th><td colspan="3"><?= $val($info->stu_email_id) ?></td></tr>
                                    <tr><th>Address Line</th><td colspan="3"><?= $val($info->address_line) ?></td></tr>
                                    <tr><th>City</th><td><?= $val($info->city) ?></td><th>State</th><td><?= $val($info->state) ?></td></tr>
                                    <tr><th>Pincode</th><td colspan="3" class="fx-mono"><?= $val($info->pincode) ?></td></tr>
                                    <tr>
                                        <th>Emergency Contact</th><td class="fw-semibold"><?= $val($info->emergency_contact_name) ?></td>
                                        <th>Emergency Phone</th><td class="fw-semibold" style="color:var(--fx-bad-ink)"><?= $val($info->emergency_contact_phone) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- TAB 5: Fees -->
                    <div class="tab-pane fade" id="stu-tab-fees" role="tabpanel">
                        <div class="mb-3">
                            <h3 class="h5 fw-bold mb-0">Fee Summary &amp; Receipts</h3>
                            <small class="text-muted">Current fee account totals, pending installments, and payment receipts.</small>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="fx-kpi-box is-info">
                                    <div class="small">Total Net Fees</div>
                                    <div class="fs-5 fw-bold"><?= $fmt($feeTotals['net_payable']) ?></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="fx-kpi-box is-ok">
                                    <div class="small">Total Paid</div>
                                    <div class="fs-5 fw-bold"><?= $fmt($feeTotals['net_paid']) ?></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="fx-kpi-box <?= $feeTotals['outstanding'] > 0.009 ? 'is-bad' : '' ?>">
                                    <div class="small">Outstanding Dues</div>
                                    <div class="fs-5 fw-bold"><?= $fmt($feeTotals['outstanding']) ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="fx-sub-title">Pending Installments</div>
                        <div class="table-responsive mb-4">
                            <table class="table table-sm table-bordered align-middle fx-dl-table">
                                <thead>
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
                                                <?php if ($dState['is_overdue']): ?><span class="fx-pill fx-tone-bad ms-1">Overdue</span><?php endif; ?>
                                            </td>
                                            <td class="text-end fw-bold"><?= $fmt($dState['outstanding']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($fees['openDemands'])): ?>
                                        <tr><td colspan="3" class="text-center text-muted py-3">No pending fee dues.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="fx-sub-title">Confirmed Receipts</div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle fx-dl-table">
                                <thead>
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
                                            <td class="fx-mono"><?= Html::encode($p->receipt_no ?: '-') ?></td>
                                            <td><?= Html::encode(substr((string) $p->payment_date, 0, 10)) ?></td>
                                            <td class="text-end fw-semibold" style="color:var(--fx-ok-ink)"><?= $fmt($p->amount_paid) ?></td>
                                            <td class="text-end">
                                                <?= Html::a('<i class="fa-solid fa-print" aria-hidden="true"></i>', ['/site/my-receipt', 'id' => $p->id], ['class' => 'btn btn-sm btn-ghost', 'aria-label' => 'Print receipt']) ?>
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
                                <h3 class="h5 fw-bold mb-0">Attendance Summary</h3>
                                <small class="text-muted">Overall and subject-wise class attendance rate.</small>
                            </div>
                            <span class="fx-pill <?= $att['percentage'] >= 75 || $att['total'] === 0 ? 'fx-tone-ok' : 'fx-tone-bad' ?>">
                                Overall: <?= Html::encode((string) $att['percentage']) ?>%
                            </span>
                        </div>

                        <?php if (empty($att['bySubject'])): ?>
                            <div class="p-4 rounded-3 text-center text-muted small" style="background:#faf9fd;border:1px solid var(--fx-line);">
                                No attendance records marked yet.
                            </div>
                        <?php else: ?>
                            <?php foreach ($att['bySubject'] as $subAtt): ?>
                                <?php $barColor = $subAtt['percentage'] >= 75 ? 'var(--fx-ok)' : 'var(--fx-bad)'; ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="fw-semibold"><?= Html::encode($subAtt['subject_name']) ?></span>
                                        <span class="text-muted">
                                            <strong><?= Html::encode((string) $subAtt['percentage']) ?>%</strong>
                                            (<?= (int) $subAtt['attended'] ?>/<?= (int) $subAtt['total'] ?>)
                                        </span>
                                    </div>
                                    <div class="fx-progress">
                                        <div class="fx-progress-bar" role="progressbar" style="width: <?= min(100, (float) $subAtt['percentage']) ?>%; background: <?= $barColor ?>;"></div>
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
