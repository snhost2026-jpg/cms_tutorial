<?php

declare(strict_types=1);

namespace app\modules\evaluation\controllers;

use app\modules\course\models\Section;
use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\ExamType;
use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\enums\PaperEntryStatus;
use app\modules\evaluation\enums\ResultStatus;
use app\modules\evaluation\models\EvalExamPaper;
use app\modules\evaluation\models\EvalMark;
use app\modules\evaluation\models\EvalMaster;
use app\modules\evaluation\models\EvalMasterSearch;
use app\modules\evaluation\models\EvalResult;
use app\modules\evaluation\services\EvaluationPermissionService;
use app\modules\evaluation\services\MarkSheetService;
use app\modules\evaluation\services\ResultCalculationService;
use app\modules\student\models\StuMaster;
use DomainException;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Admin Evaluation management: Exams list (C), Exam Detail (D), Verify Paper (E), CSV/Print.
 */
class ExamController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'save-paper' => ['POST'],
                    'delete-paper' => ['POST'],
                    'reassign' => ['POST'],
                    'start-marks-entry' => ['POST'],
                    'sync-students' => ['POST'],
                    'verify-submit' => ['POST'],
                    'send-back' => ['POST'],
                    'publish' => ['POST'],
                    'lock' => ['POST'],
                    'unlock' => ['POST'],
                ],
            ],
        ];
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        $uid = Yii::$app->user->isGuest ? 0 : (int) Yii::$app->user->id;
        if (!EvaluationPermissionService::isAdmin($uid)) {
            throw new ForbiddenHttpException('Only administrators can manage evaluation exams.');
        }
        return true;
    }

    /**
     * Screen C: Admin Exams list.
     */
    public function actionIndex(): string
    {
        $searchModel = new EvalMasterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $this->module->pageSize);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'lists' => $this->module->resolveAcademicLists(),
        ]);
    }

    public function actionCreate()
    {
        $model = new EvalMaster();
        $model->exam_type = ExamType::TERM->value;
        $model->status = ExamStatus::DRAFT->value;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Exam created. Add subject papers to configure the exam.');
            return $this->redirect(['view', 'id' => $model->id, 'tab' => 'papers']);
        }

        return $this->render('create', [
            'model' => $model,
            'lists' => $this->module->resolveAcademicLists(),
        ]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findExam($id);
        if ($model->isLocked()) {
            Yii::$app->session->setFlash('error', 'Unlock this exam before editing its details.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Exam updated.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'lists' => $this->module->resolveAcademicLists(),
        ]);
    }

    /**
     * Screen D: Admin Exam detail (tabs: papers, progress, results).
     */
    public function actionView(int $id, string $tab = 'papers', ?int $section_id = null): string
    {
        $exam = $this->findExam($id);
        $validTabs = ['papers', 'progress', 'results'];
        if (!in_array($tab, $validTabs, true)) {
            $tab = 'papers';
        }

        $papers = EvalExamPaper::find()
            ->with(['subject', 'assignedTeacher', 'assignedEmployee.info', 'verifiedByUser'])
            ->where(['exam_id' => (int) $exam->id])
            ->orderBy(['exam_date' => SORT_ASC, 'start_time' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        $lists = $this->module->resolveAcademicLists();
        $teachingStaff = $this->module->resolveTeachingStaffList();
        $progress = $exam->getProgressSummary();

        // Filter subjects to exam's course (or all if subject has no course_id)
        $courseSubjects = [];
        foreach ($lists['subject'] as $subId => $subLabel) {
            $subCourse = $lists['subjectCourseMap'][$subId] ?? 0;
            if ($subCourse === 0 || $subCourse === (int) $exam->course_id) {
                $courseSubjects[$subId] = $subLabel;
            }
        }

        $paperRows = [];
        foreach ($papers as $p) {
            $assign = EvaluationPermissionService::describePaperAssignment($p);
            $counts = $p->getMarkProgressCounts();
            $paperRows[] = [
                'paper' => $p,
                'assignment' => $assign,
                'counts' => $counts,
            ];
        }

        // Active students count for readiness indicator in DRAFT
        $activeStudentCount = (int) StuMaster::find()->where([
            'stu_master_course_id' => (int) $exam->course_id,
            'stu_master_batch_id' => (int) $exam->batch_id,
            'is_status' => StuMaster::STATUS_ACTIVE,
        ])->count();

        $publishPreview = $progress['all_verified'] ? ResultCalculationService::previewPublish($exam) : null;

        // Load Results + individual subject marks when published or locked
        $resultsData = [];
        $examSections = [];
        if ($exam->isPublished() || $exam->isLocked()) {
            [$resultsData, $examSections] = $this->buildResultsMatrix($exam, $papers, $section_id);
        }

        return $this->render('view', [
            'exam' => $exam,
            'tab' => $tab,
            'papers' => $papers,
            'paperRows' => $paperRows,
            'progress' => $progress,
            'activeStudentCount' => $activeStudentCount,
            'courseSubjects' => $courseSubjects,
            'teachingStaff' => $teachingStaff,
            'publishPreview' => $publishPreview,
            'resultsData' => $resultsData,
            'examSections' => $examSections,
            'sectionFilter' => $section_id,
        ]);
    }

    public function actionSavePaper(int $exam_id, ?int $paper_id = null): Response
    {
        $exam = $this->findExam($exam_id);
        if ($exam->isLocked() || $exam->isPublished()) {
            Yii::$app->session->setFlash('error', 'Papers cannot be added or modified after publishing.');
            return $this->redirect(['view', 'id' => $exam->id, 'tab' => 'papers']);
        }

        $paper = $paper_id ? $this->findPaper($paper_id) : new EvalExamPaper(['exam_id' => (int) $exam->id]);
        if ((int) $paper->exam_id !== (int) $exam->id) {
            throw new NotFoundHttpException('Paper does not belong to this exam.');
        }

        $isNew = $paper->isNewRecord;
        if ($paper->load(Yii::$app->request->post()) && $paper->save()) {
            if (!$isNew && !$exam->isDraft()) {
                // Re-sync existing mark pass/fail statuses if pass_marks changed
                foreach ($paper->marks as $m) {
                    $m->populateRelation('paper', $paper);
                    $newPass = $m->computeIsPass($paper);
                    if ($m->is_pass !== $newPass) {
                        $m->is_pass = $newPass;
                        $m->save(false, ['is_pass']);
                    }
                }
            }
            Yii::$app->session->setFlash('success', $isNew ? 'Subject paper added.' : 'Subject paper updated.');
        } else {
            $first = $paper->getFirstErrors();
            Yii::$app->session->setFlash('error', reset($first) ?: 'Could not save paper.');
        }

        return $this->redirect(['view', 'id' => $exam->id, 'tab' => 'papers']);
    }

    public function actionDeletePaper(int $id): Response
    {
        $paper = $this->findPaper($id);
        $exam = $paper->exam;
        if (!$exam || !$exam->isDraft()) {
            Yii::$app->session->setFlash('error', 'Papers can only be deleted while the exam is in Draft.');
            return $this->redirect(['view', 'id' => (int) $paper->exam_id, 'tab' => 'papers']);
        }

        EvalMark::deleteAll(['paper_id' => (int) $paper->id]);
        $paper->delete();
        Yii::$app->session->setFlash('success', 'Paper removed.');
        return $this->redirect(['view', 'id' => (int) $exam->id, 'tab' => 'papers']);
    }

    public function actionReassign(int $exam_id): Response
    {
        $exam = $this->findExam($exam_id);
        $paperIds = (array) Yii::$app->request->post('paper_ids', []);
        $teacherRaw = Yii::$app->request->post('assigned_teacher_id', '');
        $resetDefault = (string) Yii::$app->request->post('reset_default', '') === '1';

        if (empty($paperIds)) {
            Yii::$app->session->setFlash('error', 'Select at least one paper to reassign.');
            return $this->redirect(['view', 'id' => $exam->id, 'tab' => 'papers']);
        }

        $newTeacherId = ($resetDefault || $teacherRaw === '' || $teacherRaw === null) ? null : (int) $teacherRaw;

        // Scope strictly to papers belonging to this exam
        $validIds = EvalExamPaper::find()
            ->select('id')
            ->where(['exam_id' => (int) $exam->id, 'id' => array_map('intval', $paperIds)])
            ->column();

        try {
            $cnt = MarkSheetService::reassignPapers($validIds, $newTeacherId, (int) Yii::$app->user->id);
            $msg = $newTeacherId === null
                ? "Reset {$cnt} paper(s) back to default subject-teacher mapping."
                : "Reassigned {$cnt} paper(s). The new teacher can see them immediately.";
            Yii::$app->session->setFlash('success', $msg);
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $exam->id, 'tab' => 'papers']);
    }

    public function actionStartMarksEntry(int $id): Response
    {
        $exam = $this->findExam($id);
        try {
            $res = MarkSheetService::generateMarkSheet($exam, (int) Yii::$app->user->id);
            Yii::$app->session->setFlash(
                'success',
                "Marks entry started. Generated {$res['created']} mark row(s) for {$res['students']} active student(s) across {$res['papers']} paper(s)."
            );
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $exam->id, 'tab' => 'papers']);
    }

    public function actionSyncStudents(int $id): Response
    {
        $exam = $this->findExam($id);
        try {
            $res = MarkSheetService::generateMarkSheet($exam, (int) Yii::$app->user->id);
            Yii::$app->session->setFlash(
                'success',
                $res['created'] > 0
                    ? "Synced {$res['created']} missing student mark row(s) without modifying existing marks."
                    : 'All active students already have rows on the mark sheet.'
            );
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $exam->id, 'tab' => 'papers']);
    }

    /**
     * Screen E: Admin Verify paper read-only review + summary stats.
     */
    public function actionVerify(int $paper_id): string
    {
        $paper = $this->findPaper($paper_id);
        $marks = EvalMark::find()
            ->alias('m')
            ->with(['student.info', 'section', 'enteredByUser', 'updatedByUser'])
            ->leftJoin('stu_master sm', 'sm.stu_master_id = m.student_id')
            ->leftJoin('stu_info si', 'si.stu_info_id = sm.stu_master_stu_info_id')
            ->where(['m.paper_id' => (int) $paper->id])
            ->orderBy(['si.stu_unique_id' => SORT_ASC, 'si.stu_first_name' => SORT_ASC, 'm.student_id' => SORT_ASC])
            ->all();

        $presentScores = [];
        $absentCount = 0;
        $failCount = 0;
        $pendingCount = 0;
        foreach ($marks as $m) {
            $st = (int) $m->mark_status;
            if ($st === MarkStatus::PENDING->value) {
                $pendingCount++;
            } elseif ($st === MarkStatus::ABSENT->value) {
                $absentCount++;
            } elseif ($st === MarkStatus::PRESENT->value && $m->marks_obtained !== null) {
                $presentScores[] = (float) $m->marks_obtained + (float) $m->grace_marks;
                if ($m->is_pass === 0) {
                    $failCount++;
                }
            }
        }

        $stats = [
            'highest' => !empty($presentScores) ? max($presentScores) : null,
            'lowest' => !empty($presentScores) ? min($presentScores) : null,
            'average' => !empty($presentScores) ? round(array_sum($presentScores) / count($presentScores), 2) : null,
            'absent' => $absentCount,
            'fail' => $failCount,
            'pending' => $pendingCount,
            'present' => count($presentScores),
            'total' => count($marks),
        ];

        return $this->render('verify', [
            'paper' => $paper,
            'exam' => $paper->exam,
            'marks' => $marks,
            'stats' => $stats,
            'assignment' => EvaluationPermissionService::describePaperAssignment($paper),
        ]);
    }

    public function actionVerifySubmit(int $paper_id): Response
    {
        $paper = $this->findPaper($paper_id);
        try {
            MarkSheetService::verifyPaper($paper, (int) Yii::$app->user->id);
            Yii::$app->session->setFlash('success', 'Paper verified.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
            return $this->redirect(['verify', 'paper_id' => $paper->id]);
        }

        return $this->redirect(['view', 'id' => (int) $paper->exam_id, 'tab' => 'papers']);
    }

    public function actionSendBack(int $paper_id): Response
    {
        $paper = $this->findPaper($paper_id);
        $remark = (string) Yii::$app->request->post('remark', '');

        try {
            MarkSheetService::sendBackPaper($paper, (int) Yii::$app->user->id, $remark);
            Yii::$app->session->setFlash('success', 'Paper sent back to the teacher with your remark.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
            return $this->redirect(['verify', 'paper_id' => $paper->id]);
        }

        return $this->redirect(['view', 'id' => (int) $paper->exam_id, 'tab' => 'papers']);
    }

    public function actionPublish(int $id): Response
    {
        $exam = $this->findExam($id);
        try {
            $summary = ResultCalculationService::publishExam($exam, (int) Yii::$app->user->id);
            Yii::$app->session->setFlash(
                'success',
                "Results published for {$summary['total']} student(s): {$summary['pass']} Pass, {$summary['fail']} Fail, {$summary['absent']} Absent, {$summary['withheld']} Withheld."
            );
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $exam->id, 'tab' => 'results']);
    }

    public function actionLock(int $id): Response
    {
        $exam = $this->findExam($id);
        try {
            MarkSheetService::lockExam($exam, (int) Yii::$app->user->id);
            Yii::$app->session->setFlash('success', 'Exam locked. No marks or results can now be modified.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $exam->id]);
    }

    public function actionUnlock(int $id): Response
    {
        $exam = $this->findExam($id);
        $reason = (string) Yii::$app->request->post('unlock_reason', '');
        try {
            MarkSheetService::unlockExam($exam, (int) Yii::$app->user->id, $reason);
            Yii::$app->session->setFlash('success', 'Exam unlocked and returned to Published status.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $exam->id]);
    }

    public function actionExportCsv(int $id, ?int $section_id = null): string
    {
        $exam = $this->findExam($id);
        $papers = $exam->papers;
        [$rows] = $this->buildResultsMatrix($exam, $papers, $section_id);

        $headers = ['Roll No', 'Student Name', 'Section'];
        foreach ($papers as $p) {
            $subName = $p->subject ? $p->subject->name : ('Subject #' . $p->subject_id);
            $headers[] = $subName . ' (/ ' . rtrim(rtrim(number_format((float) $p->max_marks, 2), '0'), '.') . ')';
        }
        array_push($headers, 'Total Obtained', 'Total Max', 'Percentage', 'Result', 'Section Rank', 'Batch Rank');

        $fp = fopen('php://temp', 'r+');
        fputcsv($fp, $headers);
        foreach ($rows as $row) {
            /** @var EvalResult $res */
            $res = $row['result'];
            $line = [$row['roll_no'], $row['name'], $row['section_name']];
            foreach ($papers as $p) {
                $m = $row['marks'][(int) $p->id] ?? null;
                $line[] = $this->formatMarkText($m);
            }
            $line[] = $res->total_obtained !== null ? (string) $res->total_obtained : '-';
            $line[] = $res->total_max !== null ? (string) $res->total_max : '-';
            $line[] = $res->percentage !== null ? ($res->percentage . '%') : '-';
            $line[] = $res->getResultStatusEnum()->label();
            $line[] = $res->rank_in_section !== null ? (string) $res->rank_in_section : '-';
            $line[] = $res->rank_in_batch !== null ? (string) $res->rank_in_batch : '-';
            fputcsv($fp, $line);
        }
        rewind($fp);
        $csv = (string) stream_get_contents($fp);
        fclose($fp);

        $slug = preg_replace('/[^a-zA-Z0-9_-]+/', '-', strtolower($exam->title));
        Yii::$app->response->format = Response::FORMAT_RAW;
        Yii::$app->response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
        Yii::$app->response->headers->set('Content-Disposition', 'attachment; filename="eval-results-' . $slug . '.csv"');
        return $csv;
    }

    public function actionPrintResults(int $id, ?int $section_id = null): string
    {
        $exam = $this->findExam($id);
        $papers = $exam->papers;
        [$rows, $sections] = $this->buildResultsMatrix($exam, $papers, $section_id);

        return $this->render('print-results', [
            'exam' => $exam,
            'papers' => $papers,
            'rows' => $rows,
            'sections' => $sections,
            'sectionFilter' => $section_id,
        ]);
    }

    private function formatMarkText(?EvalMark $m): string
    {
        if (!$m) {
            return '-';
        }
        $st = (int) $m->mark_status;
        if ($st !== MarkStatus::PRESENT->value) {
            return (MarkStatus::tryFrom($st) ?? MarkStatus::PENDING)->shortLabel();
        }
        $raw = (float) ($m->marks_obtained ?? 0);
        $grace = (float) $m->grace_marks;
        $val = rtrim(rtrim(number_format($raw + $grace, 2), '0'), '.');
        return $grace > 0 ? "{$val} (incl. grace)" : $val;
    }

    /**
     * @param EvalExamPaper[] $papers
     * @return array{0:array<int, array<string, mixed>>, 1:array<int, string>}
     */
    private function buildResultsMatrix(EvalMaster $exam, array $papers, ?int $sectionId): array
    {
        $paperIds = array_map(static fn(EvalExamPaper $p) => (int) $p->id, $papers);
        $allResults = EvalResult::find()
            ->with(['student.info', 'section'])
            ->where(['exam_id' => (int) $exam->id])
            ->orderBy([
                new \yii\db\Expression('CASE WHEN rank_in_batch IS NULL THEN 1 ELSE 0 END ASC'),
                'rank_in_batch' => SORT_ASC,
                'student_id' => SORT_ASC,
            ])
            ->all();

        $sections = [];
        foreach ($allResults as $r) {
            if ($r->section_id !== null) {
                $sections[(int) $r->section_id] = $r->section ? $r->section->name : ('Section #' . $r->section_id);
            }
        }
        asort($sections);

        $marksMap = [];
        if (!empty($paperIds)) {
            foreach (EvalMark::find()->where(['paper_id' => $paperIds])->all() as $m) {
                $marksMap[(int) $m->student_id][(int) $m->paper_id] = $m;
            }
        }

        $rows = [];
        foreach ($allResults as $r) {
            if ($sectionId !== null && $sectionId > 0 && (int) $r->section_id !== $sectionId) {
                continue;
            }
            $stu = $r->student;
            $info = $stu ? $stu->info : null;
            $rows[] = [
                'result' => $r,
                'roll_no' => $info && $info->stu_unique_id ? (string) $info->stu_unique_id : ('#' . $r->student_id),
                'name' => $info ? trim($info->fullName) : ('Student #' . $r->student_id),
                'section_name' => $r->section ? $r->section->name : '-',
                'marks' => $marksMap[(int) $r->student_id] ?? [],
            ];
        }

        return [$rows, $sections];
    }

    private function findExam(int $id): EvalMaster
    {
        $exam = EvalMaster::find()->with(['course', 'batch'])->where(['id' => $id])->one();
        if ($exam === null) {
            throw new NotFoundHttpException('Evaluation exam not found.');
        }
        return $exam;
    }

    private function findPaper(int $id): EvalExamPaper
    {
        $paper = EvalExamPaper::find()->with(['exam.course', 'exam.batch', 'subject'])->where(['id' => $id])->one();
        if ($paper === null) {
            throw new NotFoundHttpException('Evaluation paper not found.');
        }
        return $paper;
    }
}
