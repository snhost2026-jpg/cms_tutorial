<?php

namespace app\modules\admission\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search model for AdmissionEnquiry.
 */
class AdmissionEnquirySearch extends AdmissionEnquiry
{
    /** @var string Free-text search across enquiry_no, student_name, phone, email */
    public $q;

    public function rules()
    {
        return [
            [['q', 'status', 'follow_up_date'], 'safe'],
            [['course_id'], 'integer'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search(array $params, int $pageSize = 20): ActiveDataProvider
    {
        $query = AdmissionEnquiry::find()->with(['course']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => $pageSize],
            'sort' => [
                'defaultOrder' => ['id' => SORT_DESC],
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'course_id' => $this->course_id,
            'status' => $this->status,
            'follow_up_date' => $this->follow_up_date ?: null,
        ]);

        if (trim((string) $this->q) !== '') {
            $term = trim((string) $this->q);
            $query->andWhere([
                'or',
                ['like', 'enquiry_no', $term],
                ['like', 'student_name', $term],
                ['like', 'phone', $term],
                ['like', 'email', $term],
                ['like', 'guardian_name', $term],
            ]);
        }

        return $dataProvider;
    }
}
