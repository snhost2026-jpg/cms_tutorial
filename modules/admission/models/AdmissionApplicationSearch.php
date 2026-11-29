<?php

namespace app\modules\admission\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search model for AdmissionApplication.
 */
class AdmissionApplicationSearch extends AdmissionApplication
{
    /** @var string Free-text search across application_no, name, phone, email */
    public $q;

    public function rules()
    {
        return [
            [['q', 'status'], 'safe'],
            [['course_id', 'batch_id', 'section_id'], 'integer'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search(array $params, int $pageSize = 20): ActiveDataProvider
    {
        $query = AdmissionApplication::find()->with(['course', 'batch', 'section', 'student.info']);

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
            'batch_id' => $this->batch_id,
            'section_id' => $this->section_id,
            'status' => $this->status,
        ]);

        if (trim((string) $this->q) !== '') {
            $term = trim((string) $this->q);
            $query->andWhere([
                'or',
                ['like', 'application_no', $term],
                ['like', 'phone', $term],
                ['like', 'email', $term],
                ['like', "CONCAT_WS(' ', first_name, middle_name, last_name)", $term],
            ]);
        }

        return $dataProvider;
    }
}
