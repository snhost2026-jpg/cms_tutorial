<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use mdm\admin\components\RouteRule;
use mdm\admin\components\Configs;

/* @var $this yii\web\View */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $searchModel mdm\admin\models\searchs\AuthItem */
/* @var $context mdm\admin\components\ItemController */

$context = $this->context;
$labels = $context->labels();
$isRole = ($labels['Item'] === 'Role');

\app\components\AccessHelper::syncDefaultPermissionHierarchy();

$this->title = $labels['Items'];
$this->params['breadcrumbs'][] = ['label' => 'Users & Access', 'url' => ['/users/user/index']];
$this->params['breadcrumbs'][] = $this->title;

$rules = array_keys(Configs::authManager()->getRules());
$rules = array_combine($rules, $rules);
unset($rules[RouteRule::RULE_NAME]);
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
    --fx-bad: #e11d48;
    --fx-bad-soft: #ffe9ee;
    --fx-bad-ink: #9f1239;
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
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .68rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }
.fx .btn-ghost-danger { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-bad-ink); }
.fx .btn-ghost-danger:hover { background: var(--fx-bad-soft); border-color: var(--fx-bad); color: var(--fx-bad-ink); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 16px; box-shadow: var(--fx-shadow); overflow: hidden;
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
.fx-col-act { width: 200px; text-align: right; }

.fx-item-ico {
    width: 34px; height: 34px; border-radius: 999px; flex: 0 0 auto;
    display: inline-flex; align-items: center; justify-content: center; font-size: .85rem;
}
.fx-item-ico.is-role { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-item-ico.is-perm { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-item-link { font-weight: 700; color: var(--fx-ink); text-decoration: none; }
.fx-item-link:hover { color: var(--fx-brand); }

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-ok      { background: var(--fx-ok-soft); color: var(--fx-ok-ink); border-color: var(--fx-ok); }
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

<div class="fx user-rights-item-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Rights &amp; RBAC</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">
                <?= $isRole
                    ? 'Define system roles and assign page routes and permissions'
                    : 'Manage granular system permissions and capabilities' ?>
            </p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-user-shield" aria-hidden="true"></i> Assignments', ['/rights/assignment'], ['class' => 'btn btn-ghost']) ?>
            <?php if (!$isRole): ?>
                <?= Html::a('<i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Roles', ['/rights/role'], ['class' => 'btn btn-ghost']) ?>
            <?php else: ?>
                <?= Html::a('<i class="fa-solid fa-key" aria-hidden="true"></i> Permissions', ['/rights/permission'], ['class' => 'btn btn-ghost']) ?>
            <?php endif; ?>
            <?= Html::a('<i class="fa-solid fa-route" aria-hidden="true"></i> Routes', ['/rights/route'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-plus" aria-hidden="true"></i> Create ' . $labels['Item'], ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="fx-card">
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
                    'attribute' => 'name',
                    'label' => $labels['Item'] . ' Name',
                    'format' => 'raw',
                    'value' => function ($model) use ($isRole) {
                        return '<div class="d-flex align-items-center gap-2">
                            <span class="fx-item-ico ' . ($isRole ? 'is-role' : 'is-perm') . '" aria-hidden="true">
                                <i class="fa-solid ' . ($isRole ? 'fa-shield-halved' : 'fa-key') . '"></i>
                            </span>
                            <div>
                                ' . Html::a(Html::encode($model->name), ['view', 'id' => $model->name], ['class' => 'fx-item-link']) . '
                            </div>
                        </div>';
                    },
                ],
                [
                    'attribute' => 'description',
                    'label' => 'Description',
                    'format' => 'ntext',
                    'value' => function ($model) {
                        return $model->description ?: '-';
                    },
                ],
                [
                    'label' => $isRole ? 'Children & Routes' : 'Sub-items',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $auth = Yii::$app->authManager;
                        $children = $auth->getChildren($model->name);
                        $count = count($children);
                        $routesCount = 0;
                        foreach ($children as $c) {
                            if ($c->name !== '' && $c->name[0] === '/') {
                                $routesCount++;
                            }
                        }
                        return '<span class="fx-pill fx-pill-neutral">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i> ' . $count . ' items
                        </span>' . ($routesCount > 0 ? ' <span class="fx-pill fx-pill-ok"><i class="fa-solid fa-route" aria-hidden="true"></i> ' . $routesCount . ' routes</span>' : '');
                    },
                ],
                [
                    'label' => 'Assigned Users',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $userCount = (new \yii\db\Query())
                            ->from('auth_assignment')
                            ->where(['item_name' => $model->name])
                            ->count();
                        return '<span class="fx-pill fx-pill-neutral">
                            <i class="fa-solid fa-users" aria-hidden="true"></i> ' . (int)$userCount . ' users
                        </span>';
                    },
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'header' => 'Actions',
                    'headerOptions' => ['class' => 'fx-col-act'],
                    'contentOptions' => ['class' => 'fx-col-act text-nowrap'],
                    'template' => '{view} {update} {delete}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('<i class="fa-solid fa-sliders" aria-hidden="true"></i>', ['view', 'id' => $model->name], [
                                'class' => 'btn btn-sm btn-ghost',
                                'title' => 'Configure Permissions & Page Routes',
                                'aria-label' => 'Configure Permissions & Page Routes',
                                'data-bs-toggle' => 'tooltip',
                            ]);
                        },
                        'update' => function ($url, $model) {
                            return Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i>', ['update', 'id' => $model->name], [
                                'class' => 'btn btn-sm btn-ghost ms-1',
                                'title' => 'Edit Details',
                                'aria-label' => 'Edit Details',
                                'data-bs-toggle' => 'tooltip',
                            ]);
                        },
                        'delete' => function ($url, $model) use ($labels) {
                            return Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i>', ['delete', 'id' => $model->name], [
                                'class' => 'btn btn-sm btn-ghost-danger ms-1',
                                'title' => 'Delete Item',
                                'aria-label' => 'Delete Item',
                                'data-bs-toggle' => 'tooltip',
                                'data-confirm' => 'Are you sure you want to delete ' . Html::encode($model->name) . '?',
                                'data-method' => 'post',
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
    </div>
</div>
