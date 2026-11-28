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

        return [
            'student' => $student,
            'info' => $student->info,
            'course' => $course,
            'batch' => $batch,
            'section' => $section,
            'attendance' => $attendanceStats,
            'todayClasses' => $todayClasses,
            'weeklyByDay' => $weeklyByDay,
            'totalWeeklyClasses' => $totalWeeklyClasses,
            'exams' => $examData,
            'fees' => $feeData,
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
