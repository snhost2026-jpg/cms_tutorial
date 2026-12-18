<?php

namespace app\components;

use Yii;
use app\models\User;
use app\modules\academic\models\StudentAttendance;
use app\modules\academic\models\SubjectAssign;
use app\modules\course\models\Batch;
use app\modules\course\models\Course;
use app\modules\course\models\Section;
use app\modules\course\models\Subject;
use app\modules\employee\models\Employee;
use app\modules\exam\models\Exam;
use app\modules\exam\models\ExamAttempt;
use app\modules\fees\models\FeePayment;
use app\modules\fees\models\StudentFeeAccount;
use app\modules\fees\services\FeeLedgerService;
use app\modules\student\models\StuMaster;
use app\modules\timetable\models\CoachingTimetable;
use yii\db\Expression;
use yii\db\Query;

/**
 * Aggregates live cross-module data for the Student Dashboard and Employee Dashboard.
 */
class DashboardDataService
{
    /**
     * Resolves the StuMaster record linked to a User ID (or by matching username = stu_unique_id).
     */
    public static function resolveStudentForUser(int $userId): ?StuMaster
    {
        if (!self::tableExists('stu_master')) {
            return null;
        }

        $student = StuMaster::find()
            ->with('info')
            ->where([
                'stu_master_user_id' => $userId,
                'is_status' => StuMaster::STATUS_ACTIVE,
            ])
            ->one();

        if ($student !== null) {
            return $student;
        }

        $user = User::findOne($userId);
        if ($user && !empty($user->username) && self::tableExists('stu_info')) {
            return StuMaster::find()
                ->joinWith('info')
                ->where([
                    'stu_info.stu_unique_id' => $user->username,
                    'stu_master.is_status' => StuMaster::STATUS_ACTIVE,
                ])
                ->one();
        }

        return null;
    }

    /**
     * Resolves the Employee record linked to a User ID (or by matching username = employee_code).
     */
    public static function resolveEmployeeForUser(int $userId): ?Employee
    {
        if (!self::tableExists('emp_master')) {
            return null;
        }

        $employee = Employee::find()
            ->with('info')
            ->where([
                'emp_master_user_id' => $userId,
                'is_status' => Employee::STATUS_ACTIVE,
            ])
            ->one();

        if ($employee !== null) {
            return $employee;
        }

        $user = User::findOne($userId);
        if ($user && !empty($user->username) && self::tableExists('emp_info')) {
            return Employee::find()
                ->joinWith('info')
                ->where([
                    'emp_info.employee_code' => $user->username,
                    'emp_master.is_status' => Employee::STATUS_ACTIVE,
                ])
                ->one();
        }

        return null;
    }

