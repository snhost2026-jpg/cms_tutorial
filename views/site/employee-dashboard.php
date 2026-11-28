<?php

use app\modules\timetable\models\CoachingTimetable;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array|null $dashboard */
/** @var app\modules\employee\models\Employee|null $employee */
/** @var bool $isStaffViewer */
/** @var array $employeeOptions */

$this->title = 'Employee & Faculty Dashboard';
$this->params['breadcrumbs'][] = $this->title;

$days = CoachingTimetable::dayOptions();
$todayDay = (int) date('N');
$todayDate = date('Y-m-d');
?>

<div class="employee-dashboard-page">
    <?php if ($isStaffViewer): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body py-3 px-4">
                <?= Html::beginForm(['/site/employee-dashboard'], 'get', ['class' => 'row g-2 align-items-center']) ?>
                    <div class="col-md-3">
                        <span class="small fw-bold text-uppercase text-primary">
                            <i class="fa-solid fa-user-tie me-1"></i> Inspect Employee / Faculty
                        </span>
                    </div>
                    <div class="col-md-6">
                        <?= Html::dropDownList('employee_id', $employee ? $employee->emp_master_id : null, $employeeOptions, [
                            'class' => 'form-select form-select-sm',
                            'prompt' => 'Select an employee...',
                            'onchange' => 'this.form.submit()',
                        ]) ?>
                    </div>
                    <div class="col-md-3 text-md-end">
                        <?php if ($employee): ?>
                            <?= Html::a('Employee Profile', ['/employee/employee/view', 'id' => $employee->emp_master_id], ['class' => 'btn btn-sm btn-outline-secondary me-1']) ?>
                            <?= Html::a('Timetable', ['/timetable/timetable/index', 'employee_id' => $employee->emp_master_id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                        <?php endif; ?>
                    </div>
                <?= Html::endForm() ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!$dashboard || !$employee): ?>
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-5 text-center">
                <i class="fa-solid fa-user-tie text-primary fs-1 mb-3"></i>
                <h5 class="fw-bold">No Active Employee Profile Found</h5>
                <p class="text-muted mb-0">Once an employee record is created and linked, their teaching timetable, assigned batches, and activity summary will appear here.</p>
            </div>
        </div>
    <?php else: ?>
        <?php
        $info = $dashboard['info'];
        $stats = $dashboard['stats'];
        $fullName = $info ? $info->fullName : ('Employee #' . $employee->emp_master_id);
        $initials = strtoupper(substr(trim($fullName), 0, 1) ?: 'E');
        ?>

        <!-- HERO FACULTY / EMPLOYEE BANNER -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e40af 100%); color: #fff;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width: 72px; height: 72px; border-radius: 18px; background: rgba(255,255,255,0.16); display: flex; align-items: center; justify-content: center; font-size: 28px; font-weight: 700;">
                            <?= Html::encode($initials) ?>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h3 class="fw-bold mb-0"><?= Html::encode($fullName) ?></h3>
                                <?php if ($info && $info->employee_code): ?>
                                    <span class="badge bg-white text-dark font-monospace px-2 py-1">
                                        <?= Html::encode($info->employee_code) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($info && $info->employee_type): ?>
                                    <span class="badge bg-info text-dark px-2 py-1">
                                        <?= Html::encode(ucfirst(str_replace('_', ' ', $info->employee_type))) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="mt-1 opacity-90 small">
                                <?php if ($info && $info->designation): ?>
                                    <strong><?= Html::encode($info->designation) ?></strong>
                                <?php endif; ?>
                                <?php if ($info && $info->department): ?>
                                    <span class="mx-1">·</span> Department: <strong><?= Html::encode($info->department) ?></strong>
                                <?php endif; ?>
                                <?php if ($info && $info->emp_joining_date): ?>
                                    <span class="mx-1">·</span> Joined: <strong><?= Html::encode($info->emp_joining_date) ?></strong>
                                <?php endif; ?>
                            </div>
                            <div class="mt-1 opacity-75 small">
                                <?php if ($info && $info->emp_mobile_no): ?>
                                    <i class="fa-solid fa-phone me-1"></i><?= Html::encode($info->emp_mobile_no) ?>
                                <?php endif; ?>
                                <?php if ($info && $info->emp_email_id): ?>
                                    <span class="ms-3"><i class="fa-solid fa-envelope me-1"></i><?= Html::encode($info->emp_email_id) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?= Url::to(['/academic/attendance/index']) ?>" class="btn btn-light text-primary fw-semibold btn-sm rounded-pill px-3">
                            <i class="fa-solid fa-clipboard-check me-1"></i> Mark Attendance
                        </a>
                        <a href="<?= Url::to(['/timetable/timetable/index', 'employee_id' => $employee->emp_master_id]) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
                            <i class="fa-solid fa-calendar-days me-1"></i> My Timetable
                        </a>
                        <a href="<?= Url::to(['/site/change-password']) ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
                            <i class="fa-solid fa-key me-1"></i> Password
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
                            <span class="text-muted small text-uppercase fw-semibold">Today's Classes</span>
                            <span class="badge bg-primary-subtle text-primary"><?= Html::encode($days[$todayDay] ?? 'Today') ?></span>
                        </div>
                        <div class="fs-2 fw-bold text-primary"><?= (int) $stats['todayClasses'] ?></div>
                        <div class="small text-muted mt-1"><?= Html::encode((string) $stats['todayHours']) ?> teaching hrs scheduled today</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="text-muted small text-uppercase fw-semibold mb-2">Weekly Workload</div>
                        <div class="fs-2 fw-bold text-dark"><?= (int) $stats['weeklyClasses'] ?> <span class="fs-6 fw-normal text-muted">classes</span></div>
                        <div class="small text-muted mt-1"><?= Html::encode((string) $stats['weeklyHours']) ?> total teaching hrs / week</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="text-muted small text-uppercase fw-semibold mb-2">Assigned Sections</div>
                        <div class="fs-2 fw-bold text-success"><?= (int) $stats['assignedSubjects'] ?></div>
                        <div class="small text-muted mt-1">Covering <?= (int) $stats['studentsTaught'] ?> active student(s)</div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4">
                        <div class="text-muted small text-uppercase fw-semibold mb-2">Academic Activity</div>
                        <div class="fs-2 fw-bold text-info-emphasis"><?= (int) $stats['markedSessions'] ?></div>
                        <div class="small text-muted mt-1">
                            Attendance sessions marked · <?= (int) $stats['examsCreated'] ?> exam(s) created
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <!-- TODAY'S & WEEKLY TEACHING SCHEDULE -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="fw-bold mb-0"><i class="fa-solid fa-chalkboard-user text-primary me-2"></i>Teaching Timetable</h5>
                        <ul class="nav nav-pills gap-1" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active btn-sm py-1 px-3 rounded-pill" data-bs-toggle="pill" data-bs-target="#emp-tt-today" type="button">Today</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link btn-sm py-1 px-3 rounded-pill" data-bs-toggle="pill" data-bs-target="#emp-tt-week" type="button">Full Week</button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body p-4">
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="emp-tt-today">
                                <?php if (empty($dashboard['todayClasses'])): ?>
                                    <div class="text-center text-muted py-4">
                                        No teaching classes scheduled on <?= Html::encode($days[$todayDay] ?? 'today') ?>.
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($dashboard['todayClasses'] as $slot): ?>
                                        <?php $meta = CoachingTimetable::classTypeMeta($slot->class_type); ?>
                                        <div class="d-flex justify-content-between align-items-center p-3 rounded-3 mb-2 border flex-wrap gap-2"
                                             style="background: <?= $meta['softBg'] ?>; border-left: 4px solid <?= $meta['accent'] ?> !important;">
                                            <div>
                                                <div class="fw-bold text-dark">
                                                    <?= Html::encode($slot->subject ? $slot->subject->name : ('Subject #' . $slot->subject_id)) ?>
                                                    <span class="badge border <?= $meta['badge'] ?> ms-1"><?= Html::encode($slot->class_type) ?></span>
                                                </div>
                                                <div class="small text-muted mt-1">
                                                    <?= Html::encode($slot->course ? $slot->course->name : '') ?>
                                                    <?= $slot->batch ? (' · ' . Html::encode($slot->batch->name)) : '' ?>
                                                    <?= $slot->section ? (' · ' . Html::encode($slot->section->name)) : ' · Whole Batch' ?>
                                                    <?php if ($slot->room_id): ?>
                                                        <span class="ms-2"><i class="fa-solid fa-door-open me-1"></i>Room #<?= (int) $slot->room_id ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="fw-semibold small text-dark text-nowrap">
                                                    <i class="fa-regular fa-clock me-1"></i><?= Html::encode($slot->getFormattedTimeRange()) ?>
                                                </span>
                                                <?php if ($slot->section_id): ?>
                                                    <?= Html::a('Attendance', [
                                                        '/academic/attendance/index',
                                                        'section_id' => $slot->section_id,
                                                        'subject_id' => $slot->subject_id,
                                                        'date' => $todayDate,
                                                    ], ['class' => 'btn btn-sm btn-primary py-1 px-2']) ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>

                            <div class="tab-pane fade" id="emp-tt-week">
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Day</th>
                                                <th>Timing</th>
                                                <th>Subject</th>
                                                <th>Batch / Section</th>
                                                <th>Room</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $anyEmpSlot = false; ?>
                                            <?php foreach ($days as $dNum => $dName): ?>
                                                <?php foreach (($dashboard['weeklyByDay'][$dNum] ?? []) as $slot): ?>
                                                    <?php $anyEmpSlot = true; ?>
                                                    <tr class="<?= $dNum === $todayDay ? 'table-primary' : '' ?>">
                                                        <td class="fw-semibold small"><?= Html::encode($dName) ?></td>
                                                        <td class="small text-nowrap"><?= Html::encode($slot->getFormattedTimeRange()) ?></td>
                                                        <td class="fw-semibold"><?= Html::encode($slot->subject ? $slot->subject->name : ('#' . $slot->subject_id)) ?></td>
                                                        <td class="small">
                                                            <?= Html::encode($slot->batch ? $slot->batch->name : ('Batch #' . $slot->batch_id)) ?>
                                                            <?= $slot->section ? (' / ' . Html::encode($slot->section->name)) : '' ?>
                                                        </td>
                                                        <td class="small"><?= $slot->room_id ? ('#' . (int) $slot->room_id) : '-' ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php endforeach; ?>
                                            <?php if (!$anyEmpSlot): ?>
                                                <tr><td colspan="5" class="text-center text-muted py-3">No active weekly classes assigned yet.</td></tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ASSIGNED SUBJECTS & SECTIONS -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold mb-0"><i class="fa-solid fa-layer-group text-success me-2"></i>Assigned Subjects &amp; Batches</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Subject</th>
                                    <th>Course / Section</th>
                                    <th class="text-center">Students</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dashboard['assignedClasses'] as $item): ?>
                                    <?php
                                    $asgn = $item['assignment'];
                                    $sub = $item['subject'];
                                    ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-semibold"><?= Html::encode($sub ? $sub->name : $asgn->subject_code) ?></div>
                                            <div class="small text-muted font-monospace"><?= Html::encode($asgn->subject_code) ?></div>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold"><?= Html::encode($asgn->course ? $asgn->course->name : '-') ?></div>
                                            <div class="small text-muted">
                                                <?= Html::encode($asgn->batch ? $asgn->batch->name : '-') ?> / <?= Html::encode($asgn->section ? $asgn->section->name : '-') ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border"><?= (int) $item['studentCount'] ?></span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <?php if ($sub): ?>
                                                <?= Html::a('Mark', [
                                                    '/academic/attendance/index',
                                                    'section_id' => $asgn->section_id,
                                                    'subject_id' => $sub->id,
                                                    'date' => $todayDate,
                                                ], ['class' => 'btn btn-sm btn-outline-primary py-0 px-2']) ?>
                                            <?php else: ?>
                                                <?= Html::a('Open', ['/academic/attendance/index', 'section_id' => $asgn->section_id], ['class' => 'btn btn-sm btn-outline-secondary py-0 px-2']) ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($dashboard['assignedClasses'])): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4 small">No subject assignments linked yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- RECENT ATTENDANCE SESSIONS MARKED -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0"><i class="fa-solid fa-clock-rotate-left text-info me-2"></i>Recent Attendance Marked</h5>
                        <?= Html::a('Attendance History', ['/academic/attendance/history'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Date</th>
                                    <th>Section</th>
                                    <th>Subject</th>
                                    <th class="text-end pe-4">Summary</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dashboard['recentMarkedSessions'] as $sess): ?>
                                    <tr>
                                        <td class="ps-4 small fw-semibold"><?= Html::encode($sess['attendance_date']) ?></td>
                                        <td><?= Html::encode($sess['section_name'] ?: ('Section #' . $sess['section_id'])) ?></td>
                                        <td><?= Html::encode($sess['subject_name'] ?: ('Subject #' . $sess['subject_id'])) ?></td>
                                        <td class="text-end pe-4">
                                            <span class="badge bg-success-subtle text-success me-1">P: <?= (int) $sess['present_count'] ?></span>
                                            <span class="badge bg-danger-subtle text-danger me-1">A: <?= (int) $sess['absent_count'] ?></span>
                                            <span class="badge bg-light text-dark border">Total: <?= (int) $sess['total_count'] ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($dashboard['recentMarkedSessions'])): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4 small">No attendance sessions recorded by this user yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- EMPLOYMENT PROFILE SUMMARY -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold mb-0"><i class="fa-solid fa-id-badge text-warning me-2"></i>Employment &amp; Contact Details</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3 small">
                            <div class="col-6">
                                <div class="text-muted text-uppercase" style="font-size: 11px;">Employee Code</div>
                                <div class="fw-bold font-monospace mt-1"><?= Html::encode($info && $info->employee_code ? $info->employee_code : '-') ?></div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted text-uppercase" style="font-size: 11px;">Classification</div>
                                <div class="fw-bold mt-1"><?= Html::encode($info && $info->employee_type ? ucfirst(str_replace('_', ' ', $info->employee_type)) : '-') ?></div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted text-uppercase" style="font-size: 11px;">Designation</div>
                                <div class="fw-bold mt-1"><?= Html::encode($info && $info->designation ? $info->designation : '-') ?></div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted text-uppercase" style="font-size: 11px;">Department</div>
                                <div class="fw-bold mt-1"><?= Html::encode($info && $info->department ? $info->department : '-') ?></div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted text-uppercase" style="font-size: 11px;">Mobile / WhatsApp</div>
                                <div class="fw-bold mt-1"><?= Html::encode($info && $info->emp_mobile_no ? $info->emp_mobile_no : '-') ?></div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted text-uppercase" style="font-size: 11px;">City / State</div>
                                <div class="fw-bold mt-1">
                                    <?= Html::encode(trim(($info->city ?? '') . (($info && $info->state) ? ', ' . $info->state : '')) ?: '-') ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
