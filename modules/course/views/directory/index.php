<?php

use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array<string, array<string, mixed>> $entities */
/** @var \yii\data\ArrayDataProvider $dataProvider */

$this->title = 'Course Management';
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

.fx .btn {
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .68rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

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
.fx-table tbody td {
    padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line);
    vertical-align: middle; font-size: .875rem;
}
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table tbody tr:hover { background: var(--fx-surface-soft); }
.fx .summary { font-size: .8rem; color: var(--fx-muted); padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
</style>

<div class="fx">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Course</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Manage courses, subjects, batches, and sections.</p>
        </div>
    </div>

    <div class="fx-card">
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table fx-table'],
                'summaryOptions' => ['class' => 'summary'],
                'columns' => [
                    ['class' => 'yii\grid\SerialColumn'],
                    [
                        'attribute' => 'label',
                        'label' => 'Category',
                        'contentOptions' => ['class' => 'fw-semibold'],
                    ],
                    [
                        'attribute' => 'description',
                        'label' => 'Description',
                        'contentOptions' => ['class' => 'text-muted'],
                    ],
                    [
                        'attribute' => 'count',
                        'label' => 'Total Records',
                        'headerOptions' => ['class' => 'text-end'],
                        'contentOptions' => ['class' => 'text-end fw-semibold'],
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'Actions',
                        'headerOptions' => ['class' => 'text-end'],
                        'template' => '{open} {add}',
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'buttons' => [
                            'open' => static function ($url, $model) {
                                return Html::a(
                                    '<i class="fa-solid fa-eye" aria-hidden="true"></i>',
                                    ['records', 'entity' => $model['key']],
                                    [
                                        'class' => 'btn btn-sm btn-ghost',
                                        'title' => 'Open ' . $model['label'],
                                        'aria-label' => 'Open ' . $model['label'],
                                    ]
                                );
                            },
                            'add' => static function ($url, $model) {
                                return Html::a(
                                    '<i class="fa-solid fa-plus" aria-hidden="true"></i>',
                                    ['create', 'entity' => $model['key']],
                                    [
                                        'class' => 'btn btn-sm btn-primary',
                                        'title' => 'Add ' . $model['singular'],
                                        'aria-label' => 'Add ' . $model['singular'],
                                    ]
                                );
                            },
                        ],
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
