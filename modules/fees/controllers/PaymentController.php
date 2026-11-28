<?php

namespace app\modules\fees\controllers;

use Yii;
use app\modules\fees\models\FeeAdjustment;
use app\modules\fees\models\FeePayment;
use app\modules\fees\models\FeeRefund;
use app\modules\fees\models\StudentFeeAccount;
use app\modules\fees\services\FeeLedgerService;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

/**
 * Stage 3 & 4 — Fee Collection, Receipts, Allocations, Concessions/Adjustments, and Refunds.
 */
class PaymentController extends BaseFeeController
{
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'confirm' => ['post'],
                    'reverse' => ['post'],
                    'adjustment-create' => ['post'],
                    'adjustment-approve' => ['post'],
                    'adjustment-reject' => ['post'],
                    'refund-status' => ['post'],
                ],
            ],
        ]);
    }

    public function actionIndex()
    {
        $req = Yii::$app->request;
        $status = trim((string) $req->get('payment_status', ''));
        $mode = trim((string) $req->get('payment_mode', ''));

        $query = FeePayment::find()
            ->with(['account.student.info', 'account.course', 'allocations'])
            ->orderBy(['payment_date' => SORT_DESC, 'id' => SORT_DESC]);

        if ($status !== '') {
            $query->andWhere(['payment_status' => $status]);
        }
        if ($mode !== '') {
            $query->andWhere(['payment_mode' => $mode]);
        }

        return $this->render('index', [
            'dataProvider' => new ActiveDataProvider([
                'query' => $query,
                'pagination' => ['pageSize' => $this->module->pageSize],
            ]),
            'filters' => [
                'payment_status' => $status,
                'payment_mode' => $mode,
            ],
        ]);
    }

    public function actionCollect($account_id = null)
    {
        $req = Yii::$app->request;
        $selectedAccountId = $this->cleanInt($req->isPost
            ? ($req->post('FeePayment')['student_fee_account_id'] ?? $account_id)
            : $account_id);

        $account = $selectedAccountId
            ? StudentFeeAccount::find()->with(['student.info', 'course', 'batch', 'structure'])->where(['id' => $selectedAccountId])->one()
            : null;
        $ledger = $account ? FeeLedgerService::computeAccountLedger($account) : null;

        $payment = new FeePayment([
            'student_fee_account_id' => $selectedAccountId,
            'payment_date' => date('Y-m-d\TH:i'),
            'payment_mode' => FeePayment::MODE_CASH,
            'payment_status' => FeePayment::STATUS_SUCCESS,
            'amount_paid' => $ledger ? ($ledger['totals']['outstanding'] > 0 ? $ledger['totals']['outstanding'] : null) : null,
        ]);

        $allocationMode = (string) $req->post('allocation_mode', 'AUTO');
        $manualAllocations = (array) $req->post('allocations', []);

        if ($req->isPost && $payment->load($req->post())) {
            $payment->payment_date = str_replace('T', ' ', (string) $payment->payment_date);
            if (strlen($payment->payment_date) === 16) {
                $payment->payment_date .= ':00';
            }

            try {
                $saved = FeeLedgerService::recordPayment(
                    $payment,
                    $allocationMode,
                    $manualAllocations,
                    $this->module->receiptPrefix
                );

                if ($saved->payment_status === FeePayment::STATUS_SUCCESS) {
                    Yii::$app->session->setFlash('success', "Payment collected and receipt {$saved->receipt_no} issued.");
                    return $this->redirect(['receipt', 'id' => $saved->id]);
                }

                Yii::$app->session->setFlash('info', 'Pending payment recorded. Verify it once cleared to issue a receipt and allocate funds.');
                return $this->redirect(['/fees/account/view', 'id' => $saved->student_fee_account_id]);
            } catch (\Throwable $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        $accountOptions = [];
        foreach (StudentFeeAccount::find()->with(['student.info', 'course'])->where(['status' => StudentFeeAccount::STATUS_ACTIVE])->orderBy(['id' => SORT_DESC])->all() as $acc) {
            $courseName = $acc->course ? $acc->course->name : ('Course #' . $acc->course_id);
            $accountOptions[(int) $acc->id] = "#{$acc->id} — {$acc->getStudentDisplayName()} · {$courseName}";
        }

        return $this->render('collect', [
            'payment' => $payment,
            'account' => $account,
            'ledger' => $ledger,
            'accountOptions' => $accountOptions,
            'allocationMode' => $allocationMode,
            'manualAllocations' => $manualAllocations,
        ]);
    }

    public function actionReceipt($id)
    {
        $payment = FeePayment::find()
            ->with([
                'account.student.info',
                'account.course',
                'account.batch',
                'account.structure',
                'allocations.demand.feeHead',
                'refunds',
            ])
            ->where(['id' => (int) $id])
            ->one();

        if ($payment === null) {
            throw new NotFoundHttpException('Receipt / payment record not found.');
        }

        $ledger = FeeLedgerService::computeAccountLedger($payment->account);

        return $this->render('receipt', [
            'payment' => $payment,
            'paymentInfo' => $ledger['payments'][(int) $payment->id] ?? null,
            'ledgerTotals' => $ledger['totals'],
        ]);
    }

    public function actionConfirm($id)
    {
        try {
            $payment = FeeLedgerService::confirmPendingPayment((int) $id, true, $this->module->receiptPrefix);
            Yii::$app->session->setFlash('success', "Payment verified and receipt {$payment->receipt_no} generated.");
            return $this->redirect(['receipt', 'id' => $payment->id]);
        } catch (\Throwable $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
            return $this->redirect(Yii::$app->request->referrer ?: ['index']);
        }
    }

    public function actionAllocate($id)
    {
        $payment = FeePayment::find()
            ->with(['account.student.info', 'account.course'])
            ->where(['id' => (int) $id])
            ->one();

        if ($payment === null) {
            throw new NotFoundHttpException('Payment record not found.');
        }

        $ledger = FeeLedgerService::computeAccountLedger($payment->account);
        $pInfo = $ledger['payments'][(int) $payment->id] ?? null;

        if (Yii::$app->request->isPost) {
            $mode = (string) Yii::$app->request->post('allocation_mode', 'AUTO');
            $allocs = (array) Yii::$app->request->post('allocations', []);
            try {
                FeeLedgerService::allocateExistingPayment((int) $payment->id, $mode, $allocs);
                Yii::$app->session->setFlash('success', 'Unapplied advance credit allocated against demands.');
                return $this->redirect(['/fees/account/view', 'id' => $payment->student_fee_account_id]);
            } catch (\Throwable $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('allocate', [
            'payment' => $payment,
            'paymentInfo' => $pInfo,
            'ledger' => $ledger,
        ]);
    }

    public function actionReverse($id)
    {
        $reason = trim((string) Yii::$app->request->post('reason', 'Invalid or dishonored transaction'));
        try {
            $payment = FeeLedgerService::reversePayment((int) $id, $reason);
            Yii::$app->session->setFlash('warning', 'Payment marked REVERSED. Allocated balances have been restored to outstanding.');
            return $this->redirect(['/fees/account/view', 'id' => $payment->student_fee_account_id]);
        } catch (\Throwable $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
            return $this->redirect(Yii::$app->request->referrer ?: ['index']);
        }
    }

    /**
     * Concessions, Scholarships & Fee Adjustments Queue.
     */
    public function actionAdjustments()
    {
        $status = trim((string) Yii::$app->request->get('approval_status', ''));
        $query = FeeAdjustment::find()
            ->with(['demand.account.student.info', 'demand.feeHead'])
            ->orderBy(['id' => SORT_DESC]);

        if ($status !== '') {
            $query->andWhere(['approval_status' => $status]);
        }

        return $this->render('adjustments', [
            'dataProvider' => new ActiveDataProvider([
                'query' => $query,
                'pagination' => ['pageSize' => $this->module->pageSize],
            ]),
            'statusFilter' => $status,
            'canApprove' => $this->canApproveConcession(),
        ]);
    }

    public function actionAdjustmentCreate()
    {
        $adj = new FeeAdjustment();
        $approveNow = $this->canApproveConcession() && (bool) Yii::$app->request->post('approve_immediately', false);

        if ($adj->load(Yii::$app->request->post())) {
            try {
                $saved = FeeLedgerService::createAdjustment($adj, $approveNow);
                $msg = $saved->approval_status === FeeAdjustment::STATUS_APPROVED
                    ? 'Fee adjustment recorded and approved.'
                    : 'Fee adjustment submitted for approval.';
                Yii::$app->session->setFlash('success', $msg);
                return $this->redirect(['/fees/account/view', 'id' => $saved->demand->student_fee_account_id]);
            } catch (\Throwable $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['adjustments']);
    }

    public function actionAdjustmentApprove($id)
    {
        if (!$this->canApproveConcession()) {
            throw new ForbiddenHttpException('You are not authorized to approve fee concessions.');
        }
        try {
            $adj = FeeLedgerService::approveAdjustment((int) $id);
            Yii::$app->session->setFlash('success', "Adjustment #{$adj->id} approved.");
        } catch (\Throwable $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }
        return $this->redirect(Yii::$app->request->referrer ?: ['adjustments']);
    }

    public function actionAdjustmentReject($id)
    {
        if (!$this->canApproveConcession()) {
            throw new ForbiddenHttpException('You are not authorized to reject fee concessions.');
        }
        try {
            $adj = FeeLedgerService::rejectAdjustment((int) $id);
            Yii::$app->session->setFlash('info', "Adjustment #{$adj->id} rejected.");
        } catch (\Throwable $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }
        return $this->redirect(Yii::$app->request->referrer ?: ['adjustments']);
    }

    /**
     * Fee Refunds Register.
     */
    public function actionRefunds()
    {
        $status = trim((string) Yii::$app->request->get('refund_status', ''));
        $query = FeeRefund::find()
            ->with(['payment.account.student.info', 'refundAllocations.paymentAllocation.demand'])
            ->orderBy(['id' => SORT_DESC]);

        if ($status !== '') {
            $query->andWhere(['refund_status' => $status]);
        }

        return $this->render('refunds', [
            'dataProvider' => new ActiveDataProvider([
                'query' => $query,
                'pagination' => ['pageSize' => $this->module->pageSize],
            ]),
            'statusFilter' => $status,
            'canApprove' => $this->canApproveRefund(),
        ]);
    }

    public function actionRefundCreate($payment_id)
    {
        $payment = FeePayment::find()
            ->with(['account.student.info', 'account.course', 'allocations.demand.feeHead'])
            ->where(['id' => (int) $payment_id])
            ->one();

        if ($payment === null) {
            throw new NotFoundHttpException('Payment record not found.');
        }

        $ledger = FeeLedgerService::computeAccountLedger($payment->account);
        $pInfo = $ledger['payments'][(int) $payment->id] ?? null;

        $refundableAdvance = $pInfo ? ($pInfo['refundable_advance'] ?? 0.0) : 0.0;
        $hasExcess = $refundableAdvance > 0.009;
        $excessMode = Yii::$app->request->get('mode') === 'excess' || $hasExcess;

        $refund = new FeeRefund([
            'payment_id' => $payment->id,
            'refund_reference' => 'RFD-' . date('Ymd') . '-' . str_pad((string) $payment->id, 4, '0', STR_PAD_LEFT) . '-' . random_int(10, 99),
            'refund_mode' => FeeRefund::MODE_ORIGINAL_METHOD,
            'refund_amount' => $pInfo ? ($excessMode && $hasExcess ? $refundableAdvance : $pInfo['remaining_refundable']) : null,
            'reason' => ($excessMode && $hasExcess) ? 'Refund of excess / unapplied advance payment' : '',
        ]);

        $defaultAllocs = [];
        if ($pInfo && !($excessMode && $hasExcess)) {
            foreach (($pInfo['allocations'] ?? []) as $aId => $aData) {
                $defaultAllocs[$aId] = number_format($aData['remaining_refundable'], 2, '.', '');
            }
        }
        $allocInputs = Yii::$app->request->isPost
            ? (array) Yii::$app->request->post('refund_allocations', [])
            : $defaultAllocs;
        $completeNow = $this->canApproveRefund() && (bool) Yii::$app->request->post('complete_immediately', false);

        if (Yii::$app->request->isPost && $refund->load(Yii::$app->request->post())) {
            $refund->payment_id = $payment->id;
            try {
                $saved = FeeLedgerService::createRefund($refund, $allocInputs, $completeNow);
                Yii::$app->session->setFlash(
                    'success',
                    $saved->refund_status === FeeRefund::STATUS_COMPLETED
                        ? "Refund {$saved->refund_reference} completed and net collections updated."
                        : "Refund {$saved->refund_reference} initiated and pending approval."
                );
                return $this->redirect(['/fees/account/view', 'id' => $payment->student_fee_account_id]);
            } catch (\Throwable $e) {
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('refund-create', [
            'payment' => $payment,
            'paymentInfo' => $pInfo,
            'refund' => $refund,
            'allocInputs' => $allocInputs,
            'canApprove' => $this->canApproveRefund(),
        ]);
    }

    public function actionRefundStatus($id, $status)
    {
        if (!$this->canApproveRefund()) {
            throw new ForbiddenHttpException('You are not authorized to approve or complete fee refunds.');
        }
        try {
            $rfd = FeeLedgerService::updateRefundStatus((int) $id, (string) $status);
            Yii::$app->session->setFlash('success', "Refund {$rfd->refund_reference} marked {$rfd->refund_status}.");
        } catch (\Throwable $e) {
            Yii::$app->session->setFlash('error', $e->getMessage());
        }
        return $this->redirect(Yii::$app->request->referrer ?: ['refunds']);
    }
}
