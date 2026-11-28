<?php

use app\modules\exam\models\ExamAttempt;
use app\modules\timetable\models\CoachingTimetable;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array|null $dashboard */
/** @var app\modules\student\models\StuMaster|null $student */
/** @var bool $isStaffViewer */
/** @var array $studentOptions */

$this->title = 'Student Dashboard';
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
$days = CoachingTimetable::dayOptions();
$todayDay = (int) date('N');
?>

<div class="student-dashboard-page">
    <?php if ($isStaffViewer): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body py-3 px-4">
                <?= Html::beginForm(['/site/student-dashboard'], 'get', ['class' => 'row g-2 align-items-center']) ?>
                    <div class="col-md-3">
                        <span class="small fw-bold text-uppercase text-primary">
                            <i class="fa-solid fa-eye me-1"></i> Inspect Student Portal
                        </span>
                    </div>
                    <div class="col-md-6">
                        <?= Html::dropDownList('student_id', $student ? $student->stu_master_id : null, $studentOptions, [
                            'class' => 'form-select form-select-sm',
                            'prompt' => 'Select a student...',
                            'onchange' => 'this.form.submit()',
                        ]) ?>
                    </div>
                    <div class="col-md-3 text-md-end">
                        <?php if ($student): ?>
                            <?= Html::a('Profile', ['/student/stu-master/view', 'id' => $student->stu_master_id], ['class' => 'btn btn-sm btn-outline-secondary me-1']) ?>
                            <?= Html::a('Fee Accounts', ['/fees/account/index', 'student_id' => $student->stu_master_id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                        <?php endif; ?>
                    </div>
                <?= Html::endForm() ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!$dashboard || !$student): ?>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-5 text-center">
                <i class="fa-solid fa-user-graduate text-primary fs-1 mb-3"></i>
                <h5 class="fw-bold">No Active Student Record Found</h5>
                <p class="text-muted mb-0">Once a student record is admitted and linked, their academic, attendance, exam, and fee summary will appear here.</p>
            </div>
        </div>
    <?php else: ?>
        <?php
        $info = $dashboard['info'];
        $course = $dashboard['course'];
        $batch = $dashboard['batch'];
        $section = $dashboard['section'];
        $att = $dashboard['attendance'];
        $exams = $dashboard['exams'];
        $fees = $dashboard['fees'];
        $feeTotals = $fees['totals'];
        $fullName = $info ? $info->fullName : ('Student #' . $student->stu_master_id);
        $initials = strtoupper(substr(trim($fullName), 0, 1) ?: 'S');
        ?>

        <!-- HERO PROFILE BANNER -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color: #fff;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <?php if ($info && !empty($info->Profile_image)): ?>
                            <img src="<?= Html::encode($info->Profile_image) ?>" alt="Avatar"
                                 style="width: 72px; height: 72px; border-radius: 18px; object-fit: cover; border: 3px solid rgba(255,255,255,0.4);">
                        <?php else: ?>
                            <div style="width: 72px; height: 72px; border-radius: 18px; background: rgba(255,255,255,0.18); display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700;">
                                <?= Html::encode($initials) ?>
                            </div>
                        <?php endif; ?>

                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h3 class="fw-bold mb-0"><?= Html::encode($fullName) ?></h3>
                                <?php if ($info && $info->stu_unique_id): ?>
                                    <span class="badge bg-white text-primary font-monospace px-2 py-1">
                                        <?= Html::encode($info->stu_unique_id) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="mt-1 opacity-90 small">
                                <i class="fa-solid fa-graduation-cap me-1"></i>
                                <strong><?= Html::encode($course ? $course->name : 'Unassigned Course') ?></strong>
                                <?php if ($batch): ?>
                                    <span class="mx-1">·</span> Batch: <strong><?= Html::encode($batch->name) ?></strong>
                                <?php endif; ?>
                                <?php if ($section): ?>
                                    <span class="mx-1">·</span> Section: <strong><?= Html::encode($section->name) ?></strong>
                                <?php endif; ?>
                            </div>
                            <div class="mt-1 opacity-75 small">
                                <?php if ($info && $info->stu_mobile_no): ?>
                                    <i class="fa-solid fa-phone me-1"></i><?= Html::encode($info->stu_mobile_no) ?>
                                <?php endif; ?>
                                <?php if ($info && $info->stu_email_id): ?>
                                    <span class="ms-3"><i class="fa-solid fa-envelope me-1"></i><?= Html::encode($info->stu_email_id) ?></span>
                                <?php endif; ?>
                                <?php if ($info && $info->father_name): ?>
                                    <span class="ms-3"><i class="fa-solid fa-user-shield me-1"></i>Guardian: <?= Html::encode($info->father_name) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?= Url::to(['/exam/take/index']) ?>" class="btn btn-light text-primary fw-semibold btn-sm rounded-pill px-3">
                            <i class="fa-solid fa-laptop-file me-1"></i> My Online Exams
                        </a>
                        <a href="<?= Url::to(['/site/change-password']) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
                            <i class="fa-solid fa-key me-1"></i> Change Password
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 KPI SUMMARY CARDS -->
        <div class="row g-3 mb-4">
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small text-uppercase fw-semibold">Attendance Rate</span>
                            <span class="badge <?= $att['percentage'] >= 75 || $att['total'] === 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                                <?= $att['total'] > 0 ? ($att['percentage'] >= 75 ? 'Good Standing' : 'Low (<75%)') : 'No Sessions' ?>
                            </span>
                        </div>
                        <div class="fs-2 fw-bold text-dark"><?= Html::encode((string) $att['percentage']) ?>%</div>
                        <div class="small text-muted mt-1">
                            Present: <strong><?= (int) $att['present'] ?></strong> ·
                            Absent: <strong class="text-danger"><?= (int) $att['absent'] ?></strong> ·
                            Late: <strong><?= (int) $att['late'] ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small text-uppercase fw-semibold">Today's Classes</span>
                            <span class="badge bg-primary-subtle text-primary"><?= Html::encode($days[$todayDay] ?? 'Today') ?></span>
                        </div>
                        <div class="fs-2 fw-bold text-primary"><?= count($dashboard['todayClasses']) ?></div>
                        <div class="small text-muted mt-1">
                            <?= (int) $dashboard['totalWeeklyClasses'] ?> total scheduled classes/week
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small text-uppercase fw-semibold">Online Exams</span>
                            <span class="badge bg-info-subtle text-info-emphasis"><?= (int) $exams['openCount'] ?> Open</span>
                        </div>
                        <div class="fs-2 fw-bold text-dark"><?= Html::encode((string) $exams['avgPercentage']) ?>%</div>
                        <div class="small text-muted mt-1">
                            Average score across <?= (int) $exams['submittedCount'] ?> completed test(s)
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small text-uppercase fw-semibold">Fee Balance Due</span>
                            <?php if ($feeTotals['overdue'] > 0.009): ?>
                                <span class="badge bg-danger-subtle text-danger">Overdue: <?= $fmt($feeTotals['overdue']) ?></span>
                            <?php else: ?>
                                <span class="badge bg-success-subtle text-success">Up to Date</span>
                            <?php endif; ?>
                        </div>
                        <div class="fs-3 fw-bold <?= $feeTotals['outstanding'] > 0.009 ? 'text-danger' : 'text-success' ?>">
                            <?= $fmt($feeTotals['outstanding']) ?>
                        </div>
                        <div class="small text-muted mt-1">
                            Paid: <?= $fmt($feeTotals['net_paid']) ?>
                            <?php if ($feeTotals['advance_credit'] > 0.009): ?>
                                · Credit: <strong class="text-info-emphasis"><?= $fmt($feeTotals['advance_credit']) ?></strong>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <!-- TIMETABLE PANEL (TODAY + FULL WEEK) -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="fw-bold mb-0"><i class="fa-solid fa-calendar-days text-primary me-2"></i>Class Timetable</h5>
                        <ul class="nav nav-pills gap-1" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active btn-sm py-1 px-3 rounded-pill" data-bs-toggle="pill" data-bs-target="#stu-tt-today" type="button">Today</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link btn-sm py-1 px-3 rounded-pill" data-bs-toggle="pill" data-bs-target="#stu-tt-week" type="button">Weekly Schedule</button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body p-4">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="stu-tt-today">
                                <?php if (empty($dashboard['todayClasses'])): ?>
                                    <div class="text-center text-muted py-4">
                                        No classes scheduled for <?= Html::encode($days[$todayDay] ?? 'today') ?>.
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($dashboard['todayClasses'] as $slot): ?>
                                        <?php $meta = CoachingTimetable::classTypeMeta($slot->class_type); ?>
                                        <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-2 border"
                                             style="background: <?= $meta['softBg'] ?>; border-left: 4px solid <?= $meta['accent'] ?> !important;">
                                            <div>
                                                <div class="fw-bold text-dark">
                                                    <?= Html::encode($slot->subject ? $slot->subject->name : ('Subject #' . $slot->subject_id)) ?>
                                                    <span class="badge border <?= $meta['badge'] ?> ms-1"><?= Html::encode($slot->class_type) ?></span>
                                                </div>
                                                <div class="small text-muted mt-1">
                                                    <i class="fa-solid fa-chalkboard-user me-1"></i><?= Html::encode($slot->getTeacherDisplayName()) ?>
                                                    <?php if ($slot->room_id): ?>
                                                        <span class="ms-2"><i class="fa-solid fa-door-open me-1"></i>Room #<?= (int) $slot->room_id ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="text-end fw-semibold small text-dark text-nowrap">
                                                <i class="fa-regular fa-clock me-1"></i><?= Html::encode($slot->getFormattedTimeRange()) ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <div class="tab-pane fade" id="stu-tt-week">
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Day</th>
                                                <th>Timing</th>
                                                <th>Subject</th>
                                                <th>Faculty</th>
                                                <th>Type</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $anySlot = false; ?>
                                            <?php foreach ($days as $dNum => $dName): ?>
                                                <?php foreach (($dashboard['weeklyByDay'][$dNum] ?? []) as $slot): ?>
                                                    <?php $anySlot = true; ?>
                                                    <tr class="<?= $dNum === $todayDay ? 'table-primary' : '' ?>">
                                                        <td class="fw-semibold small"><?= Html::encode($dName) ?></td>
                                                        <td class="small text-nowrap"><?= Html::encode($slot->getFormattedTimeRange()) ?></td>
                                                        <td class="fw-semibold"><?= Html::encode($slot->subject ? $slot->subject->name : ('#' . $slot->subject_id)) ?></td>
                                                        <td class="small"><?= Html::encode($slot->getTeacherDisplayName()) ?></td>
                                                        <td><span class="badge bg-light text-dark border"><?= Html::encode($slot->class_type) ?></span></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endforeach; ?>
                                            <?php if (!$anySlot): ?>
                                                <tr><td colspan="5" class="text-center text-muted py-3">No active weekly timetable slots for your batch.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SUBJECT-WISE ATTENDANCE -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold mb-0"><i class="fa-solid fa-clipboard-check text-success me-2"></i>Subject-Wise Attendance</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if (empty($att['bySubject'])): ?>
                            <div class="text-muted text-center py-4 small">No attendance records marked yet.</div>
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

                            <hr class="my-3">
                            <div class="small fw-semibold text-muted mb-2">Recent Attendance Log</div>
                            <div class="d-flex flex-wrap gap-1">
                                <?php foreach ($att['recent'] as $rec): ?>
                                    <?php
                                    $stBadge = $rec['status'] === 'present'
                                        ? 'bg-success-subtle text-success'
                                        : ($rec['status'] === 'absent' ? 'bg-danger-subtle text-danger' : 'bg-warning-subtle text-warning-emphasis');
                                    ?>
                                    <span class="badge border <?= $stBadge ?> fw-normal">
                                        <?= Html::encode($rec['attendance_date']) ?> · <?= Html::encode($rec['subject_name'] ?: 'Class') ?>: <strong><?= Html::encode(ucfirst($rec['status'])) ?></strong>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- ONLINE EXAMS & RESULTS -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0"><i class="fa-solid fa-file-signature text-info me-2"></i>Online Exams &amp; Results</h5>
                        <?= Html::a('Open Exam Portal', ['/exam/take/index'], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Exam</th>
                                    <th>State / Score</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($exams['availableExams'] as $exam): ?>
                                    <?php
                                    /** @var ExamAttempt|null $attempt */
                                    $attempt = $exams['attemptsByExam'][(int) $exam->id] ?? null;
                                    $avail = $exam->getAvailabilityState();
                                    ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold"><?= Html::encode($exam->title) ?></div>
                                            <div class="small text-muted">
                                                <?= Html::encode($exam->subject ? $exam->subject->name : 'General') ?>
                                                <?= $exam->duration_minutes ? (' · ' . (int) $exam->duration_minutes . ' mins') : '' ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($attempt && $attempt->status === ExamAttempt::STATUS_SUBMITTED): ?>
                                                <span class="badge bg-success-subtle text-success">
                                                    <?= number_format((float) $attempt->obtained_marks, 1) ?> / <?= number_format((float) $attempt->total_marks, 1) ?>
                                                    (<?= number_format((float) $attempt->percentage, 1) ?>%)
                                                </span>
                                            <?php elseif ($attempt): ?>
                                                <span class="badge bg-warning-subtle text-warning-emphasis">In Progress</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-dark border"><?= Html::encode(ucfirst($avail)) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <?php if ($attempt && $attempt->status === ExamAttempt::STATUS_SUBMITTED): ?>
                                                <?= Html::a('Result', ['/exam/take/result', 'attempt_id' => $attempt->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                            <?php elseif ($avail === 'open'): ?>
                                                <?= Html::a($attempt ? 'Resume' : 'Start', ['/exam/take/instructions', 'id' => $exam->id], ['class' => 'btn btn-sm btn-primary']) ?>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($exams['availableExams'])): ?>
                                    <tr><td colspan="3" class="text-center text-muted py-4">No published exams assigned to your batch yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- FEE INSTALLMENTS & RECEIPTS -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold mb-0"><i class="fa-solid fa-indian-rupee-sign text-warning me-2"></i>Fee Dues &amp; Receipts</h5>
                    </div>
                    <div class="card-body p-4">
                        <h6 class="fw-bold small text-uppercase text-muted mb-2">Pending / Upcoming Installments</h6>
                        <div class="table-responsive mb-3">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Installment / Fee</th>
                                        <th>Due Date</th>
                                        <th class="text-end">Outstanding</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($fees['openDemands'], 0, 5) as $dState): ?>
                                        <?php $d = $dState['demand']; ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold small"><?= Html::encode($d->demand_name) ?></div>
                                                <div class="font-monospace text-muted" style="font-size: 11px;"><?= Html::encode($d->demand_reference) ?></div>
                                            </td>
                                            <td class="small">
                                                <?= Html::encode($d->due_date) ?>
                                                <?php if ($dState['is_overdue']): ?>
                                                    <span class="badge bg-danger-subtle text-danger ms-1">Overdue</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end fw-bold text-primary"><?= $fmt($dState['outstanding']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($fees['openDemands'])): ?>
                                        <tr><td colspan="3" class="text-center text-muted small py-2">No pending fee dues — all billed installments are settled!</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <h6 class="fw-bold small text-uppercase text-muted mb-2 mt-3">Confirmed Fee Receipts</h6>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Receipt No.</th>
                                        <th>Date</th>
                                        <th class="text-end">Paid</th>
                                        <th class="text-end">Print</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($fees['recentReceipts'], 0, 5) as $pState): ?>
                                        <?php $p = $pState['payment']; ?>
                                        <tr>
                                            <td class="font-monospace small fw-semibold"><?= Html::encode($p->receipt_no ?: '-') ?></td>
                                            <td class="small text-muted"><?= Html::encode(substr((string) $p->payment_date, 0, 10)) ?></td>
                                            <td class="text-end fw-semibold text-success"><?= $fmt($p->amount_paid) ?></td>
                                            <td class="text-end">
                                                <?= Html::a('<i class="fa-solid fa-print"></i>', ['/site/my-receipt', 'id' => $p->id], [
                                                    'class' => 'btn btn-sm btn-outline-primary py-0 px-2',
                                                    'title' => 'View & Print Receipt',
                                                ]) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($fees['recentReceipts'])): ?>
                                        <tr><td colspan="4" class="text-center text-muted small py-2">No fee receipts issued yet.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
