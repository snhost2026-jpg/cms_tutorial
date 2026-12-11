<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\users\models\AuthAssignment */

$this->title = $model->item_name . ' (' . ($model->user ? $model->user->username : 'User #' . $model->user_id) . ')';
$this->params['breadcrumbs'][] = ['label' => 'Auth Assignments', 'url' => ['index']];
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
.fx-dl { width: 100%; margin-bottom: 0; border-collapse: collapse; }
.fx-dl th {
    width: 26%; background: var(--fx-surface-soft); color: var(--fx-muted);
    font-size: .78rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em;
    padding: .8rem 1.15rem; border-bottom: 1px solid var(--fx-line);
}
.fx-dl td {
    padding: .8rem 1.15rem; border-bottom: 1px solid var(--fx-line);
    font-size: .88rem; color: var(--fx-ink);
}
.fx-dl tr:last-child th,
.fx-dl tr:last-child td { border-bottom: 0; }

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem;
    border-radius: 999px; font-size: .76rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-brand   { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }
.fx-pill-info    { background: var(--fx-info-soft); color: var(--fx-info-ink); border-color: var(--fx-info); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }
</style>

<div class="fx auth-assignment-view">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Users &amp; RBAC</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Auth Assignment Details</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to List', ['index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-sliders" aria-hidden="true"></i> Manage Access', ['user', 'user_id' => $model->user_id], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i> Delete', ['delete', 'item_name' => $model->item_name, 'user_id' => $model->user_id], [
                'class' => 'btn btn-ghost-danger',
                'data' => [
                    'confirm' => 'Are you sure you want to delete this auth assignment?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="fx-card">
        <div class="table-responsive">
            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table fx-dl detail-view'],
                'attributes' => [
                    [
                        'attribute' => 'item_name',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $isRole = Yii::$app->authManager->getRole($model->item_name) !== null;
                            $pillClass = $isRole ? 'fx-pill-brand' : 'fx-pill-info';
                            return '<span class="fx-pill ' . $pillClass . ' me-1">' . Html::encode($model->item_name) . '</span>'
                                . '<span class="fx-pill fx-pill-neutral">' . ($isRole ? 'Role' : 'Permission') . '</span>';
                        },
                    ],
                    [
                        'attribute' => 'user_id',
                        'label' => 'Assigned User',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $user = $model->user;
                            if ($user) {
                                return '<strong>' . Html::encode($user->username) . '</strong> (User ID: ' . (int)$user->id . ')' .
                                    ($user->email ? '<div class="text-muted small">' . Html::encode($user->email) . '</div>' : '');
                            }
                            return 'User ID: ' . Html::encode($model->user_id);
                        },
                    ],
                    [
                        'attribute' => 'created_at',
                        'value' => !empty($model->created_at) ? date('M d, Y h:i:s A', (int)$model->created_at) : '—',
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
