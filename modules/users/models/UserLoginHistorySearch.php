<?php

namespace app\modules\users\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search model for UserLoginHistory records.
 */
class UserLoginHistorySearch extends UserLoginHistory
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
            [['q', 'is_active', 'date_from', 'date_to'], 'trim'],
            [['q'], 'string', 'max' => 150],
            [['is_active'], 'in', 'range' => ['0', '1', 0, 1]],
            [['date_from', 'date_to'], 'date', 'format' => 'php:Y-m-d'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search(array $params, int $pageSize = 30): ActiveDataProvider
    {
        $query = UserLoginHistory::find()->joinWith(['user']);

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

        if ($this->is_active !== null && $this->is_active !== '') {
            $query->andWhere(['user_login_history.is_active' => (int) $this->is_active]);
        }
        if ($this->date_from !== null && $this->date_from !== '') {
            $query->andWhere(['>=', 'user_login_history.login_at', $this->date_from . ' 00:00:00']);
        }
        if ($this->date_to !== null && $this->date_to !== '') {
            $query->andWhere(['<=', 'user_login_history.login_at', $this->date_to . ' 23:59:59']);
        }
        if ($this->q !== null && $this->q !== '') {
            $query->andWhere([
                'or',
                ['like', 'user.username', $this->q],
                ['like', 'user_login_history.ip_address', $this->q],
                ['like', 'user_login_history.logout_reason', $this->q],
            ]);
        }

        return $dataProvider;
    }
}
