<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\users\models\AuthAssignmentSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Auth Assignments';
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
    gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem;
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

.fx-tabs {
    display: flex; gap: .25rem; border-bottom: 1px solid var(--fx-line);
    margin-bottom: 1.25rem; overflow-x: auto;
}
.fx-tab {
    padding: .6rem .95rem; font-size: .85rem; font-weight: 600;
    color: var(--fx-muted); text-decoration: none; border-bottom: 2px solid transparent;
    white-space: nowrap; display: inline-flex; align-items: center; gap: .4rem;
}
.fx-tab:hover { color: var(--fx-ink); }
.fx-tab.active { color: var(--fx-brand); border-bottom-color: var(--fx-brand); }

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

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-brand   { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }
.fx-pill-info    { background: var(--fx-info-soft); color: var(--fx-info-ink); border-color: var(--fx-info); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }

.fx .summary { font-size: .8rem; color: var(--fx-muted); padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx .pagination { margin: 0; padding: .85rem 1.25rem; gap: .3rem; }
.fx .page-link {
    border-radius: 8px; border: 1px solid var(--fx-line); color: var(--fx-ink);
    font-size: .82rem; font-weight: 600; padding: .35rem .7rem;
}
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .empty { padding: 2.5rem 1.25rem; text-align: center; color: var(--fx-muted); }
</style>

<div class="fx auth-assignment-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Users &amp; RBAC</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Manage role, permission, and page-wise route assignments in <code>auth_assignment</code> table.</p>
        </div>
        <div class="fx-actions">
            <?= Html::beginForm(['sync-routes'], 'post', ['class' => 'd-inline']) ?>
            <?= Html::submitButton('<i class="fa-solid fa-arrows-rotate" aria-hidden="true"></i> Sync Page Routes', [
                'class' => 'btn btn-ghost btn-sm',
                'title' => 'Populate standard CRM routes into auth_item table',
                'data-bs-toggle' => 'tooltip',
            ]) ?>
            <?= Html::endForm() ?>

            <?= Html::a('<i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Role Page Access', ['roles'], ['class' => 'btn btn-ghost btn-sm']) ?>
            <?= Html::a('<i class="fa-solid fa-users" aria-hidden="true"></i> User Management', ['/users/user/index'], ['class' => 'btn btn-ghost btn-sm']) ?>
            <?= Html::a('<i class="fa-solid fa-plus" aria-hidden="true"></i> Add Assignment', ['create'], ['class' => 'btn btn-primary btn-sm']) ?>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <nav class="fx-tabs" aria-label="RBAC sections">
        <a class="fx-tab active" aria-current="page" href="<?= \yii\helpers\Url::to(['index']) ?>">
            <i class="fa-solid fa-users" aria-hidden="true"></i> User Assignments
        </a>
        <a class="fx-tab" href="<?= \yii\helpers\Url::to(['roles']) ?>">
            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Role Access &amp; Permissions
        </a>
    </nav>

    <div class="fx-card">
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table fx-table'],
                'summaryOptions' => ['class' => 'summary'],
                'emptyTextOptions' => ['class' => 'empty'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],

                    [
                        'attribute' => 'item_name',
                        'label' => 'Item Name / Route',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $itemName = $model->item_name;
                            $isRoute = ($itemName !== '' && $itemName[0] === '/');
                            $isRole = !$isRoute && Yii::$app->authManager->getRole($itemName) !== null;

                            if ($isRole) {
                                return '<span class="fx-pill fx-pill-brand"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> ' . Html::encode($itemName) . '</span>';
                            } elseif ($isRoute) {
                                return '<span class="fx-pill fx-pill-neutral font-monospace"><i class="fa-solid fa-route" aria-hidden="true"></i> ' . Html::encode($itemName) . '</span>';
                            } else {
                                return '<span class="fx-pill fx-pill-info"><i class="fa-solid fa-key" aria-hidden="true"></i> ' . Html::encode($itemName) . '</span>';
                            }
                        },
                    ],
                    [
                        'attribute' => 'user_id',
                        'label' => 'Assigned User',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $user = $model->user;
                            if ($user) {
                                return '<div class="fw-semibold">' . Html::encode($user->username) . ' <span class="fx-pill fx-pill-neutral ms-1">ID: ' . (int)$user->id . '</span></div>' .
                                    ($user->email ? '<div class="text-muted small">' . Html::encode($user->email) . '</div>' : '');
                            }
                            return '<span class="text-muted font-monospace">User #' . Html::encode($model->user_id) . '</span>';
                        },
                    ],
                    [
                        'attribute' => 'created_at',
                        'label' => 'Assigned Date',
                        'value' => function ($model) {
                            return !empty($model->created_at) ? date('M d, Y h:i A', (int)$model->created_at) : '—';
                        },
                    ],

                    [
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'Actions',
                        'headerOptions' => ['class' => 'text-end'],
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'urlCreator' => function ($action, $model, $key, $index) {
                            return \yii\helpers\Url::to([$action, 'item_name' => $model->item_name, 'user_id' => $model->user_id]);
                        },
                        'buttons' => [
                            'user' => function ($url, $model) {
                                return Html::a('<i class="fa-solid fa-sliders" aria-hidden="true"></i>', ['user', 'user_id' => $model->user_id], [
                                    'class' => 'btn btn-sm btn-ghost me-1',
                                    'title' => 'Open Dual-Listbox Assignment Manager for this user',
                                    'aria-label' => 'Open Dual-Listbox Assignment Manager',
                                ]);
                            },
                            'view' => function ($url, $model) {
                                return Html::a('<i class="fa-solid fa-eye" aria-hidden="true"></i>', $url, [
                                    'class' => 'btn btn-sm btn-ghost me-1',
                                    'title' => 'View',
                                    'aria-label' => 'View',
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i>', $url, [
                                    'class' => 'btn btn-sm btn-ghost-danger',
                                    'title' => 'Delete',
                                    'aria-label' => 'Delete',
                                    'data-method' => 'post',
                                    'data-confirm' => 'Are you sure you want to remove this auth assignment?',
                                ]);
                            },
                        ],
                        'template' => '{user} {view} {delete}',
                    ],
                ],
            ]); ?>
        </div>
    </div>
</div>
