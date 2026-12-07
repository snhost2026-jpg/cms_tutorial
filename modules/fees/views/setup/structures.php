<?php

use app\modules\fees\models\FeeStructure;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\modules\fees\models\FeeStructureSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var array $lists */

$this->title = 'Fee Structures';
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['/fees/default/index']];
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="fw-bold mb-1"><?= Html::encode($this->title) ?></h2>
        <p class="text-muted mb-0">Standard course/batch pricing plans with one-time charges, monthly tuition, and installment schedules.</p>
    </div>
    <?= Html::a('<i class="fa-solid fa-plus me-1"></i> Create Fee Structure', ['structure-create'], ['class' => 'btn btn-primary']) ?>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 px-4">
        <?= Html::beginForm(['structures'], 'get', ['class' => 'row g-2 align-items-end']) ?>
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Structure Name</label>
                <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Search structure name...']) ?>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Course</label>
                <?= Html::activeDropDownList($searchModel, 'course_id', $lists['course'], ['prompt' => 'All Courses', 'class' => 'form-select form-select-sm']) ?>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Model</label>
                <?= Html::activeDropDownList($searchModel, 'fee_model', FeeStructure::modelOptions(), ['prompt' => 'All Models', 'class' => 'form-select form-select-sm']) ?>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <?= Html::submitButton('Filter', ['class' => 'btn btn-primary btn-sm flex-grow-1']) ?>
                <?= Html::a('Reset', ['structures'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Structure Name</th>
                    <th>Course / Batch</th>
                    <th>Session</th>
                    <th>Model</th>
                    <th class="text-end">One-Time Total</th>
                    <th class="text-end">Monthly Fee</th>
                    <th>Installments</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($dataProvider->getModels() as $fs): ?>
                    <?php
                    /** @var FeeStructure $fs */
                    $balanced = $fs->isInstallmentScheduleBalanced();
                    ?>
                    <tr>
                        <td class="ps-4">
                            <a href="<?= Url::to(['structure-view', 'id' => $fs->id]) ?>" class="fw-bold text-decoration-none">
                                <?= Html::encode($fs->structure_name) ?>
                            </a>
                            <div class="small text-muted">Effective: <?= Html::encode($fs->effective_from) ?> → <?= Html::encode($fs->effective_to ?: 'Ongoing') ?></div>
                        </td>
                        <td>
                            <div><?= Html::encode($fs->course ? $fs->course->name : ('Course #' . $fs->course_id)) ?></div>
                            <div class="small text-muted"><?= Html::encode($fs->batch ? $fs->batch->name : 'All Batches') ?></div>
                        </td>
                        <td><?= Html::encode($lists['academic_session'][$fs->academic_session_id] ?? ('Session #' . $fs->academic_session_id)) ?></td>
                        <td><span class="badge bg-primary-subtle text-primary"><?= Html::encode($fs->fee_model) ?></span></td>
                        <td class="text-end fw-semibold"><?= $fmt($fs->getOneTimeTotal()) ?></td>
                        <td class="text-end fw-semibold"><?= $fmt($fs->getMonthlyTotal()) ?><span class="small text-muted">/mo</span></td>
                        <td>
                            <?php if (empty($fs->activeTemplates)): ?>
                                <span class="text-muted small">Upfront (No split)</span>
                            <?php elseif ($balanced): ?>
                                <span class="badge bg-success-subtle text-success"><?= count($fs->activeTemplates) ?> Installments ✓</span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger">Mismatch (<?= $fmt($fs->getTemplateTotal()) ?>)</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <?= Html::a('Configure Items', ['structure-view', 'id' => $fs->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                            <?= Html::a('Edit', ['structure-update', 'id' => $fs->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$dataProvider->getModels()): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No fee structures created yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($dataProvider->pagination && $dataProvider->pagination->pageCount > 1): ?>
        <div class="card-footer bg-white border-top py-3 px-4">
            <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
        </div>
    <?php endif; ?>
</div>
