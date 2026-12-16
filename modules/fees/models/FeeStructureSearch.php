<?php

namespace app\modules\fees\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search model for FeeStructure records.
 */
class FeeStructureSearch extends FeeStructure
{
    public $q;

    public function formName()
    {
        return '';
    }

    public function rules()
    {
        return [
            [['q', 'fee_model'], 'trim'],
            [['q'], 'string', 'max' => 150],
            [['course_id', 'batch_id', 'status'], 'integer'],
            [['fee_model'], 'in', 'range' => array_keys(FeeStructure::feeModelOptions())],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search(array $params, int $pageSize = 25): ActiveDataProvider
    {
        $query = FeeStructure::find()
            ->with(['course', 'batch', 'activeItems', 'activeTemplates']);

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
            'fee_model' => $this->fee_model ?: null,
            'status' => ($this->status !== null && $this->status !== '') ? (int) $this->status : null,
        ]);

        if ($this->q !== null && $this->q !== '') {
            $query->andWhere(['like', 'structure_name', $this->q]);
        }

        return $dataProvider;
    }
}
