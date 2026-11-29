<?php

use yii\db\Migration;

/**
 * Creates tables for the Admission module:
 * admission_enquiries and admission_applications.
 */
class m261129_000001_create_admission_tables extends Migration
{
    public function safeUp()
    {
        $options = $this->db->driverName === 'mysql'
            ? 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
            : null;

        if ($this->db->getTableSchema('admission_enquiries', true) === null) {
            $this->createTable('admission_enquiries', [
                'id' => $this->primaryKey()->unsigned(),
                'enquiry_no' => $this->string(30),
                'student_name' => $this->string(150)->notNull(),
                'phone' => $this->string(20)->notNull(),
                'email' => $this->string(150),
                'guardian_name' => $this->string(100),
                'course_id' => $this->integer(),
                'previous_school' => $this->string(150),
                'message' => $this->text(),
                'status' => $this->string(20)->notNull()->defaultValue('new'),
                'follow_up_date' => $this->date(),
                'staff_remarks' => $this->text(),
                'created_at' => $this->dateTime(),
                'updated_at' => $this->dateTime(),
                'updated_by' => $this->integer(),
            ], $options);

            $this->createIndex('uq_admission_enquiries_no', 'admission_enquiries', 'enquiry_no', true);
            $this->createIndex('idx_admission_enquiries_course', 'admission_enquiries', 'course_id');
            $this->createIndex('idx_admission_enquiries_status', 'admission_enquiries', 'status');
            $this->createIndex('idx_admission_enquiries_phone', 'admission_enquiries', 'phone');
        }

        if ($this->db->getTableSchema('admission_applications', true) === null) {
            $this->createTable('admission_applications', [
                'id' => $this->primaryKey()->unsigned(),
                'application_no' => $this->string(30),
                'enquiry_id' => $this->integer()->unsigned(),
                'first_name' => $this->string(150)->notNull(),
                'middle_name' => $this->string(150),
                'last_name' => $this->string(150),
                'gender' => $this->string(20),
                'dob' => $this->date(),
                'phone' => $this->string(20)->notNull(),
                'whatsapp_no' => $this->string(20),
                'email' => $this->string(150),
                'father_name' => $this->string(100),
                'father_mobile' => $this->string(20),
                'mother_name' => $this->string(100),
                'guardian_name' => $this->string(100),
                'address_line' => $this->string(255),
                'city' => $this->string(80),
                'state' => $this->string(80),
                'pincode' => $this->string(10),
                'prev_school_name' => $this->string(150),
                'prev_class' => $this->string(30),
                'course_id' => $this->integer(),
                'batch_id' => $this->integer(),
                'section_id' => $this->integer(),
                'admission_date' => $this->date(),
                'status' => $this->string(20)->notNull()->defaultValue('pending'),
                'remarks' => $this->text(),
                'stu_master_id' => $this->integer()->unsigned(),
                'created_by' => $this->integer(),
                'created_at' => $this->dateTime(),
                'updated_by' => $this->integer(),
                'updated_at' => $this->dateTime(),
            ], $options);

            $this->createIndex('uq_admission_applications_no', 'admission_applications', 'application_no', true);
            $this->createIndex('idx_admission_applications_enquiry', 'admission_applications', 'enquiry_id');
            $this->createIndex('idx_admission_applications_course', 'admission_applications', 'course_id');
            $this->createIndex('idx_admission_applications_batch', 'admission_applications', 'batch_id');
            $this->createIndex('idx_admission_applications_status', 'admission_applications', 'status');
            $this->createIndex('idx_admission_applications_student', 'admission_applications', 'stu_master_id');
        }
    }

    public function safeDown()
    {
        foreach (['admission_applications', 'admission_enquiries'] as $table) {
            if ($this->db->getTableSchema($table, true) !== null) {
                $this->dropTable($table);
            }
        }
    }
}
