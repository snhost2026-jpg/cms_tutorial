<?php

namespace app\modules\academic\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search model for SubjectAssign records.
 */
class SubjectAssignSearch extends SubjectAssign
{
    public $q;

    public function formName()
    {
        return '';
    }

    public function rules()
    {
        return [
            [['q', 'subject_code'], 'trim'],
            [['q', 'subject_code'], 'string', 'max' => 100],
            [['course_id', 'Batch_id', 'section_id', 'employ_master_id'], 'integer'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search(array $params, int $pageSize = 25): ActiveDataProvider
    {
        $query = SubjectAssign::find()->with(['course', 'batch', 'section', 'employee.info']);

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
            'subject_assign.course_id' => $this->course_id,
            'subject_assign.Batch_id' => $this->Batch_id,
            'subject_assign.section_id' => $this->section_id,
            'subject_assign.employ_master_id' => $this->employ_master_id,
        ]);

        if ($this->subject_code !== null && $this->subject_code !== '') {
            $query->andWhere(['subject_assign.subject_code' => $this->subject_code]);
        }

        if ($this->q !== null && $this->q !== '') {
            $query->joinWith(['employee.info']);
            $query->andWhere([
                'or',
                ['like', 'subject_assign.subject_code', $this->q],
                ['like', 'emp_info.employee_code', $this->q],
                ['like', "CONCAT_WS(' ', emp_info.emp_first_name, emp_info.emp_last_name)", $this->q],
            ]);
        }

        return $dataProvider;
    }
}
