<?php

declare(strict_types=1);

namespace app\modules\evaluation\models;

use app\modules\evaluation\enums\ExamStatus;
use app\modules\evaluation\enums\ExamType;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Filter model for Admin Exams List (`eval_master`).
 */
class EvalMasterSearch extends EvalMaster
{
    public $q;

    public function formName(): string
    {
        return '';
    }

    public function rules(): array
    {
        return [
            [['q'], 'trim'],
            [['q'], 'string', 'max' => 150],
            [['course_id', 'batch_id', 'status', 'exam_type'], 'integer'],
            [['status'], 'in', 'range' => ExamStatus::values()],
            [['exam_type'], 'in', 'range' => ExamType::values()],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params, int $pageSize = 20): ActiveDataProvider
    {
        $query = EvalMaster::find()->with(['course', 'batch', 'papers']);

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
            'eval_master.course_id' => $this->course_id ?: null,
            'eval_master.batch_id' => $this->batch_id ?: null,
            'eval_master.exam_type' => $this->exam_type ?: null,
        ]);

        if ($this->status !== null && $this->status !== '') {
            $query->andWhere(['eval_master.status' => (int) $this->status]);
        }

        if ($this->q !== null && $this->q !== '') {
            $query->andWhere(['like', 'eval_master.title', $this->q]);
        }

        return $dataProvider;
    }
}
