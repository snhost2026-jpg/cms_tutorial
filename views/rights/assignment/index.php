<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel mdm\admin\models\searchs\Assignment */
/* @var $usernameField string */
/* @var $extraColumns string[] */

$this->title = 'User Rights Assignments';
$this->params['breadcrumbs'][] = ['label' => 'Users & Access', 'url' => ['/users/user/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface: #ffffff;
    --fx-surface-soft: #f8f7fc;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;
    --fx-ok-soft: #e6f7ef;
    --fx-ok-ink: #046c4e;
    --fx-info: #0284c7;
    --fx-info-soft: #e6f4fb;
    --fx-info-ink: #075985;
    --fx-neutral-soft: #f3f2f8;
    --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx-head {
    display: flex; align-items: flex-end; justify-content: space-between;
    gap: 1rem; flex-wrap: wrap; margin-bottom: 1.25rem;
}
.fx-eyebrow {
    font-size: .72rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: var(--fx-brand); margin-bottom: .25rem;
}
.fx-title { font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; margin: 0; line-height: 1.2; color: var(--fx-ink); }
.fx-sub { font-size: .9rem; color: var(--fx-muted); margin: .25rem 0 0; }
.fx-actions { display: flex; gap: .5rem; flex-wrap: wrap; }

.fx .btn {
    border-radius: 12px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .68rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 18px; box-shadow: var(--fx-shadow); overflow: hidden;
}
.fx-table { width: 100%; margin-bottom: 0; border-collapse: separate; border-spacing: 0; }
.fx-table thead th {
    font-size: .7rem; text-transform: uppercase; letter-spacing: .06em; font-weight: 700;
    color: var(--fx-muted); background: var(--fx-surface-soft);
    border-bottom: 1px solid var(--fx-line); padding: .78rem 1rem; white-space: nowrap;
}
.fx-table thead th a { color: var(--fx-muted); text-decoration: none; }
.fx-table thead th a:hover { color: var(--fx-brand); }
.fx-table thead .filters td { background: var(--fx-surface); padding: .5rem .75rem; border-bottom: 1px solid var(--fx-line); }
.fx-table thead .filters input {
    border: 1px solid var(--fx-line); border-radius: 8px; font-size: .82rem; padding: .3rem .55rem; width: 100%;
}
.fx-table tbody td {
    padding: .8rem 1rem; border-bottom: 1px solid var(--fx-line);
    vertical-align: middle; font-size: .875rem;
}
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table tbody tr:hover { background: var(--fx-surface-soft); }
.fx-col-idx { width: 60px; color: var(--fx-muted); text-align: center; }
.fx-col-act { width: 180px; text-align: right; }

.fx-person { display: flex; align-items: center; gap: .7rem; }
.fx-av {
    width: 34px; height: 34px; border-radius: 999px; flex: 0 0 auto;
    background: var(--fx-brand-soft); color: var(--fx-brand); border: 1px solid var(--fx-brand-line);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: .8rem; font-weight: 700;
}
.fx-person-name { font-weight: 600; color: var(--fx-ink); line-height: 1.25; }
.fx-person-sub { font-size: .76rem; color: var(--fx-muted); }

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-brand   { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }
.fx-pill-ok      { background: var(--fx-ok-soft); color: var(--fx-ok-ink); border-color: var(--fx-ok); }
.fx-pill-info    { background: var(--fx-info-soft); color: var(--fx-info-ink); border-color: var(--fx-info); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }

.fx-summary-bar { font-size: .8rem; color: var(--fx-muted); padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-pager-bar { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); display: flex; justify-content: center; }
.fx .pagination { margin: 0; gap: .3rem; }
.fx .page-link {
    border-radius: 8px; border: 1px solid var(--fx-line); color: var(--fx-ink);
    font-size: .82rem; font-weight: 600; padding: .35rem .7rem;
}
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx user-rights-assignment-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Rights &amp; RBAC</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Assign system roles, permissions, and specific page routes directly to users</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-users" aria-hidden="true"></i> All Users', ['/users/user/index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Roles', ['/rights/role'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-key" aria-hidden="true"></i> Permissions', ['/rights/permission'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-route" aria-hidden="true"></i> Routes', ['/rights/route'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-user-plus" aria-hidden="true"></i> Add User', ['/users/user/create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="fx-card">
        <?php Pjax::begin(['id' => 'pjax-assignment-list', 'timeout' => 5000]); ?>
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table fx-table'],
            'layout' => "<div class=\"fx-summary-bar\">{summary}</div><div class=\"table-responsive\">{items}</div><div class=\"fx-pager-bar\">{pager}</div>",
            'columns' => [
                [
                    'class' => 'yii\grid\SerialColumn',
                    'header' => '#',
                    'headerOptions' => ['class' => 'fx-col-idx'],
                    'contentOptions' => ['class' => 'fx-col-idx fw-semibold'],
                ],
                [
                    'attribute' => $usernameField,
                    'label' => 'Username',
                    'format' => 'raw',
                    'value' => function ($model) use ($usernameField) {
                        $username = Html::encode($model->{$usernameField});
                        return '<div class="fx-person">
                            <span class="fx-av" aria-hidden="true">' . strtoupper(substr((string)$username, 0, 1) ?: 'U') . '</span>
                            <div>
                                <div class="fx-person-name">' . $username . '</div>
                                <div class="fx-person-sub">User ID #' . $model->id . '</div>
                            </div>
                        </div>';
                    },
                ],
                [
                    'label' => 'Assigned Roles',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $roles = Yii::$app->authManager->getRolesByUser($model->id);
                        if (empty($roles)) {
                            return '<span class="fx-pill fx-pill-neutral">No Roles</span>';
                        }
                        $html = [];
                        foreach ($roles as $role) {
                            $html[] = '<span class="fx-pill fx-pill-brand"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> ' . Html::encode($role->name) . '</span>';
                        }
                        return '<div class="d-flex gap-1 flex-wrap">' . implode(' ', $html) . '</div>';
                    },
                ],
                [
                    'label' => 'Direct Route / Permission Overrides',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $directPermissions = Yii::$app->authManager->getPermissionsByUser($model->id);
                        $directAssignments = (new \yii\db\Query())
                            ->select(['item_name'])
                            ->from('auth_assignment')
                            ->where(['user_id' => (string)$model->id])
                            ->column();

                        $routesCount = 0;
                        $permsCount = 0;
                        foreach ($directAssignments as $item) {
                            if ($item !== '' && $item[0] === '/') {
                                $routesCount++;
                            } elseif (!Yii::$app->authManager->getRole($item)) {
                                $permsCount++;
                            }
                        }

                        $badges = [];
                        if ($routesCount > 0) {
                            $badges[] = '<span class="fx-pill fx-pill-ok"><i class="fa-solid fa-route" aria-hidden="true"></i> ' . $routesCount . ' Specific Routes</span>';
                        }
                        if ($permsCount > 0) {
                            $badges[] = '<span class="fx-pill fx-pill-info"><i class="fa-solid fa-key" aria-hidden="true"></i> ' . $permsCount . ' Direct Perms</span>';
                        }
                        return !empty($badges) ? '<div class="d-flex gap-1 flex-wrap">' . implode(' ', $badges) . '</div>' : '<span class="text-muted small">-</span>';
                    },
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'header' => 'Actions',
                    'headerOptions' => ['class' => 'fx-col-act'],
                    'contentOptions' => ['class' => 'fx-col-act'],
                    'template' => '{view}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('<i class="fa-solid fa-sliders" aria-hidden="true"></i> Manage Rights', ['view', 'id' => $model->id], [
                                'class' => 'btn btn-sm btn-ghost',
                                'title' => 'Assign Roles, Permissions & Specific Routes to this user',
                                'data-pjax' => '0',
                            ]);
                        },
                    ],
                ],
            ],
            'pager' => [
                'options' => ['class' => 'pagination pagination-sm mb-0 gap-1'],
                'linkContainerOptions' => ['class' => 'page-item'],
                'linkOptions' => ['class' => 'page-link'],
                'disabledListItemSubTagOptions' => ['class' => 'page-link text-muted'],
            ],
        ]); ?>
        <?php Pjax::end(); ?>
    </div>
</div>
