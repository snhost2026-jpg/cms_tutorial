<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var string $entity */
/** @var array<string, mixed> $definition */
/** @var \app\modules\course\models\CourseRecord $model */

$id = $model->getAttribute('id');
$this->title = $definition['singular'] . ' #' . $id;
$this->params['breadcrumbs'][] = ['label' => 'Course Management', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $definition['label'], 'url' => ['records', 'entity' => $entity]];
$this->params['breadcrumbs'][] = $this->title;

$attributes = [['attribute' => 'id']];
foreach ($definition['fields'] as $attribute => $field) {
    if (isset($field['relation'])) {
        $relation = $field['relation'];
        $attributes[] = [
            'label' => $model->getAttributeLabel($attribute),
            'value' => $model->{$relation}->name ?? '-',
        ];
    } else {
        $attributes[] = $attribute;
    }
}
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
.fx-actions { display: flex; gap: .5rem; flex-wrap: wrap; }

.fx .btn {
    border-radius: 12px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 18px; box-shadow: var(--fx-shadow); overflow: hidden;
}
.fx-dl { width: 100%; margin-bottom: 0; border-collapse: collapse; }
.fx-dl th {
    width: 28%; background: var(--fx-surface-soft); color: var(--fx-muted);
    font-size: .78rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em;
    padding: .75rem 1.15rem; border-bottom: 1px solid var(--fx-line);
}
.fx-dl td {
    padding: .75rem 1.15rem; border-bottom: 1px solid var(--fx-line);
    font-size: .88rem; color: var(--fx-ink);
}
.fx-dl tr:last-child th,
.fx-dl tr:last-child td { border-bottom: 0; }
</style>

<div class="fx">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Course</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub"><?= Html::encode($definition['label']) ?> record details.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to ' . Html::encode($definition['label']), ['records', 'entity' => $entity], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i> Edit', ['update', 'entity' => $entity, 'id' => $id], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="fx-card">
        <div class="table-responsive">
            <?= DetailView::widget([
                'model' => $model,
                'attributes' => $attributes,
                'options' => ['class' => 'table fx-dl detail-view'],
            ]) ?>
        </div>
    </div>
</div>
