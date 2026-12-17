<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model \app\modules\evaluation\models\EvalMaster */
/* @var $lists array */

$this->title = 'Create Offline Exam';
$this->params['breadcrumbs'][] = ['label' => 'Offline Exams', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="fx eval-exam-create">
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <div style="color:#5b3fd9;font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:.25rem;">Evaluation</div>
            <h1 style="margin:0 0 .25rem;font-size:1.65rem;font-weight:700;letter-spacing:-.02em;color:#1b1b3a;"><?= Html::encode($this->title) ?></h1>
            <p style="margin:0;color:#6b6a80;font-size:.925rem;">Set up a new offline exam event for a course and batch.</p>
        </div>
    </div>

    <?= $this->render('_form', ['model' => $model, 'lists' => $lists]) ?>
</div>
