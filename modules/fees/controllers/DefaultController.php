<?php

namespace app\modules\fees\controllers;

use Yii;
use app\modules\fees\models\FeeAdjustment;
use app\modules\fees\models\FeeNotification;
use app\modules\fees\models\FeePayment;
use app\modules\fees\models\FeeRefund;
use app\modules\fees\models\FeeStructure;
use app\modules\fees\models\StudentFeeAccount;
use app\modules\fees\services\FeeLedgerService;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class DefaultController extends BaseFeeController
{
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'queue-reminder' => ['post'],
                    'queue-bulk-reminders' => ['post'],
                    'mark-notification' => ['post'],
                ],
            ],
        ]);
    }

    /**
     * Fee Management Executive Dashboard.
     */
    public function actionIndex()
    {
        $accounts = StudentFeeAccount::find()
            ->with(['student.info', 'course', 'batch', 'structure'])
            ->where(['status' => StudentFeeAccount::STATUS_ACTIVE])
            ->all();

        $summary = [
            'active_accounts' => count($accounts),
            'active_structures' => (int) FeeStructure::find()->where(['status' => 1])->count(),
            'gross_demand' => 0.0,
            'approved_concessions' => 0.0,
            'net_payable' => 0.0,
            'net_collected' => 0.0,
            'completed_refunds' => 0.0,
            'outstanding' => 0.0,
            'advance_credit' => 0.0,
            'overdue' => 0.0,
            'defaulter_count' => 0,
            'pending_adjustments' => (int) FeeAdjustment::find()->where(['approval_status' => FeeAdjustment::STATUS_PENDING])->count(),
            'pending_refunds' => (int) FeeRefund::find()->where(['refund_status' => [FeeRefund::STATUS_PENDING, FeeRefund::STATUS_APPROVED]])->count(),
            'pending_payments' => (int) FeePayment::find()->where(['payment_status' => FeePayment::STATUS_PENDING])->count(),
        ];

        foreach ($accounts as $acc) {
            $ledger = FeeLedgerService::computeAccountLedger($acc);
            $t = $ledger['totals'];
            $summary['gross_demand'] += $t['active_demand'];
            $summary['approved_concessions'] += $t['approved_adjustments'];
            $summary['net_payable'] += $t['net_payable'];
            $summary['net_collected'] += $t['net_collected'];
            $summary['completed_refunds'] += $t['completed_refunds'];
            $summary['outstanding'] += $t['outstanding'];
            $summary['advance_credit'] += $t['advance_credit'];
            $summary['overdue'] += $t['overdue'];
            if ($t['overdue'] > 0.009) {
                $summary['defaulter_count']++;
            }
        }

        $recentPayments = FeePayment::find()
            ->with(['account.student.info', 'account.course'])
            ->where(['payment_status' => FeePayment::STATUS_SUCCESS])
            ->orderBy(['payment_date' => SORT_DESC, 'id' => SORT_DESC])
            ->limit(8)
            ->all();

        return $this->render('index', [
            'summary' => $summary,
            'recentPayments' => $recentPayments,
        ]);
    }

    /**
     * Outstanding & Fee Defaulters Report with Parent Notification Trigger.
     */
    public function actionDefaulters()
    {
        $req = Yii::$app->request;
        $courseId = $this->cleanInt($req->get('course_id'));
        $batchId = $this->cleanInt($req->get('batch_id'));
        $sessionId = $this->cleanInt($req->get('academic_session_id'));
        $overdueOnly = (string) $req->get('overdue_only', '0') === '1';

        $query = StudentFeeAccount::find()
            ->with(['student.info', 'course', 'batch', 'structure'])
            ->where(['status' => StudentFeeAccount::STATUS_ACTIVE]);

        if ($courseId) {
            $query->andWhere(['course_id' => $courseId]);
        }
        if ($batchId) {
            $query->andWhere(['batch_id' => $batchId]);
        }
        if ($sessionId) {
            $query->andWhere(['academic_session_id' => $sessionId]);
        }

        $rows = [];
        foreach ($query->orderBy(['id' => SORT_DESC])->all() as $account) {
            $ledger = FeeLedgerService::computeAccountLedger($account);
            $totals = $ledger['totals'];
            if ($totals['outstanding'] <= 0.009) {
                continue;
            }
            if ($overdueOnly && $totals['overdue'] <= 0.009) {
                continue;
            }
            $rows[] = [
                'account' => $account,
                'totals' => $totals,
                'contact' => FeeLedgerService::resolveRecipient($account, FeeNotification::CHANNEL_WHATSAPP),
            ];
        }

        usort($rows, static function (array $a, array $b): int {
            return [$b['totals']['overdue'], $b['totals']['outstanding']] <=> [$a['totals']['overdue'], $a['totals']['outstanding']];
        });

        return $this->render('defaulters', [
            'rows' => $rows,
            'lists' => $this->module->resolveLists(),
            'filters' => [
                'course_id' => $courseId,
                'batch_id' => $batchId,
                'academic_session_id' => $sessionId,
                'overdue_only' => $overdueOnly,
            ],
        ]);
    }

    /**
     * Collection Register Report & CSV Export.
     */
    public function actionCollections()
    {
        $req = Yii::$app->request;
        $dateFrom = $req->get('date_from', date('Y-m-01'));
        $dateTo = $req->get('date_to', date('Y-m-d'));
        $mode = trim((string) $req->get('payment_mode', ''));
        $status = trim((string) $req->get('payment_status', FeePayment::STATUS_SUCCESS));

        $query = FeePayment::find()
            ->with(['account.student.info', 'account.course', 'account.batch', 'refunds'])
            ->orderBy(['payment_date' => SORT_DESC, 'id' => SORT_DESC]);

        if ($dateFrom !== '') {
            $query->andWhere(['>=', 'payment_date', $dateFrom . ' 00:00:00']);
        }
        if ($dateTo !== '') {
            $query->andWhere(['<=', 'payment_date', $dateTo . ' 23:59:59']);
        }
        if ($mode !== '') {
            $query->andWhere(['payment_mode' => $mode]);
        }
        if ($status !== '' && $status !== 'ALL') {
            $query->andWhere(['payment_status' => $status]);
        }

        /** @var FeePayment[] $payments */
        $payments = $query->all();

        $byMode = [];
        $grossTotal = 0.0;
        $refundedTotal = 0.0;

        foreach ($payments as $p) {
            if ($p->payment_status === FeePayment::STATUS_SUCCESS) {
                $grossTotal += (float) $p->amount_paid;
                $byMode[$p->payment_mode] = ($byMode[$p->payment_mode] ?? 0.0) + (float) $p->amount_paid;
                foreach ($p->refunds as $r) {
                    if ($r->refund_status === FeeRefund::STATUS_COMPLETED) {
                        $refundedTotal += (float) $r->refund_amount;
                    }
                }
            }
        }

        if ((string) $req->get('export') === '1') {
            $fp = fopen('php://temp', 'r+');
            fputcsv($fp, ['Receipt No', 'Date', 'Student', 'Course', 'Mode', 'Status', 'Gross Paid', 'Transaction Ref']);
            foreach ($payments as $p) {
                fputcsv($fp, [
                    $p->receipt_no ?: '-',
                    $p->payment_date,
                    $p->account ? $p->account->getStudentDisplayName() : '-',
                    ($p->account && $p->account->course) ? $p->account->course->name : '-',
                    $p->payment_mode,
                    $p->payment_status,
                    number_format((float) $p->amount_paid, 2, '.', ''),
                    $p->transaction_reference ?: '-',
                ]);
            }
            rewind($fp);
            $csv = stream_get_contents($fp);
            fclose($fp);

            Yii::$app->response->format = Response::FORMAT_RAW;
            Yii::$app->response->headers->set('Content-Type', 'text/csv; charset=UTF-8');
            Yii::$app->response->headers->set('Content-Disposition', 'attachment; filename="fee-collections-' . date('Ymd') . '.csv"');
            return $csv;
        }

        return $this->render('collections', [
            'payments' => $payments,
            'byMode' => $byMode,
            'grossTotal' => round($grossTotal, 2),
            'refundedTotal' => round($refundedTotal, 2),
            'netTotal' => round(max(0.0, $grossTotal - $refundedTotal), 2),
            'filters' => [
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'payment_mode' => $mode,
                'payment_status' => $status,
            ],
        ]);
    }

    /**
     * SMS / WhatsApp / Email Fee Notifications Log.
     */
    public function actionNotifications()
    {
        $query = FeeNotification::find()
            ->with(['account.student.info', 'demand'])
            ->orderBy(['id' => SORT_DESC]);

        $statusFilter = trim((string) Yii::$app->request->get('status', ''));
        if ($statusFilter !== '') {
            $query->andWhere(['status' => $statusFilter]);
        }

        return $this->render('notifications', [
            'dataProvider' => new ActiveDataProvider([
                'query' => $query,
                'pagination' => ['pageSize' => $this->module->pageSize],
            ]),
            'statusFilter' => $statusFilter,
        ]);
    }

    public function actionQueueReminder($account_id)
    {
        $account = StudentFeeAccount::find()->with('student.info')->where(['id' => (int) $account_id])->one();
        if ($account === null) {
            throw new NotFoundHttpException('Student fee account not found.');
        }

        $channel = (string) Yii::$app->request->post('channel', FeeNotification::CHANNEL_WHATSAPP);
        if (!array_key_exists($channel, FeeNotification::channelOptions())) {
            $channel = FeeNotification::CHANNEL_WHATSAPP;
        }

        $notif = FeeLedgerService::queueAccountReminder($account, $channel);
        if ($notif === null) {
            Yii::$app->session->setFlash('warning', 'Could not queue reminder: either no verified outstanding balance or no parent/student contact available.');
        } else {
            Yii::$app->session->setFlash('success', "Fee reminder queued via {$notif->channel} to {$notif->recipient}.");
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['defaulters']);
    }

    public function actionQueueBulkReminders()
    {
        $channel = (string) Yii::$app->request->post('channel', FeeNotification::CHANNEL_WHATSAPP);
        $accounts = StudentFeeAccount::find()
            ->with('student.info')
            ->where(['status' => StudentFeeAccount::STATUS_ACTIVE])
            ->all();

        $queued = 0;
        foreach ($accounts as $acc) {
            if (FeeLedgerService::queueAccountReminder($acc, $channel) !== null) {
                $queued++;
            }
        }

        Yii::$app->session->setFlash('success', "Queued {$queued} parent fee reminder(s) via {$channel}.");
        return $this->redirect(['notifications']);
    }

    public function actionMarkNotification($id, $status)
    {
        $notif = FeeNotification::findOne((int) $id);
        if ($notif === null) {
            throw new NotFoundHttpException('Notification record not found.');
        }
        if (array_key_exists($status, FeeNotification::statusOptions())) {
            $notif->status = $status;
            if (in_array($status, [FeeNotification::STATUS_SENT, FeeNotification::STATUS_DELIVERED], true) && empty($notif->sent_at)) {
                $notif->sent_at = date('Y-m-d H:i:s');
            }
            $notif->save(false);
            Yii::$app->session->setFlash('success', "Notification #{$notif->id} marked {$status}.");
        }

        return $this->redirect(Yii::$app->request->referrer ?: ['notifications']);
    }
}
