<?php

declare(strict_types=1);

namespace app\modules\evaluation\controllers;

use app\modules\evaluation\enums\MarkStatus;
use app\modules\evaluation\models\EvalExamPaper;
use app\modules\evaluation\models\EvalMark;
use app\modules\evaluation\services\EvaluationPermissionService;
use app\modules\evaluation\services\MarkSheetService;
use DomainException;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\Url;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Screen B: Fast keyboard Marks Entry + JSON autosave & submission.
 */
class MarksController extends Controller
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
                    'save-batch' => ['POST'],
                    'mark-remaining-absent' => ['POST'],
                    'submit' => ['POST'],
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
        if (!EvaluationPermissionService::isTeachingStaffOrAdmin($uid)) {
            throw new ForbiddenHttpException('Only teaching staff or administrators can access marks entry.');
        }
        return true;
    }

    public function actionEntry(int $paper_id): string
    {
        $paper = $this->findPaper($paper_id);
        $uid = (int) Yii::$app->user->id;

        if (!EvaluationPermissionService::canViewPaper($paper, $uid)) {
            throw new ForbiddenHttpException('You are not assigned to this subject paper.');
        }

        $isAdmin = EvaluationPermissionService::isAdmin($uid);
        $canEdit = EvaluationPermissionService::canEnterMarks($paper, $uid);
        $allowedSections = EvaluationPermissionService::getAllowedSectionIds($paper, $uid);

        $query = EvalMark::find()
            ->alias('m')
            ->with(['student.info', 'section', 'enteredByUser', 'updatedByUser'])
            ->leftJoin('stu_master sm', 'sm.stu_master_id = m.student_id')
            ->leftJoin('stu_info si', 'si.stu_info_id = sm.stu_master_stu_info_id')
            ->where(['m.paper_id' => (int) $paper->id]);

        if (is_array($allowedSections)) {
            if (empty($allowedSections)) {
                $query->andWhere('0=1');
            } else {
                $query->andWhere(['m.section_id' => $allowedSections]);
            }
        }

        $marks = $query->orderBy([
            'si.stu_unique_id' => SORT_ASC,
            'si.stu_first_name' => SORT_ASC,
            'm.student_id' => SORT_ASC,
        ])->all();

        $sections = [];
        $rowsPayload = [];
        foreach ($marks as $m) {
            $stu = $m->student;
            $info = $stu ? $stu->info : null;
            $secId = $m->section_id !== null ? (int) $m->section_id : 0;
            $secName = $m->section ? $m->section->name : ($secId > 0 ? ('Section #' . $secId) : 'Unassigned');
            if ($secId > 0) {
                $sections[$secId] = $secName;
            }

            $rowsPayload[] = [
                'id' => (int) $m->id,
                'student_id' => (int) $m->student_id,
                'roll_no' => $info && $info->stu_unique_id ? (string) $info->stu_unique_id : ('#' . $m->student_id),
                'name' => $info ? trim($info->fullName) : ('Student #' . $m->student_id),
                'section_id' => $secId,
                'section_name' => $secName,
                'mark_status' => (int) $m->mark_status,
                'marks_obtained' => $m->marks_obtained !== null ? (float) $m->marks_obtained : null,
                'grace_marks' => (float) $m->grace_marks,
                'is_pass' => $m->is_pass !== null ? (int) $m->is_pass : null,
                'remarks' => (string) ($m->remarks ?? ''),
                'updated_by_name' => $m->updatedByUser ? $m->updatedByUser->username : ($m->enteredByUser ? $m->enteredByUser->username : null),
                'updated_at' => $m->updated_at ?: $m->entered_at,
            ];
        }
        asort($sections);

        $backRoute = $isAdmin
            ? ['/evaluation/exam/view', 'id' => (int) $paper->exam_id]
            : ['/evaluation/paper/index'];

        return $this->render('entry', [
            'paper' => $paper,
            'exam' => $paper->exam,
            'isAdmin' => $isAdmin,
            'canEdit' => $canEdit,
            'sections' => $sections,
            'rowsPayload' => $rowsPayload,
            'counts' => $paper->getMarkProgressCounts($allowedSections),
            'backRoute' => $backRoute,
            'statusOptions' => MarkStatus::options(true),
        ]);
    }

    public function actionSaveBatch(int $paper_id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $paper = $this->findPaper($paper_id);
        $uid = (int) Yii::$app->user->id;

        if (!EvaluationPermissionService::canEnterMarks($paper, $uid)) {
            Yii::$app->response->statusCode = 403;
            return [
                'ok' => false,
                'code' => 'REASSIGNED_OR_FORBIDDEN',
                'message' => 'This paper was reassigned or locked and can no longer be edited here.',
                'redirect' => Url::to(['/evaluation/paper/index']),
            ];
        }

        $body = Yii::$app->request->getRawBody();
        $decoded = json_decode($body, true);
        $rows = is_array($decoded) && isset($decoded['rows']) && is_array($decoded['rows'])
            ? $decoded['rows']
            : (array) Yii::$app->request->post('rows', []);

        $result = MarkSheetService::saveBatch($paper, $rows, $uid);
        if (($result['code'] ?? '') === 'REASSIGNED_OR_FORBIDDEN') {
            Yii::$app->response->statusCode = 403;
            $result['redirect'] = Url::to(['/evaluation/paper/index']);
        }
        return $result;
    }

    public function actionMarkRemainingAbsent(int $paper_id): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $paper = $this->findPaper($paper_id);
        $uid = (int) Yii::$app->user->id;

        if (!EvaluationPermissionService::canEnterMarks($paper, $uid)) {
            Yii::$app->response->statusCode = 403;
            return [
                'ok' => false,
                'code' => 'REASSIGNED_OR_FORBIDDEN',
                'message' => 'This paper was reassigned or locked and can no longer be edited.',
                'redirect' => Url::to(['/evaluation/paper/index']),
            ];
        }

        $secRaw = Yii::$app->request->post('section_id');
        $sectionFilter = ($secRaw !== null && $secRaw !== '' && (int) $secRaw > 0) ? (int) $secRaw : null;

        try {
            $updated = MarkSheetService::markRemainingAbsent($paper, $uid, $sectionFilter);
            $allowed = EvaluationPermissionService::getAllowedSectionIds($paper, $uid);
            return [
                'ok' => true,
                'updated' => $updated,
                'counts' => $paper->getMarkProgressCounts($allowed),
            ];
        } catch (DomainException $e) {
            Yii::$app->response->statusCode = 400;
            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    public function actionSubmit(int $paper_id): Response
    {
        $paper = $this->findPaper($paper_id);
        $uid = (int) Yii::$app->user->id;

        if (!EvaluationPermissionService::canEnterMarks($paper, $uid)) {
            Yii::$app->session->setFlash('error', 'You no longer have permission to submit this paper.');
            return $this->redirect(['/evaluation/paper/index']);
        }

        try {
            MarkSheetService::submitForVerification($paper, $uid);
            Yii::$app->session->setFlash('success', 'Marks submitted for verification. This paper is now read-only.');
        } catch (DomainException $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['entry', 'paper_id' => $paper->id]);
    }

    private function findPaper(int $paperId): EvalExamPaper
    {
        $paper = EvalExamPaper::find()->with(['exam.course', 'exam.batch', 'subject'])->where(['id' => $paperId])->one();
        if ($paper === null) {
            throw new NotFoundHttpException('Evaluation paper not found.');
        }
        return $paper;
    }
}
