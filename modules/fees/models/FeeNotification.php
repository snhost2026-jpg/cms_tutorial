<?php

namespace app\modules\fees\models;

use yii\db\ActiveRecord;

/**
 * Table `fee_notifications`.
 *
 * @property int $id
 * @property int $student_fee_account_id
 * @property int|null $demand_id
 * @property string $notification_type
 * @property string $channel
 * @property string $recipient
 * @property string|null $message_reference
 * @property string $status
 * @property string|null $scheduled_at
 * @property string|null $sent_at
 * @property string $created_at
 *
 * @property-read StudentFeeAccount $account
 * @property-read StudentFeeDemand|null $demand
 */
class FeeNotification extends ActiveRecord
{
    public const TYPE_DUE_REMINDER = 'DUE_REMINDER';
    public const TYPE_OVERDUE_REMINDER = 'OVERDUE_REMINDER';
    public const TYPE_PAYMENT_RECEIPT = 'PAYMENT_RECEIPT';
    public const TYPE_REFUND_UPDATE = 'REFUND_UPDATE';

    public const CHANNEL_SMS = 'SMS';
    public const CHANNEL_WHATSAPP = 'WHATSAPP';
    public const CHANNEL_EMAIL = 'EMAIL';

    public const STATUS_QUEUED = 'QUEUED';
    public const STATUS_SENT = 'SENT';
    public const STATUS_DELIVERED = 'DELIVERED';
    public const STATUS_FAILED = 'FAILED';

    public static function tableName()
    {
        return 'fee_notifications';
    }

    public function init(): void
    {
        parent::init();
        if ($this->isNewRecord) {
            $this->status = $this->status ?? self::STATUS_QUEUED;
            $this->channel = $this->channel ?? self::CHANNEL_WHATSAPP;
        }
    }

    public static function typeOptions(): array
    {
        return [
            self::TYPE_DUE_REMINDER => 'Upcoming Due Reminder',
            self::TYPE_OVERDUE_REMINDER => 'Overdue Fee Reminder',
            self::TYPE_PAYMENT_RECEIPT => 'Payment Receipt Alert',
            self::TYPE_REFUND_UPDATE => 'Refund Status Alert',
        ];
    }

    public static function channelOptions(): array
    {
        return [
            self::CHANNEL_WHATSAPP => 'WhatsApp',
            self::CHANNEL_SMS => 'SMS',
            self::CHANNEL_EMAIL => 'Email',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_QUEUED => 'Queued',
            self::STATUS_SENT => 'Sent',
            self::STATUS_DELIVERED => 'Delivered',
            self::STATUS_FAILED => 'Failed',
        ];
    }

    public function rules()
    {
        return [
            [['recipient', 'message_reference'], 'trim'],
            [['demand_id', 'message_reference', 'scheduled_at', 'sent_at'], 'default', 'value' => null],
            [['status'], 'default', 'value' => self::STATUS_QUEUED],
            [['student_fee_account_id', 'notification_type', 'channel', 'recipient'], 'required'],
            [['student_fee_account_id', 'demand_id'], 'integer', 'min' => 1],
            [['notification_type'], 'in', 'range' => array_keys(self::typeOptions())],
            [['channel'], 'in', 'range' => array_keys(self::channelOptions())],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
            [['recipient'], 'string', 'max' => 255],
            [['message_reference'], 'string', 'max' => 150],
        ];
    }

    public function getAccount()
    {
        return $this->hasOne(StudentFeeAccount::class, ['id' => 'student_fee_account_id']);
    }

    public function getDemand()
    {
        return $this->hasOne(StudentFeeDemand::class, ['id' => 'demand_id']);
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if ($insert && empty($this->created_at)) {
            $this->created_at = date('Y-m-d H:i:s');
        }
        return true;
    }
}
