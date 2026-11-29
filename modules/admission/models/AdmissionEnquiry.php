<?php

namespace app\modules\admission\models;

use app\modules\course\models\Course;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * Admission Enquiry model (supports public guest submissions and staff follow-ups).
 *
 * @property int $id
 * @property string|null $enquiry_no
 * @property string $student_name
 * @property string $phone
 * @property string|null $email
 * @property string|null $guardian_name
 * @property int|null $course_id
 * @property string|null $previous_school
 * @property string|null $message
 * @property string $status
 * @property string|null $follow_up_date
 * @property string|null $staff_remarks
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $updated_by
 */
class AdmissionEnquiry extends ActiveRecord
{
    const STATUS_NEW = 'new';
    const STATUS_CONTACTED = 'contacted';
    const STATUS_CONVERTED = 'converted';
    const STATUS_CLOSED = 'closed';

    public static function tableName()
    {
        return 'admission_enquiries';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('NOW()'),
            ],
        ];
    }

    public function rules()
    {
        return [
            [['student_name', 'phone'], 'required'],
            [['student_name', 'phone', 'email', 'guardian_name', 'previous_school', 'message', 'staff_remarks', 'follow_up_date'], 'trim'],
            [['email', 'guardian_name', 'previous_school', 'message', 'staff_remarks', 'follow_up_date'], 'default', 'value' => null],
            [['student_name', 'email', 'previous_school'], 'string', 'max' => 150],
            [['guardian_name'], 'string', 'max' => 100],
            [['phone'], 'string', 'max' => 20],
            [['enquiry_no'], 'string', 'max' => 30],
            [['email'], 'email'],
            [['course_id', 'updated_by'], 'integer'],
            [['course_id'], 'default', 'value' => null],
            [['follow_up_date'], 'date', 'format' => 'php:Y-m-d'],
            [['message', 'staff_remarks'], 'string'],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
            [['status'], 'default', 'value' => self::STATUS_NEW],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'enquiry_no' => 'Enquiry No.',
            'student_name' => 'Student / Applicant Name',
            'phone' => 'Phone / Mobile Number',
            'email' => 'Email Address',
            'guardian_name' => 'Parent / Guardian Name',
            'course_id' => 'Course Interested In',
            'previous_school' => 'Previous School / Institute',
            'message' => 'Query / Message',
            'status' => 'Status',
            'follow_up_date' => 'Follow-up Date',
            'staff_remarks' => 'Staff Follow-up Notes',
            'created_at' => 'Submitted On',
            'updated_at' => 'Updated On',
        ];
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        if (Yii::$app->has('user') && !Yii::$app->user->isGuest) {
            $this->updated_by = (int) Yii::$app->user->id;
        }
        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        if ($insert && empty($this->enquiry_no)) {
            $code = 'ENQ' . date('Y') . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
            $this->updateAttributes(['enquiry_no' => $code]);
            $this->enquiry_no = $code;
        }
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_NEW => 'New',
            self::STATUS_CONTACTED => 'Contacted',
            self::STATUS_CONVERTED => 'Converted to Application',
            self::STATUS_CLOSED => 'Closed',
        ];
    }

    public function getStatusBadgeClass(): string
    {
        switch ($this->status) {
            case self::STATUS_NEW:
                return 'bg-primary-subtle text-primary border border-primary-subtle';
            case self::STATUS_CONTACTED:
                return 'bg-warning-subtle text-warning border border-warning-subtle';
            case self::STATUS_CONVERTED:
                return 'bg-success-subtle text-success border border-success-subtle';
            default:
                return 'bg-secondary-subtle text-secondary border border-secondary-subtle';
        }
    }

    public function getCourse()
    {
        return $this->hasOne(Course::class, ['id' => 'course_id']);
    }

    public function getApplications()
    {
        return $this->hasMany(AdmissionApplication::class, ['enquiry_id' => 'id']);
    }
}
