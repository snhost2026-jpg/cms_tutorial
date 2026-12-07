<?php

namespace app\modules\users\models;

use app\models\User;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search model for application User records.
 */
class UserSearch extends Model
{
    public $q;
    public $status;

    public function formName()
    {
        return '';
    }

    public function rules()
    {
        return [
            [['q', 'status'], 'trim'],
            [['q'], 'string', 'max' => 150],
            [['status'], 'in', 'range' => ['0', '9', '10', 0, 9, 10]],
        ];
    }

    public function search(array $params, int $pageSize = 25): ActiveDataProvider
    {
        $query = User::find();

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

        if ($this->status !== null && $this->status !== '') {
            $query->andWhere(['status' => (int) $this->status]);
        }

        if ($this->q !== null && $this->q !== '') {
            $cond = [
                'or',
                ['like', 'username', $this->q],
                ['like', 'email', $this->q],
            ];
            if (ctype_digit($this->q)) {
                $cond[] = ['id' => (int) $this->q];
            }
            $query->andWhere($cond);
        }

        return $dataProvider;
    }
}