    /**
     * Builds complete Student Dashboard dataset for a given StuMaster record.
     */
    public static function buildStudentDashboard(StuMaster $student): array
    {
        $course = ($student->stu_master_course_id && self::tableExists('courses'))
            ? Course::findOne((int) $student->stu_master_course_id)
            : null;
        $batch = ($student->stu_master_batch_id && self::tableExists('batches'))
            ? Batch::findOne((int) $student->stu_master_batch_id)
            : null;
        $section = ($student->stu_master_section_id && self::tableExists('sections'))
            ? Section::findOne((int) $student->stu_master_section_id)
            : null;

        // 1. Attendance Summary & Subject-wise Breakdown
        $attendanceStats = [
            'total' => 0,
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'excused' => 0,
            'percentage' => 0.0,
            'bySubject' => [],
            'recent' => [],
        ];

        if (self::tableExists('student_attendance')) {
            $attRows = (new Query())
                ->select([
                    'a.subject_id',
                    'a.status',
                    'a.attendance_date',
                    'subject_name' => 's.name',
                ])
                ->from(['a' => 'student_attendance'])
                ->leftJoin(['s' => 'subjects'], 's.id = a.subject_id')
                ->where(['a.student_id' => (int) $student->stu_master_id])
                ->orderBy(['a.attendance_date' => SORT_DESC, 'a.id' => SORT_DESC])
                ->all();

            $bySub = [];
            foreach ($attRows as $idx => $row) {
                $st = (string) $row['status'];
                $attendanceStats['total']++;
                if (isset($attendanceStats[$st])) {
                    $attendanceStats[$st]++;
                }
                $subKey = (int) $row['subject_id'];
                if (!isset($bySub[$subKey])) {
                    $bySub[$subKey] = [
                        'subject_name' => $row['subject_name'] ?: ('Subject #' . $subKey),
                        'total' => 0,
                        'attended' => 0,
                        'absent' => 0,
                        'percentage' => 0.0,
                    ];
                }
                $bySub[$subKey]['total']++;
                if (in_array($st, [StudentAttendance::STATUS_PRESENT, StudentAttendance::STATUS_LATE, StudentAttendance::STATUS_EXCUSED], true)) {
                    $bySub[$subKey]['attended']++;
                } else {
                    $bySub[$subKey]['absent']++;
                }

                if ($idx < 8) {
                    $attendanceStats['recent'][] = $row;
                }
            }

            foreach ($bySub as $k => $v) {
                $bySub[$k]['percentage'] = $v['total'] > 0 ? round(($v['attended'] / $v['total']) * 100, 1) : 0.0;
            }
            $attendedTotal = $attendanceStats['present'] + $attendanceStats['late'] + $attendanceStats['excused'];
            $attendanceStats['percentage'] = $attendanceStats['total'] > 0
                ? round(($attendedTotal / $attendanceStats['total']) * 100, 1)
                : 0.0;
            $attendanceStats['bySubject'] = array_values($bySub);
        }

        // 2. Weekly & Today's Class Timetable
        $todayDay = (int) date('N');
        $todayStr = date('Y-m-d');
        $todayClasses = [];
        $weeklyByDay = [];
        foreach (CoachingTimetable::dayOptions() as $dNum => $dName) {
            $weeklyByDay[$dNum] = [];
        }
        $totalWeeklyClasses = 0;

        if (self::tableExists('coaching_timetable') && $student->stu_master_batch_id) {
            $ttQuery = CoachingTimetable::find()
                ->with(['subject', 'employee.info', 'section'])
                ->where([
                    'status' => CoachingTimetable::STATUS_ACTIVE,
                    'batch_id' => (int) $student->stu_master_batch_id,
                ])
                ->andWhere(['<=', 'effective_from', $todayStr])
                ->andWhere(['or', ['effective_to' => null], ['>=', 'effective_to', $todayStr]])
                ->orderBy(['day_of_week' => SORT_ASC, 'start_time' => SORT_ASC]);

            if ($student->stu_master_course_id) {
                $ttQuery->andWhere(['course_id' => (int) $student->stu_master_course_id]);
            }
            if ($student->stu_master_section_id) {
                $ttQuery->andWhere(['or', ['section_id' => null], ['section_id' => (int) $student->stu_master_section_id]]);
            } else {
                $ttQuery->andWhere(['section_id' => null]);
            }

            foreach ($ttQuery->all() as $slot) {
                $d = (int) $slot->day_of_week;
                $weeklyByDay[$d][] = $slot;
                $totalWeeklyClasses++;
                if ($d === $todayDay) {
                    $todayClasses[] = $slot;
                }
            }
        }

        // 3. Online Exams & Attempt Results
        $examData = [
            'availableExams' => [],
            'attemptsByExam' => [],
            'submittedAttempts' => [],
            'openCount' => 0,
            'submittedCount' => 0,
            'avgPercentage' => 0.0,
        ];

        if (self::tableExists('exams') && self::tableExists('exam_attempts')) {
            $exQuery = Exam::find()
                ->with(['subject', 'course', 'batch'])
                ->where(['status' => Exam::STATUS_PUBLISHED])
                ->orderBy(['start_time' => SORT_DESC, 'id' => SORT_DESC]);

            if ($student->stu_master_course_id) {
                $exQuery->andWhere(['or', ['course_id' => (int) $student->stu_master_course_id], ['course_id' => null]]);
            } else {
                $exQuery->andWhere(['course_id' => null]);
            }
            if ($student->stu_master_batch_id) {
                $exQuery->andWhere(['or', ['batch_id' => (int) $student->stu_master_batch_id], ['batch_id' => null]]);
            } else {
                $exQuery->andWhere(['batch_id' => null]);
            }
            if ($student->stu_master_section_id) {
                $exQuery->andWhere(['or', ['section_id' => (int) $student->stu_master_section_id], ['section_id' => null]]);
            } else {
                $exQuery->andWhere(['section_id' => null]);
            }

            $examData['availableExams'] = $exQuery->limit(10)->all();

            $attemptCond = ['or', ['stu_master_id' => (int) $student->stu_master_id]];
            if ($student->stu_master_user_id) {
                $attemptCond[] = ['user_id' => (int) $student->stu_master_user_id];
            }

            $attempts = ExamAttempt::find()
                ->with('exam.subject')
                ->where($attemptCond)
                ->orderBy(['id' => SORT_DESC])
                ->all();

            $pctSum = 0.0;
            foreach ($attempts as $att) {
                $examData['attemptsByExam'][(int) $att->exam_id] = $att;
                if ($att->status === ExamAttempt::STATUS_SUBMITTED) {
                    $examData['submittedAttempts'][] = $att;
                    $pctSum += (float) $att->percentage;
                }
            }
            $examData['submittedCount'] = count($examData['submittedAttempts']);
            $examData['avgPercentage'] = $examData['submittedCount'] > 0
                ? round($pctSum / $examData['submittedCount'], 1)
                : 0.0;

            foreach ($examData['availableExams'] as $ex) {
                $hasSubmitted = isset($examData['attemptsByExam'][(int) $ex->id])
                    && $examData['attemptsByExam'][(int) $ex->id]->status === ExamAttempt::STATUS_SUBMITTED;
                if (!$hasSubmitted && in_array($ex->getAvailabilityState(), ['open', 'upcoming'], true)) {
                    $examData['openCount']++;
                }
            }
        }

        // 4. Student Fee Accounts, Pending Demands & Confirmed Receipts
        $feeData = [
            'accounts' => [],
            'openDemands' => [],
            'recentReceipts' => [],
            'totals' => [
                'net_payable' => 0.0,
                'net_paid' => 0.0,
                'outstanding' => 0.0,
                'overdue' => 0.0,
                'advance_credit' => 0.0,
            ],
        ];

        if (self::tableExists('student_fee_accounts')) {
            $accounts = StudentFeeAccount::find()
                ->with(['structure', 'course', 'batch'])
                ->where(['student_id' => (int) $student->stu_master_id])
                ->andWhere(['<>', 'status', StudentFeeAccount::STATUS_CANCELLED])
                ->orderBy(['id' => SORT_DESC])
                ->all();

            foreach ($accounts as $acc) {
                $ledger = FeeLedgerService::computeAccountLedger($acc);
                $t = $ledger['totals'];
                $feeData['accounts'][] = [
                    'account' => $acc,
                    'totals' => $t,
                ];
                $feeData['totals']['net_payable'] += $t['net_payable'];
                $feeData['totals']['net_paid'] += $t['net_allocated'];
                $feeData['totals']['outstanding'] += $t['outstanding'];
                $feeData['totals']['overdue'] += $t['overdue'];
                $feeData['totals']['advance_credit'] += $t['advance_credit'];

                foreach ($ledger['demands'] as $dState) {
                    if ($dState['outstanding'] > 0.009) {
                        $feeData['openDemands'][] = $dState;
                    }
                }
                foreach ($ledger['payments'] as $pState) {
                    if ($pState['payment']->payment_status === 'SUCCESS') {
                        $feeData['recentReceipts'][] = $pState;
                    }
                }
            }

            usort($feeData['openDemands'], static function (array $a, array $b): int {
                return strcmp((string) $a['demand']->due_date, (string) $b['demand']->due_date);
            });
        }

        // 5. Student Birthdays (Today & Upcoming 30 days)
        $todayBirthdays = [];
        $upcomingBirthdays = [];
        if (self::tableExists('stu_info') && self::tableExists('stu_master')) {
            $stuDobRows = (new Query())
                ->select([
                    'id' => 'm.stu_master_id',
                    'first_name' => 'i.stu_first_name',
                    'last_name' => 'i.stu_last_name',
                    'dob' => 'i.stu_dob',
                ])
                ->from(['m' => 'stu_master'])
                ->innerJoin(['i' => 'stu_info'], 'i.stu_info_id = m.stu_master_stu_info_id')
                ->where(['m.is_status' => StuMaster::STATUS_ACTIVE])
                ->andWhere(['not', ['i.stu_dob' => null]])
                ->all();

            $todayMd = date('m-d');
            $todayMid = strtotime(date('Y-m-d'));
            $currentYear = (int) date('Y');

            foreach ($stuDobRows as $row) {
                $ts = strtotime((string) $row['dob']);
                if ($ts === false) {
                    continue;
                }
                $md = date('m-d', $ts);
                $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
                $item = [
                    'name' => $fullName !== '' ? $fullName : ('Student #' . $row['id']),
                    'dateLabel' => date('d M', $ts),
                ];
                if ($md === $todayMd) {
                    $todayBirthdays[] = $item;
                } else {
                    $nextTs = strtotime($currentYear . '-' . $md);
                    if ($nextTs < $todayMid) {
                        $nextTs = strtotime(($currentYear + 1) . '-' . $md);
                    }
                    $daysAway = (int) round(($nextTs - $todayMid) / 86400);
                    if ($daysAway > 0 && $daysAway <= 30) {
                        $item['daysAway'] = $daysAway;
                        $upcomingBirthdays[] = $item;
                    }
                }
            }
            usort($upcomingBirthdays, static function ($a, $b) {
                return $a['daysAway'] <=> $b['daysAway'];
            });
        }

        // 6. Holidays (fetched from Academic Holiday submodule if table exists; never hardcoded)
        $holidays = [];
        if (self::tableExists('holidays')) {
            $holidays = \app\modules\academic\models\Holiday::fetchForYear((int) date('Y'), true, true);
        }

        // 7. Notices
        $notices = [];
        if (self::tableExists('notices')) {
            if (!empty($student->stu_master_user_id)) {
                $notices = \app\modules\notice\models\Notice::fetchLatestForUser((int) $student->stu_master_user_id, 5);
            } else {
                $notices = \app\modules\notice\models\Notice::fetchForAudiences([
                    \app\modules\notice\models\Notice::AUDIENCE_ALL,
                    \app\modules\notice\models\Notice::AUDIENCE_STUDENTS,
                ], 5);
            }
        }

        $lastAttendanceDate = !empty($attendanceStats['recent'][0]['attendance_date'])
            ? $attendanceStats['recent'][0]['attendance_date']
            : null;

        return [
            'student' => $student,
            'info' => $student->info,
            'course' => $course,
            'batch' => $batch,
            'section' => $section,
            'attendance' => $attendanceStats,
            'lastAttendanceDate' => $lastAttendanceDate,
            'todayClasses' => $todayClasses,
            'weeklyByDay' => $weeklyByDay,
            'totalWeeklyClasses' => $totalWeeklyClasses,
            'exams' => $examData,
            'fees' => $feeData,
            'birthdays' => [
                'today' => $todayBirthdays,
                'upcoming' => $upcomingBirthdays,
            ],
            'holidays' => $holidays,
            'notices' => $notices,
        ];
    }

