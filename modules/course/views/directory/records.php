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
    --fx-bad: #e11d48;
    --fx-bad-soft: #ffe9ee;
    --fx-bad-ink: #9f1239;
    --fx-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 4px 16px rgba(27, 27, 58, .03);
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
.fx .btn-ghost-danger { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-bad-ink); }
.fx .btn-ghost-danger:hover { background: var(--fx-bad-soft); border-color: var(--fx-bad); color: var(--fx-bad-ink); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 18px; box-shadow: var(--fx-shadow);
}
.fx-card-b { padding: 1.15rem 1.25rem; }
.fx-toolbar { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); background: #fcfbfe; }

.fx .form-label {
    font-size: .74rem; font-weight: 600; color: var(--fx-muted);
    text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem;
}
.fx .form-control, .fx .form-select {
    border: 1px solid var(--fx-line); border-radius: 12px;
    font-size: .86rem; color: var(--fx-ink); background-color: var(--fx-surface);
}
.fx .form-control:focus, .fx .form-select:focus {
    border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft);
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
    padding: .8rem 1rem; border-bottom: 1px solid var(--fx-line);
    vertical-align: middle; font-size: .875rem;
}
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table tbody tr:hover { background: var(--fx-surface-soft); }

.fx .summary { font-size: .8rem; color: var(--fx-muted); padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx .pagination { margin: 0; padding: .85rem 1.25rem; gap: .3rem; }
.fx .page-link {
    border-radius: 8px; border: 1px solid var(--fx-line); color: var(--fx-ink);
    font-size: .82rem; font-weight: 600; padding: .35rem .7rem;
}
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .empty { padding: 2.5rem 1.25rem; text-align: center; color: var(--fx-muted); }
</style>

<div class="fx">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Course</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Browse, filter, and manage <?= Html::encode(strtolower($definition['label'])) ?> records.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Course Home', ['index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-plus" aria-hidden="true"></i> Add ' . Html::encode($definition['singular']), ['create', 'entity' => $entity], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="fx-card overflow-hidden">
        <div class="fx-toolbar">
            <?= Html::beginForm(['records', 'entity' => $entity], 'get', ['class' => 'row g-2 align-items-end']) ?>
                <?= Html::hiddenInput('entity', $entity) ?>
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <?= Html::activeTextInput($searchModel, 'q', [
                        'class' => 'form-control form-control-sm',
                        'placeholder' => 'Search name' . (in_array($entity, ['courses', 'subjects'], true) ? ' or code' : '') . '...',
                    ]) ?>
                </div>
                <?php if (!empty($filterLists['course'])): ?>
                    <div class="col-md-3">
                        <label class="form-label">Course</label>
                        <?= Html::activeDropDownList($searchModel, 'course_id', $filterLists['course'], [
                            'prompt' => 'All Courses',
                            'class' => 'form-select form-select-sm',
                        ]) ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($filterLists['batch'])): ?>
                    <div class="col-md-3">
                        <label class="form-label">Batch</label>
                        <?= Html::activeDropDownList($searchModel, 'batch_id', $filterLists['batch'], [
                            'prompt' => 'All Batches',
                            'class' => 'form-select form-select-sm',
                        ]) ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($definition['fields']['active'])): ?>
                    <div class="col-md-2">
                        <label class="form-label">Active</label>
                        <?= Html::activeDropDownList($searchModel, 'active', ['1' => 'Active', '0' => 'Inactive'], [
                            'prompt' => 'All',
                            'class' => 'form-select form-select-sm',
                        ]) ?>
                    </div>
                <?php endif; ?>
                <div class="col-md-2 d-flex gap-1">
                    <?= Html::submitButton('Filter', ['class' => 'btn btn-sm btn-primary flex-grow-1 justify-content-center']) ?>
                    <?= Html::a('Reset', ['records', 'entity' => $entity], ['class' => 'btn btn-sm btn-ghost']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table fx-table'],
                'summaryOptions' => ['class' => 'summary'],
                'emptyTextOptions' => ['class' => 'empty'],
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
                        'headerOptions' => ['class' => 'text-end'],
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'value' => function ($model) use ($entity) {
                            return Html::a('View', ['view', 'entity' => $entity, 'id' => $model->id], ['class' => 'btn btn-sm btn-ghost me-1'])
                                . Html::a('Edit', ['update', 'entity' => $entity, 'id' => $model->id], ['class' => 'btn btn-sm btn-ghost me-1'])
                                . Html::a('Delete', ['delete', 'entity' => $entity, 'id' => $model->id], [
                                    'class' => 'btn btn-sm btn-ghost-danger',
                                    'data' => ['method' => 'post', 'confirm' => 'Delete this record?'],
                                ]);
                        },
                    ]]
                ),
            ]) ?>
        </div>
    </div>
</div>
