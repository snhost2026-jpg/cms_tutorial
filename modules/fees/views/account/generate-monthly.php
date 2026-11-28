<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $yearMonth */
/** @var int|null $courseId */
/** @var int|null $batchId */
/** @var bool $prorate */
/** @var array $lists */

$this->title = 'Generate Monthly Tuition Demands';
$this->params['breadcrumbs'][] = ['label' => 'Student Fee Accounts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="card border-0 shadow-sm rounded-4" style="max-width: 720px;">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <h5 class="fw-bold mb-0"><?= Html::encode($this->title) ?></h5>
    </div>
    <div class="card-body p-4">
        <p class="text-muted small">
            Generates monthly recurring liabilities (such as <code>TUT-YYYY-MM</code>) across active student accounts on <code>MONTHLY</code> or <code>BOTH</code> pricing plans. Accounts already billed for the chosen period are automatically skipped.
        </p>

        <?= Html::beginForm(['generate-monthly'], 'post', ['class' => 'row g-3']) ?>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Billing Month <span class="text-danger">*</span></label>
                <?= Html::input('month', 'year_month', $yearMonth, ['class' => 'form-control', 'required' => true]) ?>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Course (Optional)</label>
                <?= Html::dropDownList('course_id', $courseId, $lists['course'], ['class' => 'form-select', 'prompt' => 'All Courses']) ?>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Batch (Optional)</label>
                <?= Html::dropDownList('batch_id', $batchId, $lists['batch'], ['class' => 'form-select', 'prompt' => 'All Batches']) ?>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <?= Html::checkbox('prorate', $prorate, ['class' => 'form-check-input', 'id' => 'chk-bulk-prorate']) ?>
                    <label class="form-check-label small" for="chk-bulk-prorate">
                        Prorate tuition for students admitted mid-way during this billing month
                    </label>
                </div>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
                <?= Html::submitButton('<i class="fa-solid fa-bolt me-1"></i> Run Monthly Demand Generator', ['class' => 'btn btn-primary']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>