    /**
     * Builds complete Employee / Faculty Dashboard dataset for a given Employee record.
     */
    public static function buildEmployeeDashboard(Employee $employee): array
    {
        $empId = (int) $employee->emp_master_id;
        $empUserId = $employee->emp_master_user_id ? (int) $employee->emp_master_user_id : null;
        $todayDay = (int) date('N');
        $todayStr = date('Y-m-d');

        // 1. Today's & Weekly Teaching Schedule
        $todayClasses = [];
        $weeklyByDay = [];
        foreach (CoachingTimetable::dayOptions() as $dNum => $dName) {
            $weeklyByDay[$dNum] = [];
        }
        $weeklyMinutes = 0;
        $todayMinutes = 0;
        $totalWeeklyClasses = 0;

        if (self::tableExists('coaching_timetable')) {
            $slots = CoachingTimetable::find()
                ->with(['course', 'batch', 'section', 'subject'])
                ->where([
                    'employee_id' => $empId,
                    'status' => CoachingTimetable::STATUS_ACTIVE,
                ])
                ->andWhere(['<=', 'effective_from', $todayStr])
                ->andWhere(['or', ['effective_to' => null], ['>=', 'effective_to', $todayStr]])
                ->orderBy(['day_of_week' => SORT_ASC, 'start_time' => SORT_ASC])
                ->all();

            foreach ($slots as $slot) {
                $d = (int) $slot->day_of_week;
                $mins = $slot->getDurationMinutes();
                $weeklyByDay[$d][] = $slot;
                $totalWeeklyClasses++;
                $weeklyMinutes += $mins;
                if ($d === $todayDay) {
                    $todayClasses[] = $slot;
                    $todayMinutes += $mins;
                }
            }
        }

        // 2. Assigned Subjects, Sections & Student Counts
        $assignedClasses = [];
        $uniqueSections = [];
        $totalStudentsTaught = 0;

        if (self::tableExists('subject_assign')) {
            $assignments = SubjectAssign::find()
                ->with(['course', 'batch', 'section'])
                ->where(['employ_master_id' => $empId])
                ->orderBy(['course_id' => SORT_ASC, 'Batch_id' => SORT_ASC, 'section_id' => SORT_ASC])
                ->all();

            foreach ($assignments as $asgn) {
                $secId = (int) $asgn->section_id;
                $stuCount = 0;
                if ($secId && self::tableExists('stu_master')) {
                    $stuCount = (int) StuMaster::find()
                        ->where([
                            'stu_master_section_id' => $secId,
                            'is_status' => StuMaster::STATUS_ACTIVE,
                        ])
                        ->count();
                    if (!isset($uniqueSections[$secId])) {
                        $uniqueSections[$secId] = true;
                        $totalStudentsTaught += $stuCount;
                    }
                }

                $subjectObj = null;
                if (self::tableExists('subjects')) {
                    $subjectObj = Subject::find()
                        ->where(['course_id' => $asgn->course_id])
                        ->andWhere([
                            'or',
                            ['code' => $asgn->subject_code],
                            ['id' => ctype_digit((string) $asgn->subject_code) ? (int) $asgn->subject_code : null],
                        ])
                        ->one();
                }

                $assignedClasses[] = [
                    'assignment' => $asgn,
                    'subject' => $subjectObj,
                    'studentCount' => $stuCount,
                ];
            }
        }

        // 3. Attendance Sessions Marked by Employee
        $markedSessionsCount = 0;
        $recentMarkedSessions = [];

        if ($empUserId && self::tableExists('student_attendance')) {
            $rows = (new Query())
                ->select([
                    'section_id' => 'a.section_id',
                    'section_name' => 'sec.name',
                    'subject_id' => 'a.subject_id',
                    'subject_name' => 'sub.name',
                    'attendance_date' => 'a.attendance_date',
                    'total_count' => new Expression('COUNT(*)'),
                    'present_count' => new Expression("SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END)"),
                    'absent_count' => new Expression("SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END)"),
                ])
                ->from(['a' => 'student_attendance'])
                ->leftJoin(['sec' => 'sections'], 'sec.id = a.section_id')
                ->leftJoin(['sub' => 'subjects'], 'sub.id = a.subject_id')
                ->where(['a.marked_by' => $empUserId])
                ->groupBy(['a.section_id', 'sec.name', 'a.subject_id', 'sub.name', 'a.attendance_date'])
                ->orderBy(['a.attendance_date' => SORT_DESC])
                ->all();

            $markedSessionsCount = count($rows);
            $recentMarkedSessions = array_slice($rows, 0, 8);
        }

        // 4. Online Exams Created by Employee
        $createdExams = [];
        if ($empUserId && self::tableExists('exams')) {
            $createdExams = Exam::find()
                ->with(['course', 'batch', 'subject'])
                ->where(['created_by' => $empUserId])
                ->orderBy(['id' => SORT_DESC])
                ->limit(6)
                ->all();
        }

        // 5. Team Birthdays (Today & Upcoming 30 days)
        $todayBirthdays = [];
        $upcomingBirthdays = [];
        if (self::tableExists('emp_info') && self::tableExists('emp_master')) {
            $empDobRows = (new Query())
                ->select([
                    'id' => 'm.emp_master_id',
                    'first_name' => 'i.emp_first_name',
                    'last_name' => 'i.emp_last_name',
                    'designation' => 'i.designation',
                    'dob' => 'i.emp_dob',
                ])
                ->from(['m' => 'emp_master'])
                ->innerJoin(['i' => 'emp_info'], 'i.emp_info_id = m.emp_master_emp_info_id')
                ->where(['m.is_status' => Employee::STATUS_ACTIVE])
                ->andWhere(['not', ['i.emp_dob' => null]])
                ->all();

            $todayMd = date('m-d');
            $todayMid = strtotime(date('Y-m-d'));
            $currentYear = (int) date('Y');

            foreach ($empDobRows as $row) {
                $ts = strtotime((string) $row['dob']);
                if ($ts === false) {
                    continue;
                }
                $md = date('m-d', $ts);
                $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
                $item = [
                    'name' => $fullName !== '' ? $fullName : ('Employee #' . $row['id']),
                    'designation' => $row['designation'] ?: '',
                    'dateLabel' => date('d M', $ts),
                ];
                if ($md === $todayMd) {
                    $todayBirthdays[] = $item;
                } else {
                    $nextTs = strtotime($currentYear . '-' . $md);
                    if ($nextTs < $todayMid) {
                        $nextTs = strtotime(($currentYear + 1) . '-' . $md);
                    }
                    $daysAway = (int) round(($nextTs - $todayMid) / 86400);
                    if ($daysAway > 0 && $daysAway <= 30) {
                        $item['daysAway'] = $daysAway;
                        $upcomingBirthdays[] = $item;
                    }
                }
            }
            usort($upcomingBirthdays, static function ($a, $b) {
                return $a['daysAway'] <=> $b['daysAway'];
            });
        }

        // 6. Active Courses & Student Counts
        $coursesSummary = [];
        if (self::tableExists('courses')) {
            $courseRows = Course::find()->orderBy(['name' => SORT_ASC])->all();
            $countsByCourse = [];
            if (self::tableExists('stu_master')) {
                $stuCounts = (new Query())
                    ->select(['course_id' => 'stu_master_course_id', 'cnt' => new Expression('COUNT(*)')])
                    ->from('stu_master')
                    ->where(['is_status' => StuMaster::STATUS_ACTIVE])
                    ->andWhere(['not', ['stu_master_course_id' => null]])
                    ->groupBy(['stu_master_course_id'])
                    ->all();
                foreach ($stuCounts as $sc) {
                    $countsByCourse[(int) $sc['course_id']] = (int) $sc['cnt'];
                }
            }
            foreach ($courseRows as $c) {
                $coursesSummary[] = [
                    'id' => (int) $c->id,
                    'name' => $c->name,
                    'code' => $c->code,
                    'students' => $countsByCourse[(int) $c->id] ?? 0,
                ];
            }
        }

        // 7. Holidays (fetched from Academic Holiday submodule if table exists; never hardcoded)
        $holidays = [];
        if (self::tableExists('holidays')) {
            $holidays = \app\modules\academic\models\Holiday::fetchForYear((int) date('Y'), true, true);
        }

        // 8. Notices
        $notices = [];
        if (self::tableExists('notices')) {
            if ($empUserId) {
                $notices = \app\modules\notice\models\Notice::fetchLatestForUser($empUserId, 5);
            } else {
                $notices = \app\modules\notice\models\Notice::fetchForAudiences([
                    \app\modules\notice\models\Notice::AUDIENCE_ALL,
                    \app\modules\notice\models\Notice::AUDIENCE_EMPLOYEES,
                ], 5);
            }
        }

        return [
            'employee' => $employee,
            'info' => $employee->info,
            'todayClasses' => $todayClasses,
            'weeklyByDay' => $weeklyByDay,
            'stats' => [
                'todayClasses' => count($todayClasses),
                'todayHours' => round($todayMinutes / 60, 1),
                'weeklyClasses' => $totalWeeklyClasses,
                'weeklyHours' => round($weeklyMinutes / 60, 1),
                'assignedSubjects' => count($assignedClasses),
                'studentsTaught' => $totalStudentsTaught,
                'markedSessions' => $markedSessionsCount,
                'examsCreated' => count($createdExams),
            ],
            'assignedClasses' => $assignedClasses,
            'recentMarkedSessions' => $recentMarkedSessions,
            'createdExams' => $createdExams,
            'birthdays' => [
                'today' => $todayBirthdays,
                'upcoming' => $upcomingBirthdays,
            ],
            'coursesSummary' => $coursesSummary,
            'holidays' => $holidays,
            'notices' => $notices,
        ];
    }

