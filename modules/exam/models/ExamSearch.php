<?php

namespace app\modules\exam\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search model for Exam records.
 */
class ExamSearch extends Exam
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
            [['q'], 'string', 'max' => 200],
            [['course_id', 'batch_id', 'section_id', 'subject_id'], 'integer'],
            [['status'], 'in', 'range' => array_keys(Exam::statusOptions())],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search(array $params, int $pageSize = 20): ActiveDataProvider
    {
        $query = Exam::find()->with(['course', 'batch', 'section', 'subject']);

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
            'course_id' => $this->course_id,
            'batch_id' => $this->batch_id,
            'section_id' => $this->section_id,
            'subject_id' => $this->subject_id,
            'status' => $this->status ?: null,
        ]);

        if ($this->q !== null && $this->q !== '') {
            $query->andWhere([
                'or',
                ['like', 'title', $this->q],
                ['like', 'description', $this->q],
            ]);
        }

        return $dataProvider;
    }
}
