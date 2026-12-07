<?php

use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array<string, array<string, mixed>> $entities */
/** @var \yii\data\ArrayDataProvider $dataProvider */

$this->title = 'Course Management';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1"><?= Html::encode($this->title) ?></h2>
        <p class="text-muted mb-0">Manage courses, subjects, batches, and sections.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'columns' => [
                ['class' => 'yii\grid\SerialColumn'],
                [
                    'attribute' => 'label',
                    'label' => 'Category',
                ],
                [
                    'attribute' => 'description',
                    'label' => 'Description',
                ],
                [
                    'attribute' => 'count',
                    'label' => 'Total Records',
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'header' => 'Actions',
                    'template' => '{open} {add}',
                    'contentOptions' => ['class' => 'text-nowrap'],
                    'buttons' => [
                        'open' => static function ($url, $model) {
                            return Html::a(
                                '<i class="fa-solid fa-eye"></i>',
                                ['records', 'entity' => $model['key']],
                                [
                                    'class' => 'btn btn-sm btn-outline-primary',
                                    'title' => 'Open ' . $model['label'],
                                    'aria-label' => 'Open ' . $model['label'],
                                ]
                            );
                        },
                        'add' => static function ($url, $model) {
                            return Html::a(
                                '<i class="fa-solid fa-plus"></i>',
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
