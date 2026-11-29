<?php

namespace app\modules\admission\models;

use app\models\User;
use app\modules\course\models\Batch;
use app\modules\course\models\Course;
use app\modules\course\models\Section;
use app\modules\student\models\StuInfo;
use app\modules\student\models\StuMaster;
use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * Formal Admission Application model with one-click enrollment into Student module.
 *
 * @property int $id
 * @property string|null $application_no
 * @property int|null $enquiry_id
 * @property string $first_name
 * @property string|null $middle_name
 * @property string|null $last_name
 * @property string|null $gender
 * @property string|null $dob
 * @property string $phone
 * @property string|null $whatsapp_no
 * @property string|null $email
 * @property string|null $father_name
 * @property string|null $father_mobile
 * @property string|null $mother_name
 * @property string|null $guardian_name
 * @property string|null $address_line
 * @property string|null $city
 * @property string|null $state
 * @property string|null $pincode
 * @property string|null $prev_school_name
 * @property string|null $prev_class
 * @property int|null $course_id
 * @property int|null $batch_id
 * @property int|null $section_id
 * @property string|null $admission_date
 * @property string $status
 * @property string|null $remarks
 * @property int|null $stu_master_id
 * @property int|null $created_by
 * @property string|null $created_at
 * @property int|null $updated_by
 * @property string|null $updated_at
 */
class AdmissionApplication extends ActiveRecord
{
    const STATUS_PENDING = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_ENROLLED = 'enrolled';
    const STATUS_REJECTED = 'rejected';

