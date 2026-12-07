<?php

namespace app\modules\employee\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search model for Employee records joined with EmployeeInfo.
 */
class EmployeeSearch extends Model
{
    public $q;
    public $employee_type;
    public $status;
    public $department;

    public function formName()
    {
        return '';
    }

    public function rules()
    {
        return [
            [['q', 'employee_type', 'status', 'department'], 'trim'],
            [['q', 'department'], 'string', 'max' => 150],
            [['employee_type'], 'in', 'range' => array_keys(EmployeeInfo::getTypeOptions())],
            [['status'], 'in', 'range' => ['0', '1', 0, 1]],
        ];
    }

    public function attributeLabels()
    {
        return [
            'q' => 'Search',
            'employee_type' => 'Employee Type',
            'status' => 'Status',
            'department' => 'Department',
        ];
    }

    public function search(array $params, int $pageSize = 25): ActiveDataProvider
    {
        $query = Employee::find()->joinWith('info');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => $pageSize],
            'sort' => [
                'defaultOrder' => ['emp_master_id' => SORT_ASC],
                'attributes' => [
                    'emp_master_id',
                    'is_status',
                    'employee_code' => [
                        'asc' => ['emp_info.employee_code' => SORT_ASC],
                        'desc' => ['emp_info.employee_code' => SORT_DESC],
                    ],
                    'name' => [
                        'asc' => ['emp_info.emp_first_name' => SORT_ASC, 'emp_info.emp_last_name' => SORT_ASC],
                        'desc' => ['emp_info.emp_first_name' => SORT_DESC, 'emp_info.emp_last_name' => SORT_DESC],
                    ],
                ],
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        if ($this->q !== null && $this->q !== '') {
            $conditions = [
                'or',
                ['like', 'emp_info.employee_code', $this->q],
                ['like', 'emp_info.emp_first_name', $this->q],
                ['like', 'emp_info.emp_middle_name', $this->q],
                ['like', 'emp_info.emp_last_name', $this->q],
                ['like', 'emp_info.emp_email_id', $this->q],
                ['like', 'emp_info.emp_mobile_no', $this->q],
                ['like', 'emp_info.department', $this->q],
                ['like', 'emp_info.designation', $this->q],
            ];
            if (ctype_digit($this->q)) {
                $conditions[] = ['emp_master.emp_master_id' => (int) $this->q];
            }
            $query->andWhere($conditions);
        }

        if ($this->employee_type !== null && $this->employee_type !== '') {
            $query->andWhere(['emp_info.employee_type' => $this->employee_type]);
        }

        if ($this->department !== null && $this->department !== '') {
            $query->andWhere(['like', 'emp_info.department', $this->department]);
        }

        if ($this->status !== null && $this->status !== '') {
            $query->andWhere(['emp_master.is_status' => (int) $this->status]);
        }

        return $dataProvider;
    }
}
