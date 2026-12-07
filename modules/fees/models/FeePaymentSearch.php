<?php

namespace app\modules\fees\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search model for FeePayment records.
 */
class FeePaymentSearch extends FeePayment
{
    public $q;
    public $date_from;
    public $date_to;

    public function formName()
    {
        return '';
    }

    public function rules()
    {
        return [
            [['q', 'payment_status', 'payment_mode', 'date_from', 'date_to'], 'trim'],
            [['q'], 'string', 'max' => 150],
            [['student_fee_account_id'], 'integer'],
            [['payment_status'], 'in', 'range' => array_keys(FeePayment::statusOptions())],
            [['payment_mode'], 'in', 'range' => array_keys(FeePayment::modeOptions())],
            [['date_from', 'date_to'], 'date', 'format' => 'php:Y-m-d'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search(array $params, int $pageSize = 25): ActiveDataProvider
    {
        $query = FeePayment::find()
            ->with(['account.student.info', 'account.course', 'allocations']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => $pageSize],
            'sort' => [
                'defaultOrder' => ['payment_date' => SORT_DESC, 'id' => SORT_DESC],
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'fee_payments.student_fee_account_id' => $this->student_fee_account_id,
            'fee_payments.payment_status' => $this->payment_status ?: null,
            'fee_payments.payment_mode' => $this->payment_mode ?: null,
        ]);

        if ($this->date_from !== null && $this->date_from !== '') {
            $query->andWhere(['>=', 'fee_payments.payment_date', $this->date_from . ' 00:00:00']);
        }
        if ($this->date_to !== null && $this->date_to !== '') {
            $query->andWhere(['<=', 'fee_payments.payment_date', $this->date_to . ' 23:59:59']);
        }

        if ($this->q !== null && $this->q !== '') {
            $query->joinWith(['account.student.info']);
            $query->andWhere([
                'or',
                ['like', 'fee_payments.receipt_no', $this->q],
                ['like', 'fee_payments.transaction_reference', $this->q],
                ['like', 'stu_info.stu_unique_id', $this->q],
                ['like', "CONCAT_WS(' ', stu_info.stu_first_name, stu_info.stu_middle_name, stu_info.stu_last_name)", $this->q],
            ]);
        }

        return $dataProvider;
    }
}
