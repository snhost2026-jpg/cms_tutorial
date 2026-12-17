<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\academic\models\Holiday $model */

$this->title = 'Edit Holiday: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Academic', 'url' => ['/academic/attendance/index']];
$this->params['breadcrumbs'][] = ['label' => 'Holidays', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Edit';
?>
<div class="fx academic-holiday-update">
    <div class="mb-4">
        <div style="color:#5b3fd9;font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:.25rem;">Academic · Holidays</div>
        <h1 style="margin:0 0 .25rem;font-size:1.65rem;font-weight:700;letter-spacing:-.02em;color:#1b1b3a;"><?= Html::encode($this->title) ?></h1>
        <p style="margin:0;color:#6b6a80;font-size:.925rem;">Update the holiday dates, category, or status.</p>
    </div>

    <?= $this->render('_form', ['model' => $model]) ?>
</div>
