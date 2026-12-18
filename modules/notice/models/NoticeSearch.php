<?php

namespace app\modules\notice\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Search and filter model for Notice Board (`notices`).
 */
class NoticeSearch extends Notice
{
    public $q;
    public $mine;

    public function formName(): string
    {
        return '';
    }

    public function rules(): array
    {
        return [
            [['q', 'audience', 'priority', 'status'], 'trim'],
            [['q'], 'string', 'max' => 150],
            [['audience'], 'in', 'range' => array_keys(Notice::audienceOptions())],
            [['priority'], 'in', 'range' => array_keys(Notice::priorityOptions())],
            [['status'], 'in', 'range' => array_keys(Notice::statusOptions())],
            [['mine'], 'in', 'range' => ['0', '1', 0, 1]],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params, int $userId, int $pageSize = 20): ActiveDataProvider
    {
        $query = Notice::visibleQueryForUser($userId)->with(['creator', 'creatorEmployee.info']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => $pageSize],
            'sort' => [
                'defaultOrder' => ['is_pinned' => SORT_DESC, 'published_at' => SORT_DESC, 'id' => SORT_DESC],
                'attributes' => ['is_pinned', 'published_at', 'title', 'priority', 'id'],
            ],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        if ($this->q !== null && $this->q !== '') {
            $query->andWhere([
                'or',
                ['like', 'notices.title', $this->q],
                ['like', 'notices.body', $this->q],
            ]);
        }

        if ($this->audience !== null && $this->audience !== '') {
            $query->andWhere(['notices.audience' => $this->audience]);
        }

        if ($this->priority !== null && $this->priority !== '') {
            $query->andWhere(['notices.priority' => $this->priority]);
        }

        $isAdmin = Notice::isNoticeAdmin($userId);
        $canAdd = Notice::canAddNotice($userId);
        if ($canAdd && (string) $this->mine === '1') {
            $query->andWhere(['notices.created_by' => $userId]);
        }

        if (($isAdmin || $canAdd) && $this->status !== null && $this->status !== '') {
            $query->andWhere(['notices.status' => $this->status]);
        }

        return $dataProvider;
    }
}
