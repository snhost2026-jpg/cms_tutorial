<?php

use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $entity */
/** @var array<string, mixed> $definition */
/** @var app\modules\course\models\CourseDirectorySearch $searchModel */
/** @var \yii\data\ActiveDataProvider $dataProvider */
/** @var array $filterLists */

$this->title = $definition['label'];
$this->params['breadcrumbs'][] = ['label' => 'Course Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold mb-0"><?= Html::encode($this->title) ?></h2>
    <div class="d-flex gap-2">
        <?= Html::a('Course Home', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        <?= Html::a('Add ' . Html::encode($definition['singular']), ['create', 'entity' => $entity], ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success"><?= Html::encode(Yii::$app->session->getFlash('success')) ?></div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <?= Html::beginForm(['records', 'entity' => $entity], 'get', ['class' => 'row g-2 align-items-end']) ?>
            <?= Html::hiddenInput('entity', $entity) ?>
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Search</label>
                <?= Html::activeTextInput($searchModel, 'q', [
                    'class' => 'form-control form-control-sm',
                    'placeholder' => 'Search name' . (in_array($entity, ['courses', 'subjects'], true) ? ' or code' : '') . '...',
                ]) ?>
            </div>
            <?php if (!empty($filterLists['course'])): ?>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Course</label>
                    <?= Html::activeDropDownList($searchModel, 'course_id', $filterLists['course'], [
                        'prompt' => 'All Courses',
                        'class' => 'form-select form-select-sm',
                    ]) ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($filterLists['batch'])): ?>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Batch</label>
                    <?= Html::activeDropDownList($searchModel, 'batch_id', $filterLists['batch'], [
                        'prompt' => 'All Batches',
                        'class' => 'form-select form-select-sm',
                    ]) ?>
                </div>
            <?php endif; ?>
            <?php if (isset($definition['fields']['active'])): ?>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Active</label>
                    <?= Html::activeDropDownList($searchModel, 'active', ['1' => 'Active', '0' => 'Inactive'], [
                        'prompt' => 'All',
                        'class' => 'form-select form-select-sm',
                    ]) ?>
                </div>
            <?php endif; ?>
            <div class="col-md-2 d-flex gap-1">
                <?= Html::submitButton('Filter', ['class' => 'btn btn-sm btn-primary flex-grow-1']) ?>
                <?= Html::a('Reset', ['records', 'entity' => $entity], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover align-middle'],
            'columns' => array_merge(
                [['attribute' => 'id', 'contentOptions' => ['class' => 'text-muted']]],
                array_map(function ($attribute, $field) {
                    if (isset($field['relation'])) {
                        $relation = $field['relation'];
                        return [
                            'label' => $field['label'] ?? ucfirst(str_replace('_id', '', $attribute)),
                            'value' => function ($model) use ($relation) {
                                return $model->{$relation}->name ?? '-';
                            },
                        ];
                    }
                    return ['attribute' => $attribute];
                }, array_keys($definition['fields']), $definition['fields']),
                [[
                    'label' => 'Actions',
                    'format' => 'raw',
                    'contentOptions' => ['class' => 'text-end text-nowrap'],
                    'value' => function ($model) use ($entity) {
                        return Html::a('View', ['view', 'entity' => $entity, 'id' => $model->id], ['class' => 'btn btn-sm btn-outline-secondary me-1'])
                            . Html::a('Edit', ['update', 'entity' => $entity, 'id' => $model->id], ['class' => 'btn btn-sm btn-outline-primary me-1'])
                            . Html::a('Delete', ['delete', 'entity' => $entity, 'id' => $model->id], [
                                'class' => 'btn btn-sm btn-outline-danger',
                                'data' => ['method' => 'post', 'confirm' => 'Delete this record?'],
                            ]);
                    },
                ]]
            ),
        ]) ?>
    </div>
</div>
