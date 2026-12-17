<?php

namespace app\modules\academic\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search and filter model for Academic Holiday records.
 */
class HolidaySearch extends Holiday
{
    public $q;
    public $year;
    public $month;

    public function formName(): string
    {
        return '';
    }

    public function rules(): array
    {
        return [
            [['q', 'holiday_type'], 'trim'],
            [['q'], 'string', 'max' => 150],
            [['holiday_type'], 'in', 'range' => array_keys(Holiday::typeOptions())],
            [['year'], 'integer', 'min' => 2000, 'max' => 2100],
            [['month'], 'integer', 'min' => 1, 'max' => 12],
            [['is_active'], 'in', 'range' => ['0', '1', 0, 1]],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params, int $pageSize = 25, bool $restrictActiveOnly = false): ActiveDataProvider
    {
        $query = Holiday::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => $pageSize],
            'sort' => [
                'defaultOrder' => ['holiday_date' => SORT_ASC, 'id' => SORT_ASC],
                'attributes' => ['holiday_date', 'title', 'holiday_type', 'is_active', 'id'],
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        if ($restrictActiveOnly) {
            $query->andWhere(['is_active' => 1]);
        } elseif ($this->is_active !== null && $this->is_active !== '') {
            $query->andWhere(['is_active' => (int) $this->is_active]);
        }

        if ($this->holiday_type !== null && $this->holiday_type !== '') {
            $query->andWhere(['holiday_type' => $this->holiday_type]);
        }

        if ($this->year !== null && $this->year !== '' && $this->month !== null && $this->month !== '') {
            $y = (int) $this->year;
            $m = (int) $this->month;
            $from = sprintf('%04d-%02d-01', $y, $m);
            $to = date('Y-m-t', strtotime($from));
            $query->andWhere(['<=', 'holiday_date', $to]);
            $query->andWhere('COALESCE(end_date, holiday_date) >= :mFrom', [':mFrom' => $from]);
        } elseif ($this->year !== null && $this->year !== '') {
            $y = (int) $this->year;
            $from = sprintf('%04d-01-01', $y);
            $to = sprintf('%04d-12-31', $y);
            $query->andWhere(['<=', 'holiday_date', $to]);
            $query->andWhere('COALESCE(end_date, holiday_date) >= :yFrom', [':yFrom' => $from]);
        } elseif ($this->month !== null && $this->month !== '') {
            $query->andWhere(['MONTH(holiday_date)' => (int) $this->month]);
        }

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
