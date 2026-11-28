<?php

namespace app\modules\fees\controllers;

use Yii;
use app\modules\fees\models\FeeAdjustment;
use app\modules\fees\models\FeeRefund;
use app\modules\fees\models\StudentFeeAccount;
use app\modules\fees\models\StudentFeeDemand;
use app\modules\fees\services\FeeLedgerService;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;

/**
 * Stage 2 — Student Fee Assignment, Student Fee Ledger, Ad-hoc Demands, and Monthly Billing.
 */
class AccountController extends BaseFeeController
{
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'add-demand' => ['post'],
                    'cancel-demand' => ['post'],
                    'generate-account-month' => ['post'],
                    'update-status' => ['post'],
                ],
            ],
        ]);
    }

    public function actionIndex()
    {
        $req = Yii::$app->request;
        $studentId = $this->cleanInt($req->get('student_id'));
        $courseId = $this->cleanInt($req->get('course_id'));
        $batchId = $this->cleanInt($req->get('batch_id'));
        $status = trim((string) $req->get('status', ''));

        $query = StudentFeeAccount::find()
            ->with(['student.info', 'course', 'batch', 'structure'])
            ->orderBy(['id' => SORT_DESC]);

        if ($studentId) {
            $query->andWhere(['student_id' => $studentId]);
        }
        if ($courseId) {
            $query->andWhere(['course_id' => $courseId]);
        }
        if ($batchId) {
            $query->andWhere(['batch_id' => $batchId]);
        }
        if ($status !== '') {
            $query->andWhere(['status' => $status]);
        }

        $accounts = $query->all();
        $ledgers = [];
        foreach ($accounts as $acc) {
            $ledgers[(int) $acc->id] = FeeLedgerService::computeAccountLedger($acc)['totals'];
        }

        return $this->render('index', [
            'accounts' => $accounts,
            'ledgers' => $ledgers,
            'lists' => $this->module->resolveLists(),
            'filters' => [
                'student_id' => $studentId,
                'course_id' => $courseId,
                'batch_id' => $batchId,
                'status' => $status,
            ],
        ]);
    }

    public function actionCreate($student_id = null)
    {
        $lists = $this->module->resolveLists();
        $placementMeta = $this->module->resolvePlacementMeta();

        $account = new StudentFeeAccount([
            'student_id' => $this->cleanInt($student_id),
            'academic_session_id' => !empty($lists['academic_session'])
                ? (int) array_key_first($lists['academic_session'])
                : (int) date('Y'),
            'enrollment_date' => date('Y-m-d'),
            'installment_mode' => StudentFeeAccount::MODE_PREDEFINED,
            'billing_day' => 5,
            'status' => StudentFeeAccount::STATUS_ACTIVE,
        ]);

        $customRows = [];
        $generateFirstMonth = true;
        $prorateFirstMonth = false;

        if (Yii::$app->request->isPost && $account->load(Yii::$app->request->post())) {
            $customRows = (array) Yii::$app->request->post('custom_installments', []);
            $generateFirstMonth = (bool) Yii::$app->request->post('generate_first_month', false);
            $prorateFirstMonth = (bool) Yii::$app->request->post('prorate_first_month', false);

            try {
                $saved = FeeLedgerService::enrollStudent(
                    $account,
                    $customRows,
                    $generateFirstMonth,
                    $prorateFirstMonth
                );
                Yii::$app->session->setFlash('success', 'Student fee account created and fee demands snapshotted successfully.');
                return $this->redirect(['view', 'id' => $saved->id]);
            } catch (\Throwable $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('create', [
            'model' => $account,
            'customRows' => $customRows,
            'generateFirstMonth' => $generateFirstMonth,
            'prorateFirstMonth' => $prorateFirstMonth,
            'lists' => $lists,
            'placementMeta' => $placementMeta,
        ]);
    }

    public function actionView($id)
    {
        $account = $this->findAccount($id);
        $ledger = FeeLedgerService::computeAccountLedger($account);

        $demandIds = array_keys($ledger['demands']);
        $paymentIds = array_keys($ledger['payments']);

        $adjustments = !empty($demandIds)
            ? FeeAdjustment::find()->with('demand.feeHead')->where(['demand_id' => $demandIds])->orderBy(['id' => SORT_DESC])->all()
            : [];
        $refunds = !empty($paymentIds)
            ? FeeRefund::find()->with(['payment', 'refundAllocations.paymentAllocation.demand'])->where(['payment_id' => $paymentIds])->orderBy(['id' => SORT_DESC])->all()
            : [];

        return $this->render('view', [
            'account' => $account,
            'ledger' => $ledger,
            'adjustments' => $adjustments,
            'refunds' => $refunds,
            'notifications' => $account->notifications,
            'newDemand' => new StudentFeeDemand([
                'student_fee_account_id' => $account->id,
                'due_date' => date('Y-m-d'),
            ]),
            'newAdjustment' => new FeeAdjustment(),
            'lists' => $this->module->resolveLists(),
            'canApproveConcession' => $this->canApproveConcession(),
            'canApproveRefund' => $this->canApproveRefund(),
        ]);
    }

    public function actionAddDemand($account_id)
    {
        $account = $this->findAccount($account_id);
        $demand = new StudentFeeDemand(['student_fee_account_id' => $account->id]);

        if ($demand->load(Yii::$app->request->post())) {
            $demand->student_fee_account_id = $account->id;
            if (empty($demand->demand_reference)) {
                $demand->demand_reference = 'ADHOC-' . date('YmdHis') . '-' . random_int(10, 99);
            }
            if ($demand->save()) {
                Yii::$app->session->setFlash('success', 'Additional fee demand added to student ledger.');
            } else {
                Yii::$app->session->setFlash('error', implode(' ', $demand->getFirstErrors()));
            }
        }

        return $this->redirect(['view', 'id' => $account->id]);
    }

    public function actionCancelDemand($id)
    {
        $demand = StudentFeeDemand::findOne((int) $id);
        if ($demand === null) {
            throw new NotFoundHttpException('Fee demand not found.');
        }

        $account = $this->findAccount($demand->student_fee_account_id);
        $ledger = FeeLedgerService::computeAccountLedger($account);
        $dState = $ledger['demands'][(int) $demand->id] ?? null;

        if ($dState && $dState['net_allocated'] > 0.009) {
            Yii::$app->session->setFlash('error', 'Cannot cancel a demand that has active allocated payments. Refund or reverse the payment first.');
        } else {
            $demand->status = StudentFeeDemand::STATUS_CANCELLED;
            $demand->save(false);
            Yii::$app->session->setFlash('success', "Demand {$demand->demand_reference} cancelled.");
        }

        return $this->redirect(['view', 'id' => $account->id]);
    }

    public function actionGenerateAccountMonth($id)
    {
        $account = $this->findAccount($id);
        $yearMonth = trim((string) Yii::$app->request->post('year_month', date('Y-m')));
        $prorate = (bool) Yii::$app->request->post('prorate', false);

        try {
            $count = FeeLedgerService::generateMonthlyDemandsForAccount($account, $yearMonth, $prorate);
            if ($count > 0) {
                Yii::$app->session->setFlash('success', "Generated {$count} monthly demand(s) for {$yearMonth}.");
            } else {
                Yii::$app->session->setFlash('info', "No new monthly demands generated for {$yearMonth} (either already billed or structure has no monthly heads).");
            }
        } catch (\Throwable $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }

        return $this->redirect(['view', 'id' => $account->id]);
    }

    public function actionUpdateStatus($id)
    {
        $account = $this->findAccount($id);
        $target = (string) Yii::$app->request->post('status', '');
        if (array_key_exists($target, StudentFeeAccount::statusOptions())) {
            $account->status = $target;
            $account->save(false);
            Yii::$app->session->setFlash('success', "Fee account status changed to {$target}.");
        }
        return $this->redirect(['view', 'id' => $account->id]);
    }

    public function actionGenerateMonthly()
    {
        $req = Yii::$app->request;
        $yearMonth = trim((string) $req->post('year_month', date('Y-m')));
        $courseId = $this->cleanInt($req->post('course_id'));
        $batchId = $this->cleanInt($req->post('batch_id'));
        $prorate = (bool) $req->post('prorate', false);

        if ($req->isPost) {
            try {
                $res = FeeLedgerService::generateBulkMonthlyDemands($yearMonth, $courseId, $batchId, $prorate);
                Yii::$app->session->setFlash(
                    'success',
                    "Monthly billing completed for {$yearMonth}: checked {$res['accountsProcessed']} active monthly account(s) and created {$res['demandsCreated']} new demand(s)."
                );
                return $this->redirect(['index']);
            } catch (\Throwable $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('generate-monthly', [
            'yearMonth' => $yearMonth,
            'courseId' => $courseId,
            'batchId' => $batchId,
            'prorate' => $prorate,
            'lists' => $this->module->resolveLists(),
        ]);
    }

    private function findAccount($id): StudentFeeAccount
    {
        $model = StudentFeeAccount::find()
            ->with(['student.info', 'course', 'batch', 'structure.activeItems.feeHead', 'notifications'])
            ->where(['id' => (int) $id])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException('Student fee account not found.');
        }

        return $model;
    }
}
