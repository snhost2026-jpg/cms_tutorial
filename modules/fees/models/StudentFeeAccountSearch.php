<?php

namespace app\modules\fees\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search model for StudentFeeAccount records.
 */
class StudentFeeAccountSearch extends StudentFeeAccount
{
    public $q;

    public function formName()
    {
        return '';
    }

    public function rules()
    {
        return [
            [['q', 'status'], 'trim'],
            [['q'], 'string', 'max' => 150],
            [['student_id', 'course_id', 'batch_id', 'fee_structure_id', 'academic_session_id'], 'integer'],
            [['status'], 'in', 'range' => array_keys(StudentFeeAccount::statusOptions())],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search(array $params, int $pageSize = 25): ActiveDataProvider
    {
        $query = StudentFeeAccount::find()
            ->with(['student.info', 'course', 'batch', 'structure']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => $pageSize],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'student_fee_accounts.student_id' => $this->student_id,
            'student_fee_accounts.course_id' => $this->course_id,
            'student_fee_accounts.batch_id' => $this->batch_id,
            'student_fee_accounts.fee_structure_id' => $this->fee_structure_id,
            'student_fee_accounts.academic_session_id' => $this->academic_session_id,
            'student_fee_accounts.status' => $this->status ?: null,
        ]);

        if ($this->q !== null && $this->q !== '') {
            $query->joinWith(['student.info']);
            $query->andWhere([
                'or',
                ['like', 'stu_info.stu_unique_id', $this->q],
                ['like', 'stu_info.stu_mobile_no', $this->q],
                ['like', "CONCAT_WS(' ', stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name)", $this->q],
            ]);
        }

        return $dataProvider;
    }
}
