<?php

namespace app\modules\course\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Unified Search model for Course Directory entities (courses, batches, sections, subjects).
 */
class CourseDirectorySearch extends Model
{
    public $q;
    public $course_id;
    public $batch_id;
    public $active;

    public function formName()
    {
        return '';
    }

    public function rules()
    {
        return [
            [['q', 'active'], 'trim'],
            [['q'], 'string', 'max' => 150],
            [['course_id', 'batch_id'], 'integer'],
            [['active'], 'in', 'range' => ['0', '1', 0, 1]],
        ];
    }

    public function search(string $entity, array $definition, array $params, int $pageSize = 20): ActiveDataProvider
    {
        /** @var class-string<\yii\db\ActiveRecord> $modelClass */
        $modelClass = $definition['class'];
        $relations = [];
        foreach ($definition['fields'] as $field) {
            if (isset($field['relation'])) {
                $relations[] = $field['relation'];
            }
        }

        $query = $modelClass::find()->with($relations);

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

        if ($this->q !== null && $this->q !== '') {
            if ($entity === 'courses' || $entity === 'subjects') {
                $query->andWhere([
                    'or',
                    ['like', 'name', $this->q],
                    ['like', 'code', $this->q],
                ]);
            } else {
                $query->andWhere(['like', 'name', $this->q]);
            }
        }

        if ($this->course_id !== null && $this->course_id !== '' && isset($definition['fields']['course_id'])) {
            $query->andWhere(['course_id' => (int) $this->course_id]);
        }

        if ($this->batch_id !== null && $this->batch_id !== '' && isset($definition['fields']['batch_id'])) {
            $query->andWhere(['batch_id' => (int) $this->batch_id]);
        }

        if ($this->active !== null && $this->active !== '' && isset($definition['fields']['active'])) {
            $query->andWhere(['active' => (int) $this->active]);
        }

        return $dataProvider;
    }
}