    /**
     * Builds live Executive / Admin Dashboard dataset strictly from database records.
     */
    public static function buildAdminDashboard(): array
    {
        $todayStr = date('Y-m-d');
        $todayDay = (int) date('N');
        $monthStart = date('Y-m-01 00:00:00');
        $currentYm = date('Y-m');

        // 1. Students & Course Enrolment
        $totalStudents = 0;
        $studentsThisMonth = 0;
        if (self::tableExists('stu_master')) {
            $totalStudents = (int) StuMaster::find()
                ->where(['is_status' => StuMaster::STATUS_ACTIVE])
                ->count();
            $studentsThisMonth = (int) StuMaster::find()
                ->where(['is_status' => StuMaster::STATUS_ACTIVE])
                ->andWhere(['>=', 'created_at', $monthStart])
                ->count();
        }

        $courses = [];
        if (self::tableExists('courses')) {
            $courseRows = Course::find()->orderBy(['name' => SORT_ASC])->all();
            $countsByCourse = [];
            if (self::tableExists('stu_master')) {
                $stuCounts = (new Query())
                    ->select(['course_id' => 'stu_master_course_id', 'cnt' => new Expression('COUNT(*)')])
                    ->from('stu_master')
                    ->where(['is_status' => StuMaster::STATUS_ACTIVE])
                    ->andWhere(['not', ['stu_master_course_id' => null]])
                    ->groupBy(['stu_master_course_id'])
                    ->all();
                foreach ($stuCounts as $sc) {
                    $countsByCourse[(int) $sc['course_id']] = (int) $sc['cnt'];
                }
            }
            foreach ($courseRows as $c) {
                $courses[] = [
                    'name' => $c->name,
                    'students' => $countsByCourse[(int) $c->id] ?? 0,
                ];
            }
            usort($courses, static fn($a, $b) => $b['students'] <=> $a['students']);
        }

        // 2. Active Staff
        $totalStaff = 0;
        $teachingStaff = 0;
        $nonTeachingStaff = 0;
        if (self::tableExists('emp_master')) {
            $totalStaff = (int) Employee::find()
                ->where(['is_status' => Employee::STATUS_ACTIVE])
                ->count();
            if (self::tableExists('emp_info')) {
                $typeRows = (new Query())
                    ->select(['type' => 'i.employee_type', 'cnt' => new Expression('COUNT(*)')])
                    ->from(['m' => 'emp_master'])
                    ->innerJoin(['i' => 'emp_info'], 'i.emp_info_id = m.emp_master_emp_info_id')
                    ->where(['m.is_status' => Employee::STATUS_ACTIVE])
                    ->groupBy(['i.employee_type'])
                    ->all();
                foreach ($typeRows as $tr) {
                    if ($tr['type'] === 'teaching') {
                        $teachingStaff = (int) $tr['cnt'];
                    } elseif ($tr['type'] === 'non_teaching') {
                        $nonTeachingStaff = (int) $tr['cnt'];
                    }
                }
            }
        }

        // 3. Fees KPI, 6-Month Trend & Recent Payments
        $monthCollected = 0.0;
        $monthPaymentCount = 0;
        $outstandingDues = 0.0;
        $overdueStudentIds = [];

        if (self::tableExists('fee_payments')) {
            $monthRow = (new Query())
                ->select([
                    'total' => new Expression('COALESCE(SUM(amount_paid), 0)'),
                    'cnt' => new Expression('COUNT(*)'),
                ])
                ->from('fee_payments')
                ->where(['payment_status' => FeePayment::STATUS_SUCCESS])
                ->andWhere(['>=', 'payment_date', $monthStart])
                ->one();
            $monthCollected = (float) ($monthRow['total'] ?? 0);
            $monthPaymentCount = (int) ($monthRow['cnt'] ?? 0);
        }

        if (self::tableExists('student_fee_accounts') && self::tableExists('student_fee_demands')) {
            $activeAccounts = StudentFeeAccount::find()
                ->where(['status' => StudentFeeAccount::STATUS_ACTIVE])
                ->all();
            foreach ($activeAccounts as $acc) {
                $ledger = FeeLedgerService::computeAccountLedger($acc);
                $outstandingDues += (float) ($ledger['totals']['outstanding'] ?? 0);
                if (($ledger['totals']['overdue'] ?? 0) > 0.009) {
                    $overdueStudentIds[(int) $acc->student_id] = true;
                }
            }
        }

        $monthBuckets = [];
        for ($i = 5; $i >= 0; $i--) {
            $ts = strtotime("-{$i} months", strtotime(date('Y-m-01')));
            $ym = date('Y-m', $ts);
            $monthBuckets[$ym] = [
                'label' => date('M', $ts),
                'billed' => 0.0,
                'collected' => 0.0,
            ];
        }
        $windowStart = array_key_first($monthBuckets) . '-01';
        $windowEnd = date('Y-m-t');

        if (self::tableExists('student_fee_demands')) {
            $billedRows = (new Query())
                ->select([
                    'ym' => new Expression("DATE_FORMAT(due_date, '%Y-%m')"),
                    'total' => new Expression('COALESCE(SUM(demand_amount), 0)'),
                ])
                ->from('student_fee_demands')
                ->where(['status' => 'ACTIVE'])
                ->andWhere(['between', 'due_date', $windowStart, $windowEnd])
                ->groupBy([new Expression("DATE_FORMAT(due_date, '%Y-%m')")])
                ->all();
            foreach ($billedRows as $br) {
                if (isset($monthBuckets[$br['ym']])) {
                    $monthBuckets[$br['ym']]['billed'] = (float) $br['total'];
                }
            }
        }

        if (self::tableExists('fee_payments')) {
            $colRows = (new Query())
                ->select([
                    'ym' => new Expression("DATE_FORMAT(payment_date, '%Y-%m')"),
                    'total' => new Expression('COALESCE(SUM(amount_paid), 0)'),
                ])
                ->from('fee_payments')
                ->where(['payment_status' => FeePayment::STATUS_SUCCESS])
                ->andWhere(['between', 'payment_date', $windowStart . ' 00:00:00', $windowEnd . ' 23:59:59'])
                ->groupBy([new Expression("DATE_FORMAT(payment_date, '%Y-%m')")])
                ->all();
            foreach ($colRows as $cr) {
                if (isset($monthBuckets[$cr['ym']])) {
                    $monthBuckets[$cr['ym']]['collected'] = (float) $cr['total'];
                }
            }
        }

        $trendBilledTotal = array_sum(array_column($monthBuckets, 'billed'));
        $trendCollectedTotal = array_sum(array_column($monthBuckets, 'collected'));

        $recentPayments = [];
        if (self::tableExists('fee_payments')) {
            $pRows = FeePayment::find()
                ->with(['account.student.info', 'account.course'])
                ->orderBy(['payment_date' => SORT_DESC, 'id' => SORT_DESC])
                ->limit(5)
                ->all();
            foreach ($pRows as $p) {
                $stuName = ($p->account && $p->account->student && $p->account->student->info && $p->account->student->info->fullName)
                    ? $p->account->student->info->fullName
                    : ($p->account ? ('Student #' . $p->account->student_id) : 'Unknown');
                $courseName = ($p->account && $p->account->course) ? $p->account->course->name : '-';
                $st = 'pending';
                if ($p->payment_status === FeePayment::STATUS_SUCCESS) {
                    $st = 'paid';
                } elseif (in_array($p->payment_status, [FeePayment::STATUS_FAILED, FeePayment::STATUS_REVERSED], true)) {
                    $st = 'failed';
                }
                $recentPayments[] = [
                    'receipt' => $p->receipt_no ?: ('PAY-' . $p->id),
                    'student' => $stuName,
                    'course' => $courseName,
                    'amount' => (float) $p->amount_paid,
                    'mode' => str_replace('_', ' ', (string) $p->payment_mode),
                    'date' => $p->payment_date ? Yii::$app->formatter->asDatetime($p->payment_date, 'php:d M, h:i A') : '-',
                    'status' => $st,
                ];
            }
        }

        // 4. Today's Attendance, Running Classes & Published Exams Today
        $attPresent = 0;
        $attAbsent = 0;
        $attLateExcused = 0;
        if (self::tableExists('student_attendance')) {
            $attRows = (new Query())
                ->select(['status', 'cnt' => new Expression('COUNT(*)')])
                ->from('student_attendance')
                ->where(['attendance_date' => $todayStr])
                ->groupBy(['status'])
                ->all();
            foreach ($attRows as $ar) {
                $cnt = (int) $ar['cnt'];
                if ($ar['status'] === StudentAttendance::STATUS_PRESENT) {
                    $attPresent += $cnt;
                } elseif ($ar['status'] === StudentAttendance::STATUS_ABSENT) {
                    $attAbsent += $cnt;
                } elseif (in_array($ar['status'], [StudentAttendance::STATUS_LATE, StudentAttendance::STATUS_EXCUSED], true)) {
                    $attLateExcused += $cnt;
                }
            }
        }

        $classesRunning = 0;
        if (self::tableExists('coaching_timetable')) {
            $classesRunning = (int) CoachingTimetable::find()
                ->where([
                    'status' => CoachingTimetable::STATUS_ACTIVE,
                    'day_of_week' => $todayDay,
                ])
                ->andWhere(['<=', 'effective_from', $todayStr])
                ->andWhere(['or', ['effective_to' => null], ['>=', 'effective_to', $todayStr]])
                ->count();
        }

        $examsToday = 0;
        $draftExamsCount = 0;
        if (self::tableExists('exams')) {
            $examsToday = (int) Exam::find()
                ->where(['status' => Exam::STATUS_PUBLISHED])
                ->andWhere(['or', ['start_time' => null], ['<=', new Expression('DATE(start_time)'), $todayStr]])
                ->andWhere(['or', ['end_time' => null], ['>=', new Expression('DATE(end_time)'), $todayStr]])
                ->count();
            $draftExamsCount = (int) Exam::find()
                ->where(['status' => Exam::STATUS_DRAFT])
                ->count();
        }

        // 5. Admissions Pipeline
        $enqTotal = 0;
        $enqNew = 0;
        $appTotal = 0;
        $appPending = 0;
        $appEnrolled = 0;
        if (self::tableExists('admission_enquiries')) {
            $enqTotal = (int) (new Query())->from('admission_enquiries')->count();
            $enqNew = (int) (new Query())->from('admission_enquiries')->where(['status' => 'new'])->count();
        }
        if (self::tableExists('admission_applications')) {
            $appTotal = (int) (new Query())->from('admission_applications')->count();
            $appPending = (int) (new Query())->from('admission_applications')->where(['status' => 'pending'])->count();
            $appEnrolled = (int) (new Query())->from('admission_applications')->where(['status' => 'enrolled'])->count();
        }

        // 6. Needs Attention (live DB counts only)
        $attention = [
            [
                'icon' => 'triangle-exclamation',
                'tone' => 'rose',
                'title' => 'Overdue fee accounts',
                'sub' => 'Students with past-due installments',
                'count' => count($overdueStudentIds),
                'route' => ['/fees/default/defaulters'],
            ],
            [
                'icon' => 'user-clock',
                'tone' => 'amber',
                'title' => 'Applications awaiting review',
                'sub' => 'Pending admission decisions',
                'count' => $appPending,
                'route' => ['/admission/application/index'],
            ],
            [
                'icon' => 'inbox',
                'tone' => 'sky',
                'title' => 'New admission enquiries',
                'sub' => 'Leads waiting for follow-up',
                'count' => $enqNew,
                'route' => ['/admission/enquiry/index'],
            ],
            [
                'icon' => 'file-circle-question',
                'tone' => 'indigo',
                'title' => 'Exams not yet published',
                'sub' => 'Exams currently in draft status',
                'count' => $draftExamsCount,
                'route' => ['/exam/exam/index'],
            ],
        ];

        // 7. Recent Activity (merged from live DB records)
        $events = [];
        if (self::tableExists('fee_payments')) {
            $latestPayments = FeePayment::find()
                ->with(['account.student.info'])
                ->where(['payment_status' => FeePayment::STATUS_SUCCESS])
                ->orderBy(['payment_date' => SORT_DESC, 'id' => SORT_DESC])
                ->limit(3)
                ->all();
            foreach ($latestPayments as $lp) {
                $ts = strtotime((string) ($lp->payment_date ?: $lp->created_at));
                if (!$ts) continue;
                $sName = ($lp->account && $lp->account->student && $lp->account->student->info && $lp->account->student->info->fullName)
                    ? $lp->account->student->info->fullName
                    : 'Student';
                $events[] = [
                    'ts' => $ts,
                    'icon' => 'receipt',
                    'tone' => 'indigo',
                    'who' => 'Accounts',
                    'what' => 'recorded ₹' . number_format((float) $lp->amount_paid) . ' payment from ' . $sName,
                    'time' => Yii::$app->formatter->asRelativeTime($ts),
                ];
            }
        }
        if (self::tableExists('admission_applications')) {
            $latestApps = (new Query())
                ->select(['first_name', 'last_name', 'status', 'created_at'])
                ->from('admission_applications')
                ->orderBy(['id' => SORT_DESC])
                ->limit(3)
                ->all();
            foreach ($latestApps as $la) {
                $ts = strtotime((string) $la['created_at']);
                if (!$ts) continue;
                $name = trim(($la['first_name'] ?? '') . ' ' . ($la['last_name'] ?? ''));
                $events[] = [
                    'ts' => $ts,
                    'icon' => 'user-plus',
                    'tone' => 'green',
                    'who' => 'Admissions',
                    'what' => ($la['status'] === 'enrolled' ? 'enrolled ' : 'received application for ') . ($name ?: 'applicant'),
                    'time' => Yii::$app->formatter->asRelativeTime($ts),
                ];
            }
        }
        if (self::tableExists('exams')) {
            $latestExams = Exam::find()->orderBy(['id' => SORT_DESC])->limit(3)->all();
            foreach ($latestExams as $le) {
                $ts = strtotime((string) ($le->updated_at ?: $le->created_at));
                if (!$ts) continue;
                $events[] = [
                    'ts' => $ts,
                    'icon' => 'file-pen',
                    'tone' => 'sky',
                    'who' => 'Online Exams',
                    'what' => ($le->status === Exam::STATUS_PUBLISHED ? 'published ' : 'created ') . '"' . $le->title . '"',
                    'time' => Yii::$app->formatter->asRelativeTime($ts),
                ];
            }
        }
        if (self::tableExists('stu_master') && self::tableExists('stu_info')) {
            $latestStudents = StuMaster::find()
                ->with('info')
                ->where(['is_status' => StuMaster::STATUS_ACTIVE])
                ->orderBy(['stu_master_id' => SORT_DESC])
                ->limit(3)
                ->all();
            foreach ($latestStudents as $ls) {
                $ts = strtotime((string) $ls->created_at);
                if (!$ts) continue;
                $sName = ($ls->info && $ls->info->fullName) ? $ls->info->fullName : ('Student #' . $ls->stu_master_id);
                $events[] = [
                    'ts' => $ts,
                    'icon' => 'user-graduate',
                    'tone' => 'amber',
                    'who' => 'Students',
                    'what' => 'added student record for ' . $sName,
                    'time' => Yii::$app->formatter->asRelativeTime($ts),
                ];
            }
        }
        usort($events, static fn($a, $b) => $b['ts'] <=> $a['ts']);
        $activity = array_slice($events, 0, 5);

        $kpis = [
            [
                'label' => 'Total students',
                'value' => $totalStudents,
                'format' => 'number',
                'icon' => 'user-graduate',
                'tone' => 'indigo',
                'route' => ['/student/stu-master/index'],
                'foot' => $studentsThisMonth . ' added this month',
            ],
            [
                'label' => 'Active staff',
                'value' => $totalStaff,
                'format' => 'number',
                'icon' => 'user-tie',
                'tone' => 'sky',
                'route' => ['/employee'],
                'foot' => $teachingStaff . ' teaching · ' . $nonTeachingStaff . ' non-teaching',
            ],
            [
                'label' => 'Fees collected · ' . date('M'),
                'value' => $monthCollected,
                'format' => 'money',
                'icon' => 'indian-rupee-sign',
                'tone' => 'green',
                'route' => ['/fees/default/index'],
                'foot' => $monthPaymentCount . ' payment(s) recorded this month',
            ],
            [
                'label' => 'Outstanding dues',
                'value' => $outstandingDues,
                'format' => 'money',
                'icon' => 'hourglass-half',
                'tone' => 'rose',
                'route' => ['/fees/default/defaulters'],
                'foot' => count($overdueStudentIds) . ' student(s) overdue',
            ],
        ];

        return [
            'kpis' => $kpis,
            'feeTrend' => [
                'summary' => [
                    'collected' => $trendCollectedTotal,
                    'billed' => $trendBilledTotal,
                ],
                'months' => array_values($monthBuckets),
            ],
            'attendance' => [
                'present' => $attPresent,
                'absent' => $attAbsent,
                'late' => $attLateExcused,
                'classesRunning' => $classesRunning,
                'examsToday' => $examsToday,
            ],
            'funnel' => [
                ['label' => 'Enquiries', 'count' => $enqTotal],
                ['label' => 'Applications', 'count' => $appTotal],
                ['label' => 'Enrolled', 'count' => $appEnrolled],
            ],
            'courses' => $courses,
            'attention' => $attention,
            'payments' => $recentPayments,
            'activity' => $activity,
        ];
    }

    private static function tableExists(string $tableName): bool
    {
        try {
            return Yii::$app->db->schema->getTableSchema($tableName) !== null;
        } catch (\Throwable $e) {
            return false;
        }
    }
}
