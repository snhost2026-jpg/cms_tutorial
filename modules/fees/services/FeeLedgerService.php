<?php

namespace app\modules\fees\services;

use Yii;
use app\modules\fees\models\FeeAdjustment;
use app\modules\fees\models\FeeHead;
use app\modules\fees\models\FeeNotification;
use app\modules\fees\models\FeePayment;
use app\modules\fees\models\FeePaymentAllocation;
use app\modules\fees\models\FeeRefund;
use app\modules\fees\models\FeeRefundAllocation;
use app\modules\fees\models\FeeStructure;
use app\modules\fees\models\FeeStructureItem;
use app\modules\fees\models\StudentFeeAccount;
use app\modules\fees\models\StudentFeeDemand;
use DomainException;
use yii\db\Query;

/**
 * Transactional domain service enforcing all SargNexus Fee Management financial invariants:
 * - Outstanding = Active Demand + Approved Adjustments - Net Allocated Payments
 * - Net Allocated Payments = Allocations from SUCCESS payments - COMPLETED Refund Allocations
 * - Concurrency-safe receipt numbering via `fee_receipt_sequences` row lock (never MAX + 1)
 * - Agreement snapshotting (PREDEFINED & CUSTOM installments + idempotent MONTHLY billing)
 */
class FeeLedgerService
{
    /**
     * Computes complete ledger state for a StudentFeeAccount:
     * per-demand breakdown, per-payment breakdown, and account summary totals.
     */
    public static function computeAccountLedger(StudentFeeAccount $account): array
    {
        $demands = StudentFeeDemand::find()
            ->with(['feeHead', 'adjustments'])
            ->where(['student_fee_account_id' => (int) $account->id])
            ->orderBy(['due_date' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        $payments = FeePayment::find()
            ->with(['allocations.demand.feeHead', 'allocations.refundAllocations.refund', 'refunds'])
            ->where(['student_fee_account_id' => (int) $account->id])
            ->orderBy(['payment_date' => SORT_DESC, 'id' => SORT_DESC])
            ->all();

        // Map net allocated payments per demand from SUCCESS payments minus COMPLETED refund allocations
        $grossAllocByDemand = [];
        $refundedAllocByDemand = [];
        $paymentBreakdown = [];

        $grossCollected = 0.0;
        $completedRefundsTotal = 0.0;
        $advanceCreditTotal = 0.0;

        foreach ($payments as $payment) {
            $pId = (int) $payment->id;
            $completedRefundAmt = 0.0;
            $reservedRefundAmt = 0.0;

            foreach ($payment->refunds as $rfd) {
                if ($rfd->refund_status === FeeRefund::STATUS_COMPLETED) {
                    $completedRefundAmt += (float) $rfd->refund_amount;
                }
                if (in_array($rfd->refund_status, [
                    FeeRefund::STATUS_PENDING,
                    FeeRefund::STATUS_APPROVED,
                    FeeRefund::STATUS_COMPLETED,
                ], true)) {
                    $reservedRefundAmt += (float) $rfd->refund_amount;
                }
            }

            $netPaymentAllocated = 0.0;
            $reservedNetAllocated = 0.0;
            $allocDetails = [];

            foreach ($payment->allocations as $alloc) {
                $dId = (int) $alloc->demand_id;
                $allocAmt = (float) $alloc->allocated_amount;
                $completedRevOnAlloc = 0.0;
                $reservedRevOnAlloc = 0.0;

                foreach ($alloc->refundAllocations as $ra) {
                    $rStatus = $ra->refund ? $ra->refund->refund_status : null;
                    if ($rStatus === FeeRefund::STATUS_COMPLETED) {
                        $completedRevOnAlloc += (float) $ra->amount;
                    }
                    if (in_array($rStatus, [
                        FeeRefund::STATUS_PENDING,
                        FeeRefund::STATUS_APPROVED,
                        FeeRefund::STATUS_COMPLETED,
                    ], true)) {
                        $reservedRevOnAlloc += (float) $ra->amount;
                    }
                }

                if ($payment->payment_status === FeePayment::STATUS_SUCCESS) {
                    $grossAllocByDemand[$dId] = ($grossAllocByDemand[$dId] ?? 0.0) + $allocAmt;
                    $refundedAllocByDemand[$dId] = ($refundedAllocByDemand[$dId] ?? 0.0) + $completedRevOnAlloc;
                    $netPaymentAllocated += max(0.0, $allocAmt - $completedRevOnAlloc);
                    $reservedNetAllocated += max(0.0, $allocAmt - $reservedRevOnAlloc);
                }

                $allocDetails[(int) $alloc->id] = [
                    'allocation' => $alloc,
                    'allocated_amount' => round($allocAmt, 2),
                    'completed_refunded' => round($completedRevOnAlloc, 2),
                    'remaining_refundable' => round(max(0.0, $allocAmt - $reservedRevOnAlloc), 2),
                    'net_effective' => round(max(0.0, $allocAmt - $completedRevOnAlloc), 2),
                ];
            }

            $isSuccess = ($payment->payment_status === FeePayment::STATUS_SUCCESS);
            $netCollectedOnPayment = $isSuccess ? max(0.0, (float) $payment->amount_paid - $completedRefundAmt) : 0.0;
            $unallocatedOnPayment = $isSuccess ? round(max(0.0, $netCollectedOnPayment - $netPaymentAllocated), 2) : 0.0;
            $remainingRefundable = $isSuccess ? round(max(0.0, (float) $payment->amount_paid - $reservedRefundAmt), 2) : 0.0;
            $refundableAdvance = $isSuccess ? round(max(0.0, $remainingRefundable - $reservedNetAllocated), 2) : 0.0;

            if ($isSuccess) {
                $grossCollected += (float) $payment->amount_paid;
                $completedRefundsTotal += $completedRefundAmt;
                $advanceCreditTotal += $unallocatedOnPayment;
            }

            $paymentBreakdown[$pId] = [
                'payment' => $payment,
                'completed_refunds' => round($completedRefundAmt, 2),
                'net_collected' => round($netCollectedOnPayment, 2),
                'net_allocated' => round($netPaymentAllocated, 2),
                'unallocated_credit' => $unallocatedOnPayment,
                'refundable_advance' => $refundableAdvance,
                'remaining_refundable' => $remainingRefundable,
                'allocations' => $allocDetails,
            ];
        }

        $demandBreakdown = [];
        $totalActiveDemand = 0.0;
        $totalApprovedAdjustments = 0.0;
        $totalNetPayable = 0.0;
        $totalNetAllocated = 0.0;
        $totalOutstanding = 0.0;
        $totalOverdue = 0.0;
        $today = date('Y-m-d');

        foreach ($demands as $demand) {
            $dId = (int) $demand->id;
            $isActive = ($demand->status === StudentFeeDemand::STATUS_ACTIVE);
            $activeAmt = $isActive ? (float) $demand->demand_amount : 0.0;

            $approvedAdj = 0.0;
            $pendingAdj = 0.0;
            foreach ($demand->adjustments as $adj) {
                if ($adj->approval_status === FeeAdjustment::STATUS_APPROVED) {
                    $approvedAdj += (float) $adj->amount;
                } elseif ($adj->approval_status === FeeAdjustment::STATUS_PENDING) {
                    $pendingAdj += (float) $adj->amount;
                }
            }

            $netPayable = $isActive ? round(max(0.0, $activeAmt + $approvedAdj), 2) : 0.0;
            $grossAlloc = $grossAllocByDemand[$dId] ?? 0.0;
            $refundedAlloc = $refundedAllocByDemand[$dId] ?? 0.0;
            $netAlloc = round(max(0.0, $grossAlloc - $refundedAlloc), 2);
            $outstanding = $isActive ? round(max(0.0, $netPayable - $netAlloc), 2) : 0.0;
            $isOverdue = ($isActive && $outstanding > 0.009 && $demand->due_date < $today);

            if ($isActive) {
                $totalActiveDemand += $activeAmt;
                $totalApprovedAdjustments += $approvedAdj;
                $totalNetPayable += $netPayable;
                $totalNetAllocated += $netAlloc;
                $totalOutstanding += $outstanding;
                if ($isOverdue) {
                    $totalOverdue += $outstanding;
                }
            }

            $demandBreakdown[$dId] = [
                'demand' => $demand,
                'active_amount' => round($activeAmt, 2),
                'approved_adjustments' => round($approvedAdj, 2),
                'pending_adjustments' => round($pendingAdj, 2),
                'net_payable' => $netPayable,
                'net_allocated' => $netAlloc,
                'outstanding' => $outstanding,
                'is_overdue' => $isOverdue,
                'settlement_state' => !$isActive
                    ? 'CANCELLED'
                    : ($outstanding <= 0.009 ? 'PAID' : ($netAlloc > 0.009 ? 'PARTIAL' : ($isOverdue ? 'OVERDUE' : 'DUE'))),
            ];
        }

        return [
            'account' => $account,
            'demands' => $demandBreakdown,
            'payments' => $paymentBreakdown,
            'totals' => [
                'active_demand' => round($totalActiveDemand, 2),
                'approved_adjustments' => round($totalApprovedAdjustments, 2),
                'net_payable' => round($totalNetPayable, 2),
                'gross_collected' => round($grossCollected, 2),
                'completed_refunds' => round($completedRefundsTotal, 2),
                'net_collected' => round(max(0.0, $grossCollected - $completedRefundsTotal), 2),
                'net_allocated' => round($totalNetAllocated, 2),
                'outstanding' => round($totalOutstanding, 2),
                'advance_credit' => round($advanceCreditTotal, 2),
                'overdue' => round($totalOverdue, 2),
            ],
        ];
    }

    /**
     * Enrolls a student into a FeeStructure and snapshots initial fee demands transactionally.
     *
     * @param StudentFeeAccount $account
     * @param array<int, array{fee_head_id?: int|string, demand_name?: string, amount?: float|string, due_date?: string}> $customInstallments
     * @param bool $generateFirstMonth
     * @param bool $prorateFirstMonth
     */
    public static function enrollStudent(
        StudentFeeAccount $account,
        array $customInstallments = [],
        bool $generateFirstMonth = true,
        bool $prorateFirstMonth = false
    ): StudentFeeAccount {
        $db = Yii::$app->db;
        $tx = $db->beginTransaction();

        try {
            $structure = FeeStructure::find()
                ->with(['activeItems.feeHead', 'activeTemplates'])
                ->where(['id' => (int) $account->fee_structure_id, 'status' => FeeStructure::STATUS_ACTIVE])
                ->one();

            if ($structure === null) {
                throw new DomainException('Selected fee structure does not exist or is inactive.');
            }

            // Inherit defaults from structure when not explicitly overridden
            $account->course_id = $account->course_id ?: $structure->course_id;
            $account->batch_id = $account->batch_id ?: $structure->batch_id;
            $account->branch_id = $account->branch_id ?: $structure->branch_id;
            $account->academic_session_id = $account->academic_session_id ?: $structure->academic_session_id;

            if (!$account->save()) {
                throw new DomainException('Invalid fee account details: ' . implode(' ', $account->getFirstErrors()));
            }

            $oneTimeItems = array_values(array_filter(
                $structure->activeItems,
                static function (FeeStructureItem $it): bool {
                    return $it->charge_frequency === FeeStructureItem::FREQ_ONE_TIME && (float) $it->amount > 0;
                }
            ));
            $oneTimeTotal = $structure->getOneTimeTotal();

            if ($account->installment_mode === StudentFeeAccount::MODE_PREDEFINED) {
                $templates = $structure->activeTemplates;
                if (!empty($templates)) {
                    if (!$structure->isInstallmentScheduleBalanced()) {
                        throw new DomainException(sprintf(
                            'Fee structure installment templates total (%.2f) does not match one-time charges total (%.2f). Fix the structure setup first or use Custom Installments.',
                            $structure->getTemplateTotal(),
                            $oneTimeTotal
                        ));
                    }

                    foreach ($templates as $tpl) {
                        $tplAmt = round((float) $tpl->amount, 2);
                        if ($tplAmt <= 0) {
                            continue;
                        }
                        $dueDate = date('Y-m-d', strtotime($account->enrollment_date . ' + ' . (int) $tpl->due_offset_days . ' days'));
                        $remaining = $tplAmt;
                        $lastIdx = count($oneTimeItems) - 1;

                        foreach ($oneTimeItems as $i => $item) {
                            $portion = ($i === $lastIdx)
                                ? round($remaining, 2)
                                : round($tplAmt * ((float) $item->amount / $oneTimeTotal), 2);
                            $remaining = round($remaining - $portion, 2);

                            if ($portion <= 0) {
                                continue;
                            }

                            $headCode = $item->feeHead ? $item->feeHead->fee_head_code : ('H' . $item->fee_head_id);
                            $headName = $item->feeHead ? $item->feeHead->fee_head_name : ('Head #' . $item->fee_head_id);

                            $demand = new StudentFeeDemand([
                                'student_fee_account_id' => $account->id,
                                'fee_head_id' => $item->fee_head_id,
                                'installment_template_id' => $tpl->id,
                                'demand_reference' => sprintf('INST-%03d-%s', (int) $tpl->installment_no, $headCode),
                                'demand_name' => $tpl->installment_name . ' — ' . $headName,
                                'demand_amount' => $portion,
                                'due_date' => $dueDate,
                                'status' => StudentFeeDemand::STATUS_ACTIVE,
                            ]);
                            if (!$demand->save()) {
                                throw new DomainException('Failed creating installment demand: ' . implode(' ', $demand->getFirstErrors()));
                            }
                        }
                    }
                } elseif (!empty($oneTimeItems)) {
                    // Direct one-time charges due on enrollment date
                    foreach ($oneTimeItems as $item) {
                        $headCode = $item->feeHead ? $item->feeHead->fee_head_code : ('H' . $item->fee_head_id);
                        $headName = $item->feeHead ? $item->feeHead->fee_head_name : ('Head #' . $item->fee_head_id);

                        $demand = new StudentFeeDemand([
                            'student_fee_account_id' => $account->id,
                            'fee_head_id' => $item->fee_head_id,
                            'demand_reference' => 'ONE-' . $headCode,
                            'demand_name' => $headName,
                            'demand_amount' => round((float) $item->amount, 2),
                            'due_date' => $account->enrollment_date,
                            'status' => StudentFeeDemand::STATUS_ACTIVE,
                        ]);
                        if (!$demand->save()) {
                            throw new DomainException('Failed creating one-time demand: ' . implode(' ', $demand->getFirstErrors()));
                        }
                    }
                }
            } else {
                // CUSTOM Installment Schedule
                $cleanRows = [];
                $customSum = 0.0;
                foreach ($customInstallments as $row) {
                    if (!is_array($row) || ($row['amount'] ?? '') === '' && empty($row['demand_name'])) {
                        continue;
                    }
                    $amt = round((float) ($row['amount'] ?? 0), 2);
                    if ($amt <= 0) {
                        throw new DomainException('Every custom installment row must have an amount greater than 0.');
                    }
                    $cleanRows[] = $row;
                    $customSum += $amt;
                }

                if ($oneTimeTotal > 0 && empty($cleanRows)) {
                    throw new DomainException('Provide at least one custom installment row for custom mode.');
                }
                if ($oneTimeTotal > 0 && abs($customSum - $oneTimeTotal) >= 0.01) {
                    throw new DomainException(sprintf(
                        'Custom installment total (%.2f) must match the structure one-time fee total (%.2f).',
                        $customSum,
                        $oneTimeTotal
                    ));
                }

                foreach ($cleanRows as $seq => $row) {
                    $num = $seq + 1;
                    $headId = (int) ($row['fee_head_id'] ?? ($oneTimeItems[0]->fee_head_id ?? 0));
                    $head = FeeHead::findOne($headId);
                    if ($head === null) {
                        throw new DomainException("Select a valid Fee Head on custom installment #{$num}.");
                    }

                    $demand = new StudentFeeDemand([
                        'student_fee_account_id' => $account->id,
                        'fee_head_id' => $head->id,
                        'demand_reference' => sprintf('CUST-%03d-%s', $num, $head->fee_head_code),
                        'demand_name' => !empty($row['demand_name']) ? trim((string) $row['demand_name']) : ("Installment #{$num} — {$head->fee_head_name}"),
                        'demand_amount' => round((float) $row['amount'], 2),
                        'due_date' => !empty($row['due_date']) ? (string) $row['due_date'] : $account->enrollment_date,
                        'status' => StudentFeeDemand::STATUS_ACTIVE,
                    ]);
                    if (!$demand->save()) {
                        throw new DomainException("Custom installment #{$num} invalid: " . implode(' ', $demand->getFirstErrors()));
                    }
                }
            }

            if ($generateFirstMonth && in_array($structure->fee_model, [FeeStructure::MODEL_MONTHLY, FeeStructure::MODEL_BOTH], true)) {
                $ym = substr($account->enrollment_date, 0, 7);
                self::generateMonthlyDemandsForAccount($account, $ym, $prorateFirstMonth);
            }

            $tx->commit();
            return $account;
        } catch (\Throwable $e) {
            if ($tx->isActive) {
                $tx->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Generates monthly recurring fee demands for one account and one `YYYY-MM` period idempotently.
     * Returns count of newly generated demand rows.
     */
    public static function generateMonthlyDemandsForAccount(
        StudentFeeAccount $account,
        string $yearMonth,
        bool $prorateAdmissionMonth = false
    ): int {
        if (!preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $yearMonth, $m)) {
            throw new DomainException('Billing month must be in YYYY-MM format.');
        }
        if ($account->status !== StudentFeeAccount::STATUS_ACTIVE) {
            return 0;
        }

        $year = (int) $m[1];
        $month = (int) $m[2];
        $daysInMonth = (int) cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $periodStart = sprintf('%04d-%02d-01', $year, $month);
        $periodEnd = sprintf('%04d-%02d-%02d', $year, $month, $daysInMonth);

        // Do not bill months strictly prior to the student's enrollment month
        if ($periodEnd < $account->enrollment_date) {
            return 0;
        }

        $billingDay = $account->billing_day ? min((int) $account->billing_day, $daysInMonth) : min(5, $daysInMonth);
        $dueDate = sprintf('%04d-%02d-%02d', $year, $month, $billingDay);
        if ($dueDate < $account->enrollment_date && substr($account->enrollment_date, 0, 7) === $yearMonth) {
            $dueDate = $account->enrollment_date;
        }

        $structure = $account->structure;
        if (!$structure) {
            return 0;
        }

        $monthlyItems = FeeStructureItem::find()
            ->with('feeHead')
            ->where([
                'fee_structure_id' => $structure->id,
                'charge_frequency' => FeeStructureItem::FREQ_MONTHLY,
                'status' => 1,
            ])
            ->all();

        $created = 0;
        $monthLabel = date('F Y', strtotime($periodStart));

        foreach ($monthlyItems as $item) {
            $headCode = $item->feeHead ? $item->feeHead->fee_head_code : ('H' . $item->fee_head_id);
            $headName = $item->feeHead ? $item->feeHead->fee_head_name : ('Head #' . $item->fee_head_id);
            $ref = $headCode . '-' . $yearMonth;

            $exists = StudentFeeDemand::find()
                ->where([
                    'student_fee_account_id' => $account->id,
                    'demand_reference' => $ref,
                ])
                ->exists();
            if ($exists) {
                continue;
            }

            $amount = round((float) $item->amount, 2);
            if ($prorateAdmissionMonth && substr($account->enrollment_date, 0, 7) === $yearMonth) {
                $enrollDay = (int) substr($account->enrollment_date, 8, 2);
                if ($enrollDay > 1) {
                    $billableDays = max(1, $daysInMonth - $enrollDay + 1);
                    $amount = round($amount * ($billableDays / $daysInMonth), 2);
                }
            }

            $demand = new StudentFeeDemand([
                'student_fee_account_id' => $account->id,
                'fee_head_id' => $item->fee_head_id,
                'demand_reference' => $ref,
                'demand_name' => "{$headName} ({$monthLabel})",
                'demand_amount' => $amount,
                'due_date' => $dueDate,
                'billing_period_start' => $periodStart,
                'billing_period_end' => $periodEnd,
                'status' => StudentFeeDemand::STATUS_ACTIVE,
            ]);

            if (!$demand->save()) {
                throw new DomainException('Could not generate monthly demand ' . $ref . ': ' . implode(' ', $demand->getFirstErrors()));
            }
            $created++;
        }

        return $created;
    }

    /**
     * Bulk monthly tuition generator across active MONTHLY / BOTH student fee accounts.
     */
    public static function generateBulkMonthlyDemands(
        string $yearMonth,
        ?int $courseId = null,
        ?int $batchId = null,
        bool $prorateAdmissionMonth = false
    ): array {
        $tx = Yii::$app->db->beginTransaction();
        try {
            $query = StudentFeeAccount::find()
                ->with('structure')
                ->where(['status' => StudentFeeAccount::STATUS_ACTIVE]);

            if ($courseId) {
                $query->andWhere(['course_id' => $courseId]);
            }
            if ($batchId) {
                $query->andWhere(['batch_id' => $batchId]);
            }

            $accountsProcessed = 0;
            $demandsCreated = 0;

            foreach ($query->all() as $account) {
                if (!$account->structure || !in_array($account->structure->fee_model, [
                    FeeStructure::MODEL_MONTHLY,
                    FeeStructure::MODEL_BOTH,
                ], true)) {
                    continue;
                }
                $accountsProcessed++;
                $demandsCreated += self::generateMonthlyDemandsForAccount($account, $yearMonth, $prorateAdmissionMonth);
            }

            $tx->commit();
            return [
                'accountsProcessed' => $accountsProcessed,
                'demandsCreated' => $demandsCreated,
            ];
        } catch (\Throwable $e) {
            if ($tx->isActive) {
                $tx->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Records a fee payment, issues a sequence-locked receipt number if SUCCESS,
     * and allocates against demands (AUTO FIFO or MANUAL map).
     *
     * @param FeePayment $payment
     * @param string $allocationMode 'AUTO' | 'MANUAL' | 'NONE'
     * @param array<int|string, float|string> $manualAllocations [demand_id => amount]
     * @param string $receiptPrefix
     */
    public static function recordPayment(
        FeePayment $payment,
        string $allocationMode = 'AUTO',
        array $manualAllocations = [],
        string $receiptPrefix = 'SNX'
    ): FeePayment {
        $tx = Yii::$app->db->beginTransaction();

        try {
            $account = self::lockAccount((int) $payment->student_fee_account_id);
            if ($account === null) {
                throw new DomainException('Student fee account not found.');
            }
            if ($account->status === StudentFeeAccount::STATUS_CANCELLED) {
                throw new DomainException('Cannot collect payments against a cancelled fee account.');
            }

            if ($payment->payment_status === FeePayment::STATUS_SUCCESS) {
                if (empty($payment->receipt_no)) {
                    $payment->receipt_no = self::issueNextReceiptNo($payment->payment_date, $receiptPrefix);
                }
            } else {
                // Never issue a receipt number before payment verification succeeds
                $payment->receipt_no = null;
            }

            if (!$payment->save()) {
                throw new DomainException('Payment validation failed: ' . implode(' ', $payment->getFirstErrors()));
            }

            if ($payment->payment_status === FeePayment::STATUS_SUCCESS) {
                if ($allocationMode === 'AUTO') {
                    self::allocatePaymentFifoInternal($payment);
                } elseif ($allocationMode === 'MANUAL' && !empty($manualAllocations)) {
                    self::allocatePaymentManualInternal($payment, $manualAllocations);
                }
            }

            $tx->commit();
            return $payment;
        } catch (\Throwable $e) {
            if ($tx->isActive) {
                $tx->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Verifies/confirms a PENDING payment, issues its immutable receipt number,
     * and optionally auto-allocates FIFO against open demands.
     */
    public static function confirmPendingPayment(
        int $paymentId,
        bool $autoAllocate = true,
        string $receiptPrefix = 'SNX'
    ): FeePayment {
        $tx = Yii::$app->db->beginTransaction();

        try {
            $payment = self::lockPayment($paymentId);
            if ($payment === null) {
                throw new DomainException('Payment record not found.');
            }
            if ($payment->payment_status !== FeePayment::STATUS_PENDING) {
                throw new DomainException('Only PENDING payments can be confirmed.');
            }

            $payment->payment_status = FeePayment::STATUS_SUCCESS;
            $payment->receipt_no = self::issueNextReceiptNo($payment->payment_date, $receiptPrefix);

            if (!$payment->save()) {
                throw new DomainException('Could not confirm payment: ' . implode(' ', $payment->getFirstErrors()));
            }

            if ($autoAllocate) {
                self::allocatePaymentFifoInternal($payment);
            }

            $tx->commit();
            return $payment;
        } catch (\Throwable $e) {
            if ($tx->isActive) {
                $tx->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Allocates unapplied credit of an existing SUCCESS payment (FIFO or Manual).
     */
    public static function allocateExistingPayment(
        int $paymentId,
        string $mode = 'AUTO',
        array $manualAllocations = []
    ): FeePayment {
        $tx = Yii::$app->db->beginTransaction();

        try {
            $payment = self::lockPayment($paymentId);
            if ($payment === null) {
                throw new DomainException('Payment record not found.');
            }
            if ($payment->payment_status !== FeePayment::STATUS_SUCCESS) {
                throw new DomainException('Only confirmed (SUCCESS) payments can be allocated to demands.');
            }

            if ($mode === 'AUTO') {
                self::allocatePaymentFifoInternal($payment);
            } else {
                self::allocatePaymentManualInternal($payment, $manualAllocations);
            }

            $tx->commit();
            return $payment;
        } catch (\Throwable $e) {
            if ($tx->isActive) {
                $tx->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Reverses an invalid or bounced payment (distinct from a refund).
     */
    public static function reversePayment(int $paymentId, string $reason = ''): FeePayment
    {
        $tx = Yii::$app->db->beginTransaction();

        try {
            $payment = self::lockPayment($paymentId);
            if ($payment === null) {
                throw new DomainException('Payment record not found.');
            }
            if ($payment->payment_status === FeePayment::STATUS_REVERSED) {
                throw new DomainException('Payment is already reversed.');
            }

            $hasRefunds = FeeRefund::find()
                ->where(['payment_id' => $payment->id])
                ->andWhere(['<>', 'refund_status', FeeRefund::STATUS_REJECTED])
                ->exists();
            if ($hasRefunds) {
                throw new DomainException('Cannot reverse a payment that has active or completed refund records.');
            }

            $payment->payment_status = FeePayment::STATUS_REVERSED;
            if ($reason !== '') {
                $prefix = $payment->remarks ? ($payment->remarks . ' | ') : '';
                $payment->remarks = substr($prefix . 'Reversed: ' . $reason, 0, 255);
            }

            if (!$payment->save()) {
                throw new DomainException('Could not reverse payment: ' . implode(' ', $payment->getFirstErrors()));
            }

            $tx->commit();
            return $payment;
        } catch (\Throwable $e) {
            if ($tx->isActive) {
                $tx->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Creates a FeeAdjustment (DISCOUNT, SCHOLARSHIP, WAIVER, or CORRECTION) and optionally approves immediately.
     */
    public static function createAdjustment(FeeAdjustment $adjustment, bool $approveImmediately = false): FeeAdjustment
    {
        $tx = Yii::$app->db->beginTransaction();

        try {
            // Normalize sign for concession types if user typed a positive number
            if (
                in_array($adjustment->adjustment_type, [
                    FeeAdjustment::TYPE_DISCOUNT,
                    FeeAdjustment::TYPE_SCHOLARSHIP,
                    FeeAdjustment::TYPE_WAIVER,
                ], true)
                && is_numeric($adjustment->amount)
                && (float) $adjustment->amount > 0
            ) {
                $adjustment->amount = -abs((float) $adjustment->amount);
            }

            $adjustment->approval_status = FeeAdjustment::STATUS_PENDING;
            if (!$adjustment->save()) {
                throw new DomainException('Invalid adjustment: ' . implode(' ', $adjustment->getFirstErrors()));
            }

            if ($approveImmediately) {
                self::approveAdjustmentInternal($adjustment);
            }

            $tx->commit();
            return $adjustment;
        } catch (\Throwable $e) {
            if ($tx->isActive) {
                $tx->rollBack();
            }
            throw $e;
        }
    }

    public static function approveAdjustment(int $adjustmentId): FeeAdjustment
    {
        $tx = Yii::$app->db->beginTransaction();

        try {
            $adj = FeeAdjustment::findOne($adjustmentId);
            if ($adj === null) {
                throw new DomainException('Adjustment record not found.');
            }
            if ($adj->approval_status !== FeeAdjustment::STATUS_PENDING) {
                throw new DomainException('Only PENDING adjustments can be approved.');
            }

            self::approveAdjustmentInternal($adj);

            $tx->commit();
            return $adj;
        } catch (\Throwable $e) {
            if ($tx->isActive) {
                $tx->rollBack();
            }
            throw $e;
        }
    }

    public static function rejectAdjustment(int $adjustmentId): FeeAdjustment
    {
        $adj = FeeAdjustment::findOne($adjustmentId);
        if ($adj === null) {
            throw new DomainException('Adjustment record not found.');
        }
        if ($adj->approval_status !== FeeAdjustment::STATUS_PENDING) {
            throw new DomainException('Only PENDING adjustments can be rejected.');
        }
        $adj->approval_status = FeeAdjustment::STATUS_REJECTED;
        $adj->approved_by = Yii::$app->user->isGuest ? null : (int) Yii::$app->user->id;
        $adj->approved_at = date('Y-m-d H:i:s');
        $adj->save(false);
        return $adj;
    }

    /**
     * Initiates a FeeRefund against a confirmed payment with validated FeeRefundAllocations.
     *
     * @param FeeRefund $refund
     * @param array<int|string, float|string> $allocationAmounts [payment_allocation_id => refund_amount]
     * @param bool $completeImmediately
     */
    public static function createRefund(
        FeeRefund $refund,
        array $allocationAmounts = [],
        bool $completeImmediately = false
    ): FeeRefund {
        $tx = Yii::$app->db->beginTransaction();

        try {
            $payment = self::lockPayment((int) $refund->payment_id);
            if ($payment === null) {
                throw new DomainException('Original payment not found.');
            }
            if ($payment->payment_status !== FeePayment::STATUS_SUCCESS) {
                throw new DomainException('Refunds can only be initiated against confirmed (SUCCESS) payments.');
            }

            $account = StudentFeeAccount::findOne((int) $payment->student_fee_account_id);
            $ledger = self::computeAccountLedger($account);
            $pInfo = $ledger['payments'][(int) $payment->id] ?? null;

            if (!$pInfo) {
                throw new DomainException('Unable to compute refundable payment state.');
            }

            $refundAmt = round((float) $refund->refund_amount, 2);
            if ($refundAmt > $pInfo['remaining_refundable'] + 0.009) {
                throw new DomainException(sprintf(
                    'Refund amount (%.2f) exceeds remaining refundable balance (%.2f) on this payment.',
                    $refundAmt,
                    $pInfo['remaining_refundable']
                ));
            }

            if (empty($refund->refund_reference)) {
                $refund->refund_reference = 'RFD-' . date('YmdHis') . '-' . random_int(100, 999);
            }
            $refund->refund_status = FeeRefund::STATUS_PENDING;

            if (!$refund->save()) {
                throw new DomainException('Invalid refund details: ' . implode(' ', $refund->getFirstErrors()));
            }

            $allocSum = 0.0;
            foreach ($allocationAmounts as $payAllocId => $amtRaw) {
                if ($amtRaw === '' || $amtRaw === null || (float) $amtRaw <= 0) {
                    continue;
                }
                $allocId = (int) $payAllocId;
                $amt = round((float) $amtRaw, 2);

                if (!isset($pInfo['allocations'][$allocId])) {
                    throw new DomainException("Payment allocation #{$allocId} does not belong to the refunded payment.");
                }
                $maxAllocRefund = $pInfo['allocations'][$allocId]['remaining_refundable'];
                if ($amt > $maxAllocRefund + 0.009) {
                    throw new DomainException(sprintf(
                        'Refund allocation (%.2f) exceeds refundable portion (%.2f) on allocation #%d.',
                        $amt,
                        $maxAllocRefund,
                        $allocId
                    ));
                }

                $allocSum += $amt;
                $ra = new FeeRefundAllocation([
                    'refund_id' => $refund->id,
                    'payment_allocation_id' => $allocId,
                    'amount' => $amt,
                ]);
                if (!$ra->save()) {
                    throw new DomainException('Invalid refund allocation: ' . implode(' ', $ra->getFirstErrors()));
                }
            }

            if ($allocSum > $refundAmt + 0.009) {
                throw new DomainException(sprintf(
                    'Sum of refund allocations (%.2f) cannot exceed total refund amount (%.2f).',
                    $allocSum,
                    $refundAmt
                ));
            }

            // Ensure refundable advance credit covers any portion of the refund not reversing a demand allocation
            $unreversedPart = round($refundAmt - $allocSum, 2);
            $refundableAdvance = $pInfo['refundable_advance'] ?? $pInfo['unallocated_credit'];
            if ($unreversedPart > $refundableAdvance + 0.009) {
                throw new DomainException(sprintf(
                    'Refund leaves %.2f unallocated to demand reversals, which exceeds refundable advance credit (%.2f). Allocate the refund against the original demand allocations.',
                    $unreversedPart,
                    $refundableAdvance
                ));
            }

            if ($completeImmediately) {
                $userId = Yii::$app->user->isGuest ? null : (int) Yii::$app->user->id;
                $now = date('Y-m-d H:i:s');
                $refund->refund_status = FeeRefund::STATUS_COMPLETED;
                $refund->approved_by = $userId;
                $refund->approved_at = $now;
                $refund->refunded_at = $now;
                $refund->save(false);
            }

            $tx->commit();
            return $refund;
        } catch (\Throwable $e) {
            if ($tx->isActive) {
                $tx->rollBack();
            }
            throw $e;
        }
    }

    public static function updateRefundStatus(int $refundId, string $targetStatus): FeeRefund
    {
        $tx = Yii::$app->db->beginTransaction();

        try {
            $refund = FeeRefund::findOne($refundId);
            if ($refund === null) {
                throw new DomainException('Refund record not found.');
            }

            $userId = Yii::$app->user->isGuest ? null : (int) Yii::$app->user->id;
            $now = date('Y-m-d H:i:s');

            if ($targetStatus === FeeRefund::STATUS_APPROVED && $refund->refund_status === FeeRefund::STATUS_PENDING) {
                $refund->refund_status = FeeRefund::STATUS_APPROVED;
                $refund->approved_by = $userId;
                $refund->approved_at = $now;
            } elseif ($targetStatus === FeeRefund::STATUS_COMPLETED && in_array($refund->refund_status, [FeeRefund::STATUS_PENDING, FeeRefund::STATUS_APPROVED], true)) {
                $refund->refund_status = FeeRefund::STATUS_COMPLETED;
                $refund->approved_by = $refund->approved_by ?: $userId;
                $refund->approved_at = $refund->approved_at ?: $now;
                $refund->refunded_at = $now;
            } elseif ($targetStatus === FeeRefund::STATUS_REJECTED && in_array($refund->refund_status, [FeeRefund::STATUS_PENDING, FeeRefund::STATUS_APPROVED], true)) {
                $refund->refund_status = FeeRefund::STATUS_REJECTED;
                $refund->approved_by = $userId;
                $refund->approved_at = $now;
            } else {
                throw new DomainException("Invalid refund transition from {$refund->refund_status} to {$targetStatus}.");
            }

            $refund->save(false);
            $tx->commit();
            return $refund;
        } catch (\Throwable $e) {
            if ($tx->isActive) {
                $tx->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Resolves parent/student recipient contact and queues a verified reminder notification idempotently.
     */
    public static function queueAccountReminder(
        StudentFeeAccount $account,
        string $channel = FeeNotification::CHANNEL_WHATSAPP,
        ?int $demandId = null
    ): ?FeeNotification {
        $ledger = self::computeAccountLedger($account);
        if ($ledger['totals']['outstanding'] <= 0.009) {
            return null;
        }

        $recipient = self::resolveRecipient($account, $channel);
        if ($recipient === '') {
            return null;
        }

        $type = $ledger['totals']['overdue'] > 0.009
            ? FeeNotification::TYPE_OVERDUE_REMINDER
            : FeeNotification::TYPE_DUE_REMINDER;

        $idempotencyRef = sprintf('REM-%d-%s-%s', (int) $account->id, $channel, date('Ymd'));
        $existing = FeeNotification::find()
            ->where([
                'student_fee_account_id' => $account->id,
                'message_reference' => $idempotencyRef,
            ])
            ->one();

        if ($existing !== null) {
            return $existing;
        }

        $notif = new FeeNotification([
            'student_fee_account_id' => $account->id,
            'demand_id' => $demandId,
            'notification_type' => $type,
            'channel' => $channel,
            'recipient' => $recipient,
            'message_reference' => $idempotencyRef,
            'status' => FeeNotification::STATUS_QUEUED,
            'scheduled_at' => date('Y-m-d H:i:s'),
        ]);
        $notif->save(false);
        return $notif;
    }

    public static function resolveRecipient(StudentFeeAccount $account, string $channel): string
    {
        $info = $account->student ? $account->student->info : null;
        if (!$info) {
            return '';
        }

        if ($channel === FeeNotification::CHANNEL_EMAIL) {
            return (string) ($info->father_email ?: $info->mother_email ?: $info->stu_email_id ?: '');
        }
        if ($channel === FeeNotification::CHANNEL_WHATSAPP) {
            return (string) ($info->father_whatsapp ?: $info->mother_whatsapp ?: $info->stu_whatsapp_no ?: $info->father_mobile ?: $info->stu_mobile_no ?: '');
        }
        return (string) ($info->father_mobile ?: $info->guardian_mobile ?: $info->mother_mobile ?: $info->stu_mobile_no ?: '');
    }

    /**
     * Issues a concurrency-safe sequential receipt number using `fee_receipt_sequences` row locking.
     */
    public static function issueNextReceiptNo(string $paymentDate, string $prefix = 'SNX'): string
    {
        $db = Yii::$app->db;
        $ts = strtotime($paymentDate) ?: time();
        $year = (int) date('Y', $ts);
        $month = (int) date('n', $ts);
        $fyStart = ($month >= 4) ? $year : ($year - 1);
        $fyEndShort = substr((string) ($fyStart + 1), -2);
        $fiscalYear = "{$fyStart}-{$fyEndShort}";
        $now = date('Y-m-d H:i:s');

        if ($db->driverName === 'mysql') {
            $db->createCommand(
                'INSERT IGNORE INTO fee_receipt_sequences (fiscal_year, last_number, updated_at) VALUES (:fy, 0, :now)',
                [':fy' => $fiscalYear, ':now' => $now]
            )->execute();

            $current = (int) $db->createCommand(
                'SELECT last_number FROM fee_receipt_sequences WHERE fiscal_year = :fy FOR UPDATE',
                [':fy' => $fiscalYear]
            )->queryScalar();

            $next = $current + 1;
            $db->createCommand()->update(
                'fee_receipt_sequences',
                ['last_number' => $next, 'updated_at' => $now],
                ['fiscal_year' => $fiscalYear]
            )->execute();
        } else {
            $exists = (new Query())->from('fee_receipt_sequences')->where(['fiscal_year' => $fiscalYear])->exists($db);
            if (!$exists) {
                $db->createCommand()->insert('fee_receipt_sequences', [
                    'fiscal_year' => $fiscalYear,
                    'last_number' => 0,
                    'updated_at' => $now,
                ])->execute();
            }
            $current = (int) (new Query())
                ->select('last_number')
                ->from('fee_receipt_sequences')
                ->where(['fiscal_year' => $fiscalYear])
                ->scalar($db);
            $next = $current + 1;
            $db->createCommand()->update(
                'fee_receipt_sequences',
                ['last_number' => $next, 'updated_at' => $now],
                ['fiscal_year' => $fiscalYear]
            )->execute();
        }

        return sprintf('%s/%s/%06d', $prefix, $fiscalYear, $next);
    }

    private static function allocatePaymentFifoInternal(FeePayment $payment): void
    {
        $account = StudentFeeAccount::findOne((int) $payment->student_fee_account_id);
        self::lockAccountDemands((int) $account->id);
        $ledger = self::computeAccountLedger($account);

        $available = $ledger['payments'][(int) $payment->id]['unallocated_credit'] ?? 0.0;
        if ($available <= 0.009) {
            return;
        }

        foreach ($ledger['demands'] as $dId => $dState) {
            if ($available <= 0.009) {
                break;
            }
            if ($dState['outstanding'] <= 0.009) {
                continue;
            }

            $toApply = round(min($available, $dState['outstanding']), 2);
            self::upsertAllocationInternal((int) $payment->id, (int) $dId, $toApply);
            $available = round($available - $toApply, 2);
        }
    }

    private static function allocatePaymentManualInternal(FeePayment $payment, array $manualAllocations): void
    {
        $account = StudentFeeAccount::findOne((int) $payment->student_fee_account_id);
        self::lockAccountDemands((int) $account->id);
        $ledger = self::computeAccountLedger($account);

        $available = $ledger['payments'][(int) $payment->id]['unallocated_credit'] ?? 0.0;
        $requestedTotal = 0.0;
        $validEntries = [];

        foreach ($manualAllocations as $demandIdRaw => $amountRaw) {
            if ($amountRaw === '' || $amountRaw === null || (float) $amountRaw <= 0) {
                continue;
            }
            $dId = (int) $demandIdRaw;
            $amt = round((float) $amountRaw, 2);

            if (!isset($ledger['demands'][$dId])) {
                throw new DomainException("Demand #{$dId} does not belong to the same student fee account.");
            }

            $dState = $ledger['demands'][$dId];
            if ($dState['demand']->status !== StudentFeeDemand::STATUS_ACTIVE) {
                throw new DomainException("Cannot allocate payment to cancelled demand {$dState['demand']->demand_reference}.");
            }
            if ($amt > $dState['outstanding'] + 0.009) {
                throw new DomainException(sprintf(
                    'Allocation of %.2f exceeds outstanding balance (%.2f) on demand %s.',
                    $amt,
                    $dState['outstanding'],
                    $dState['demand']->demand_reference
                ));
            }

            $requestedTotal += $amt;
            $validEntries[$dId] = $amt;
        }

        if ($requestedTotal > $available + 0.009) {
            throw new DomainException(sprintf(
                'Total allocations (%.2f) exceed unallocated payment balance (%.2f).',
                $requestedTotal,
                $available
            ));
        }

        foreach ($validEntries as $dId => $amt) {
            self::upsertAllocationInternal((int) $payment->id, $dId, $amt);
        }
    }

    private static function upsertAllocationInternal(int $paymentId, int $demandId, float $additionalAmount): void
    {
        $existing = FeePaymentAllocation::findOne([
            'payment_id' => $paymentId,
            'demand_id' => $demandId,
        ]);

        if ($existing !== null) {
            $existing->allocated_amount = round((float) $existing->allocated_amount + $additionalAmount, 2);
            if (!$existing->save()) {
                throw new DomainException('Allocation update failed: ' . implode(' ', $existing->getFirstErrors()));
            }
        } else {
            $alloc = new FeePaymentAllocation([
                'payment_id' => $paymentId,
                'demand_id' => $demandId,
                'allocated_amount' => $additionalAmount,
            ]);
            if (!$alloc->save()) {
                throw new DomainException('Allocation creation failed: ' . implode(' ', $alloc->getFirstErrors()));
            }
        }
    }

    private static function approveAdjustmentInternal(FeeAdjustment $adj): void
    {
        $demand = self::lockDemand((int) $adj->demand_id);
        if ($demand === null || $demand->status !== StudentFeeDemand::STATUS_ACTIVE) {
            throw new DomainException('Cannot approve adjustment on a missing or cancelled demand.');
        }

        $account = StudentFeeAccount::findOne((int) $demand->student_fee_account_id);
        $ledger = self::computeAccountLedger($account);
        $dState = $ledger['demands'][(int) $demand->id];

        $projectedPayable = round($dState['active_amount'] + $dState['approved_adjustments'] + (float) $adj->amount, 2);
        if ($projectedPayable < -0.009) {
            throw new DomainException('Approving this concession would reduce net payable below zero.');
        }
        if ($projectedPayable + 0.009 < $dState['net_allocated']) {
            throw new DomainException(sprintf(
                'Approving this concession would reduce net payable (%.2f) below already allocated payments (%.2f). Initiate a refund first if money is being returned.',
                $projectedPayable,
                $dState['net_allocated']
            ));
        }

        $adj->approval_status = FeeAdjustment::STATUS_APPROVED;
        $adj->approved_by = Yii::$app->user->isGuest ? null : (int) Yii::$app->user->id;
        $adj->approved_at = date('Y-m-d H:i:s');
        $adj->save(false);
    }

    private static function lockAccount(int $accountId): ?StudentFeeAccount
    {
        if (Yii::$app->db->driverName === 'mysql') {
            return StudentFeeAccount::findBySql(
                'SELECT * FROM student_fee_accounts WHERE id = :id FOR UPDATE',
                [':id' => $accountId]
            )->one();
        }
        return StudentFeeAccount::findOne($accountId);
    }

    private static function lockPayment(int $paymentId): ?FeePayment
    {
        if (Yii::$app->db->driverName === 'mysql') {
            return FeePayment::findBySql(
                'SELECT * FROM fee_payments WHERE id = :id FOR UPDATE',
                [':id' => $paymentId]
            )->one();
        }
        return FeePayment::findOne($paymentId);
    }

    private static function lockDemand(int $demandId): ?StudentFeeDemand
    {
        if (Yii::$app->db->driverName === 'mysql') {
            return StudentFeeDemand::findBySql(
                'SELECT * FROM student_fee_demands WHERE id = :id FOR UPDATE',
                [':id' => $demandId]
            )->one();
        }
        return StudentFeeDemand::findOne($demandId);
    }

    private static function lockAccountDemands(int $accountId): void
    {
        if (Yii::$app->db->driverName === 'mysql') {
            Yii::$app->db->createCommand(
                'SELECT id FROM student_fee_demands WHERE student_fee_account_id = :aid FOR UPDATE',
                [':aid' => $accountId]
            )->queryAll();
        }
    }
}
