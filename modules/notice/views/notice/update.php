<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\notice\models\Notice $model */
/** @var bool $isAdmin */

$this->title = 'Edit Notice: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Notice Board', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Edit';
?>
<div class="fx notice-update">
    <div class="mb-4">
        <div style="color:#5b3fd9;font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:.25rem;">Notices</div>
        <h1 style="margin:0 0 .25rem;font-size:1.65rem;font-weight:700;letter-spacing:-.02em;color:#1b1b3a;"><?= Html::encode($this->title) ?></h1>
        <p style="margin:0;color:#6b6a80;font-size:.925rem;">Update notice details or audience targeting.</p>
    </div>

    <?= $this->render('_form', ['model' => $model, 'isAdmin' => $isAdmin]) ?>
</div>