    public static function tableName()
    {
        return 'admission_applications';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('NOW()'),
            ],
            [
                'class' => BlameableBehavior::class,
            ],
        ];
    }

    public function rules()
    {
        $nullables = [
            'middle_name', 'last_name', 'gender', 'dob', 'whatsapp_no', 'email',
            'father_name', 'father_mobile', 'mother_name', 'guardian_name',
            'address_line', 'city', 'state', 'pincode', 'prev_school_name',
            'prev_class', 'admission_date', 'remarks',
        ];

        return [
            [['first_name', 'phone'], 'required'],
            [['first_name', 'phone'], 'trim'],
            [$nullables, 'trim'],
            [$nullables, 'default', 'value' => null],

            [['first_name', 'middle_name', 'last_name', 'email', 'prev_school_name'], 'string', 'max' => 150],
            [['father_name', 'mother_name', 'guardian_name'], 'string', 'max' => 100],
            [['city', 'state'], 'string', 'max' => 80],
            [['address_line'], 'string', 'max' => 255],
            [['phone', 'whatsapp_no', 'father_mobile', 'gender'], 'string', 'max' => 20],
            [['application_no', 'prev_class'], 'string', 'max' => 30],
            [['pincode'], 'string', 'max' => 10],
            [['email'], 'email'],
            [['gender'], 'in', 'range' => array_keys(StuInfo::genderOptions())],
            [['dob', 'admission_date'], 'date', 'format' => 'php:Y-m-d'],
            [['enquiry_id', 'course_id', 'batch_id', 'section_id', 'stu_master_id'], 'integer'],
            [['enquiry_id', 'course_id', 'batch_id', 'section_id', 'stu_master_id'], 'default', 'value' => null],
            [['remarks'], 'string'],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
            [['status'], 'default', 'value' => self::STATUS_PENDING],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'application_no' => 'Application No.',
            'enquiry_id' => 'Source Enquiry',
            'first_name' => 'First Name',
            'middle_name' => 'Middle Name',
            'last_name' => 'Last Name',
            'gender' => 'Gender',
            'dob' => 'Date of Birth',
            'phone' => 'Mobile Number',
            'whatsapp_no' => 'WhatsApp Number',
            'email' => 'Email Address',
            'father_name' => 'Father Name',
            'father_mobile' => 'Father Mobile',
            'mother_name' => 'Mother Name',
            'guardian_name' => 'Guardian Name',
            'address_line' => 'Address',
            'city' => 'City',
            'state' => 'State',
            'pincode' => 'Pincode',
            'prev_school_name' => 'Previous School',
            'prev_class' => 'Previous Class',
            'course_id' => 'Course',
            'batch_id' => 'Batch',
            'section_id' => 'Section',
            'admission_date' => 'Admission Date',
            'status' => 'Status',
            'remarks' => 'Remarks / Notes',
            'stu_master_id' => 'Enrolled Student',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        if ($insert && empty($this->application_no)) {
            $code = 'ADM' . date('Y') . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
            $this->updateAttributes(['application_no' => $code]);
            $this->application_no = $code;
        }
    }

    public function getFullName(): string
    {
        return implode(' ', array_filter([$this->first_name, $this->middle_name, $this->last_name]));
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_PENDING => 'Pending Review',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_ENROLLED => 'Enrolled',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }

    public function getStatusBadgeClass(): string
    {
        switch ($this->status) {
            case self::STATUS_APPROVED:
                return 'bg-info-subtle text-info border border-info-subtle';
            case self::STATUS_ENROLLED:
                return 'bg-success-subtle text-success border border-success-subtle';
            case self::STATUS_REJECTED:
                return 'bg-danger-subtle text-danger border border-danger-subtle';
            default:
                return 'bg-warning-subtle text-warning border border-warning-subtle';
        }
    }

    /** Pre-fills application fields when converting an AdmissionEnquiry */
    public function populateFromEnquiry(AdmissionEnquiry $enquiry): void
    {
        $this->enquiry_id = $enquiry->id;
        $parts = preg_split('/\s+/', trim((string) $enquiry->student_name));
        if (count($parts) === 1) {
            $this->first_name = $parts[0];
        } elseif (count($parts) === 2) {
            $this->first_name = $parts[0];
            $this->last_name = $parts[1];
        } elseif (count($parts) >= 3) {
            $this->first_name = array_shift($parts);
            $this->last_name = array_pop($parts);
            $this->middle_name = implode(' ', $parts);
        }

        $this->phone = $enquiry->phone;
        $this->email = $enquiry->email;
        $this->guardian_name = $enquiry->guardian_name;
        $this->course_id = $enquiry->course_id;
        $this->prev_school_name = $enquiry->previous_school;
        if ($enquiry->message) {
            $this->remarks = 'From Enquiry ' . $enquiry->enquiry_no . ': ' . $enquiry->message;
        }
    }

    /**
     * Enrolls this applicant directly into the Student module (StuInfo + StuMaster + optional User login).
     *
     * @return array{master: StuMaster, info: StuInfo, tempPassword: string|null}
     */
    public function enrollAsStudent(): array
    {
        if ($this->stu_master_id || $this->status === self::STATUS_ENROLLED) {
            throw new \RuntimeException('This application is already enrolled as a student.');
        }

        $studentModule = Yii::$app->getModule('student');
        $prefix = $studentModule && isset($studentModule->registrationPrefix) ? $studentModule->registrationPrefix : 'T';
        $createLogin = $studentModule && !empty($studentModule->createLogin);
        $loginRole = $studentModule && isset($studentModule->loginRole) ? $studentModule->loginRole : 'Student';
        $passwordHasher = $studentModule && isset($studentModule->passwordHasher) ? $studentModule->passwordHasher : null;

        $tx = Yii::$app->db->beginTransaction();
        try {
            $info = new StuInfo([
                'application_no' => $this->application_no,
                'stu_first_name' => $this->first_name,
                'stu_middle_name' => $this->middle_name,
                'stu_last_name' => $this->last_name,
                'stu_gender' => $this->gender,
                'stu_dob' => $this->dob,
                'stu_mobile_no' => $this->phone,
                'stu_whatsapp_no' => $this->whatsapp_no,
                'stu_email_id' => $this->email,
                'stu_admission_date' => $this->admission_date ?: date('Y-m-d'),
                'father_name' => $this->father_name,
                'father_mobile' => $this->father_mobile,
                'mother_name' => $this->mother_name,
                'guardian_name' => $this->guardian_name,
                'address_line' => $this->address_line,
                'city' => $this->city,
                'state' => $this->state,
                'pincode' => $this->pincode,
                'prev_school_name' => $this->prev_school_name,
                'prev_class' => $this->prev_class,
            ]);

            if (!$info->save()) {
                $firstErrors = $info->getFirstErrors();
                throw new \RuntimeException(reset($firstErrors) ?: 'Could not save student profile.');
            }

            $info->stu_unique_id = $prefix . date('Y') . str_pad((string) $info->stu_info_id, 5, '0', STR_PAD_LEFT);

            $master = new StuMaster([
                'stu_master_stu_info_id' => $info->stu_info_id,
                'stu_master_course_id' => $this->course_id,
                'stu_master_batch_id' => $this->batch_id,
                'stu_master_section_id' => $this->section_id,
                'is_status' => StuMaster::STATUS_ACTIVE,
            ]);

            $tempPassword = null;
            if ($createLogin) {
                $password = $info->stu_unique_id;
                $hash = $passwordHasher
                    ? call_user_func($passwordHasher, $password)
                    : Yii::$app->security->generatePasswordHash($password);

                $user = new User();
                $user->username = $info->stu_unique_id;
                $user->email = $info->stu_email_id ?: '';
                $user->auth_key = Yii::$app->security->generateRandomString();
                $user->password_hash = $hash;
                $user->status = 10;
                $user->created_at = time();
                $user->updated_at = time();
                if (!$user->save(false)) {
                    throw new \RuntimeException('Could not create student login account.');
                }

                $authManager = Yii::$app->authManager;
                $role = $authManager->getRole($loginRole);
                if ($role === null) {
                    $role = $authManager->createRole($loginRole);
                    $role->description = 'Student login account';
                    $authManager->add($role);
                }
                $authManager->assign($role, $user->id);

                $master->stu_master_user_id = $user->id;
                $tempPassword = $password;
            }

            if (!$master->save()) {
                $firstErrors = $master->getFirstErrors();
                throw new \RuntimeException(reset($firstErrors) ?: 'Could not create student record.');
            }

            $info->updateAttributes([
                'stu_info_stu_master_id' => $master->stu_master_id,
                'stu_unique_id' => $info->stu_unique_id,
            ]);

            $this->stu_master_id = $master->stu_master_id;
            $this->status = self::STATUS_ENROLLED;
            if (!$this->admission_date) {
                $this->admission_date = date('Y-m-d');
            }
            $this->save(false);

            if ($this->enquiry_id) {
                AdmissionEnquiry::updateAll(
                    ['status' => AdmissionEnquiry::STATUS_CONVERTED],
                    ['id' => $this->enquiry_id]
                );
            }

            $tx->commit();
            return ['master' => $master, 'info' => $info, 'tempPassword' => $tempPassword];
        } catch (\Throwable $e) {
            $tx->rollBack();
            throw $e;
        }
    }

    public function getEnquiry()
    {
        return $this->hasOne(AdmissionEnquiry::class, ['id' => 'enquiry_id']);
    }

    public function getCourse()
    {
        return $this->hasOne(Course::class, ['id' => 'course_id']);
    }

    public function getBatch()
    {
        return $this->hasOne(Batch::class, ['id' => 'batch_id']);
    }

    public function getSection()
    {
        return $this->hasOne(Section::class, ['id' => 'section_id']);
    }

    public function getStudent()
    {
        return $this->hasOne(StuMaster::class, ['stu_master_id' => 'stu_master_id']);
    }
}
