<?php

namespace app\modules\exam\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search model for ExamQuestion (Question Bank).
 */
class ExamQuestionSearch extends ExamQuestion
{
    public $q;

    public function formName()
    {
        return '';
    }

    public function rules()
    {
        return [
            [['q', 'difficulty'], 'trim'],
            [['q'], 'string', 'max' => 255],
            [['course_id', 'subject_id'], 'integer'],
            [['difficulty'], 'in', 'range' => array_keys(ExamQuestion::difficultyOptions())],
            [['is_active'], 'boolean'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search(array $params, int $pageSize = 20): ActiveDataProvider
    {
        $query = ExamQuestion::find()->with(['course', 'subject']);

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
            'subject_id' => $this->subject_id,
            'difficulty' => $this->difficulty ?: null,
            'is_active' => $this->is_active,
        ]);

        if ($this->q !== null && $this->q !== '') {
            $query->andWhere(['like', 'question_text', $this->q]);
        }

        return $dataProvider;
    }
}
