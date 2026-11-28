<?php

namespace app\modules\fees\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Table `fee_payments`.
 *
 * @property int $id
 * @property int $student_fee_account_id
 * @property string|null $receipt_no
 * @property string|float $amount_paid
 * @property string $payment_date
 * @property string $payment_mode
 * @property string|null $transaction_reference
 * @property string|null $payment_gateway
 * @property string|null $gateway_payment_id
 * @property string $payment_status
 * @property int|null $received_by
 * @property string|null $remarks
 * @property int|null $created_by
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read StudentFeeAccount $account
 * @property-read FeePaymentAllocation[] $allocations
 * @property-read FeeRefund[] $refunds
 */
class FeePayment extends ActiveRecord
{
    public const MODE_CASH = 'CASH';
    public const MODE_UPI = 'UPI';
    public const MODE_CARD = 'CARD';
    public const MODE_BANK_TRANSFER = 'BANK_TRANSFER';
    public const MODE_CHEQUE = 'CHEQUE';
    public const MODE_ONLINE = 'ONLINE';

    public const STATUS_PENDING = 'PENDING';
    public const STATUS_SUCCESS = 'SUCCESS';
    public const STATUS_FAILED = 'FAILED';
    public const STATUS_REVERSED = 'REVERSED';

    public static function tableName()
    {
        return 'fee_payments';
    }

    public function init(): void
    {
        parent::init();
        if ($this->isNewRecord) {
            $this->payment_status = $this->payment_status ?? self::STATUS_SUCCESS;
            $this->payment_mode = $this->payment_mode ?? self::MODE_CASH;
            $this->payment_date = $this->payment_date ?? date('Y-m-d H:i:s');
        }
    }

    public static function modeOptions(): array
    {
        return [
            self::MODE_CASH => 'Cash',
            self::MODE_UPI => 'UPI',
            self::MODE_CARD => 'Debit / Credit Card',
            self::MODE_BANK_TRANSFER => 'Bank Transfer (NEFT/IMPS/RTGS)',
            self::MODE_CHEQUE => 'Cheque / DD',
            self::MODE_ONLINE => 'Online Gateway',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_PENDING => 'Pending Verification',
            self::STATUS_SUCCESS => 'Confirmed (Success)',
            self::STATUS_FAILED => 'Failed',
            self::STATUS_REVERSED => 'Reversed',
        ];
    }

    public function rules()
    {
        return [
            [['receipt_no', 'transaction_reference', 'payment_gateway', 'gateway_payment_id', 'remarks'], 'trim'],
            [['receipt_no', 'transaction_reference', 'payment_gateway', 'gateway_payment_id', 'remarks'], 'default', 'value' => null],
            [['payment_status'], 'default', 'value' => self::STATUS_PENDING],

            [['student_fee_account_id', 'amount_paid', 'payment_date', 'payment_mode'], 'required'],
            [['student_fee_account_id'], 'integer', 'min' => 1],
            [['amount_paid'], 'number', 'min' => 0.01],
            [['payment_mode'], 'in', 'range' => array_keys(self::modeOptions())],
            [['payment_status'], 'in', 'range' => array_keys(self::statusOptions())],
            [['receipt_no'], 'string', 'max' => 60],
            [['receipt_no'], 'unique'],
            [['receipt_no'], 'validateReceiptImmutability'],
            [['transaction_reference', 'gateway_payment_id'], 'string', 'max' => 150],
            [['payment_gateway'], 'string', 'max' => 50],
            [['remarks'], 'string', 'max' => 255],
            [['student_fee_account_id'], 'exist', 'targetClass' => StudentFeeAccount::class, 'targetAttribute' => ['student_fee_account_id' => 'id']],
        ];
    }

    public function validateReceiptImmutability($attribute): void
    {
        if (!$this->isNewRecord) {
            $old = $this->getOldAttribute('receipt_no');
            if ($old !== null && $old !== '' && $this->receipt_no !== $old) {
                $this->addError($attribute, 'Issued receipt numbers are immutable and cannot be changed.');
            }
        }
    }

    public function getAccount()
    {
        return $this->hasOne(StudentFeeAccount::class, ['id' => 'student_fee_account_id']);
    }

    public function getAllocations()
    {
        return $this->hasMany(FeePaymentAllocation::class, ['payment_id' => 'id'])->orderBy(['id' => SORT_ASC]);
    }

    public function getRefunds()
    {
        return $this->hasMany(FeeRefund::class, ['payment_id' => 'id'])->orderBy(['id' => SORT_DESC]);
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        $userId = (Yii::$app->has('user', true) && !Yii::$app->user->isGuest) ? (int) Yii::$app->user->id : null;
        $now = date('Y-m-d H:i:s');
        if ($insert) {
            $this->created_by = $this->created_by ?? $userId;
            $this->received_by = $this->received_by ?? $userId;
            if (empty($this->created_at)) {
                $this->created_at = $now;
            }
        }
        $this->updated_at = $now;
        return true;
    }
}
