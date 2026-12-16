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

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
    --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .75rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    --bs-btn-active-bg: var(--fx-brand-dark); --bs-btn-active-border-color: var(--fx-brand-dark);
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; max-width: 46rem; color: var(--fx-muted); font-size: .925rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); }
.fx-filter { padding: 1.1rem 1.25rem; margin-bottom: 1.25rem; }
.fx-filter .form-label { color: var(--fx-muted); font-size: .75rem; font-weight: 600; margin-bottom: .3rem; }
.fx-table-card { overflow: hidden; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-link { color: var(--fx-ink); font-weight: 600; text-decoration: none; }
.fx-link:hover { color: var(--fx-brand); text-decoration: underline; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand); }
.fx-tone-ok    { background: var(--fx-ok-soft);    color: var(--fx-ok-ink); }
.fx-tone-bad   { background: var(--fx-bad-soft);   color: var(--fx-bad-ink); }
.fx-table tbody td.fx-empty { padding: 2.5rem 1rem; text-align: center; color: var(--fx-muted); }
.fx-empty i { display: block; margin-bottom: .5rem; font-size: 1.5rem; color: var(--fx-brand-line); }
.fx-pager { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); background: #fff; }
.fx .pagination { margin: 0; gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Setup</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Standard course/batch pricing plans with one-time charges, monthly tuition, and installment schedules.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Create Fee Structure', ['structure-create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="fx-card fx-filter">
        <?= Html::beginForm(['structures'], 'get', ['class' => 'row g-2 align-items-end']) ?>
            <div class="col-md-4 col-sm-6">
                <label class="form-label" for="fs-q">Structure Name</label>
                <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Search structure name...', 'id' => 'fs-q']) ?>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label" for="fs-course">Course</label>
                <?= Html::activeDropDownList($searchModel, 'course_id', $lists['course'], ['prompt' => 'All Courses', 'class' => 'form-select form-select-sm', 'id' => 'fs-course']) ?>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label" for="fs-model">Model</label>
                <?= Html::activeDropDownList($searchModel, 'fee_model', FeeStructure::feeModelOptions(), ['prompt' => 'All Models', 'class' => 'form-select form-select-sm', 'id' => 'fs-model']) ?>
            </div>
            <div class="col-md-2 col-sm-6 d-flex gap-2">
                <?= Html::submitButton('Filter', ['class' => 'btn btn-primary btn-sm flex-grow-1']) ?>
                <?= Html::a('Reset', ['structures'], ['class' => 'btn btn-ghost btn-sm']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>

    <div class="fx-card fx-table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle fx-table">
                <thead>
                    <tr>
                        <th>Structure Name</th>
                        <th>Course / Batch</th>
                        <th>Session</th>
                        <th>Model</th>
                        <th class="text-end">One-Time Total</th>
                        <th class="text-end">Monthly Fee</th>
                        <th>Installments</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataProvider->getModels() as $fs): ?>
                        <?php
                        /** @var FeeStructure $fs */
                        $balanced = $fs->isInstallmentScheduleBalanced();
                        ?>
                        <tr>
                            <td>
                                <a href="<?= Url::to(['structure-view', 'id' => $fs->id]) ?>" class="fx-link">
                                    <?= Html::encode($fs->structure_name) ?>
                                </a>
                                <div class="small text-muted">Effective: <?= Html::encode($fs->effective_from) ?> → <?= Html::encode($fs->effective_to ?: 'Ongoing') ?></div>
                            </td>
                            <td>
                                <div><?= Html::encode($fs->course ? $fs->course->name : ('Course #' . $fs->course_id)) ?></div>
                                <div class="small text-muted"><?= Html::encode($fs->batch ? $fs->batch->name : 'All Batches') ?></div>
                            </td>
                            <td><?= Html::encode($lists['academic_session'][$fs->academic_session_id] ?? ('Session #' . $fs->academic_session_id)) ?></td>
                            <td><span class="fx-pill fx-tone-brand"><?= Html::encode($fs->fee_model) ?></span></td>
                            <td class="text-end fw-semibold"><?= $fmt($fs->getOneTimeTotal()) ?></td>
                            <td class="text-end fw-semibold"><?= $fmt($fs->getMonthlyTotal()) ?><span class="small text-muted">/mo</span></td>
                            <td>
                                <?php if (empty($fs->activeTemplates)): ?>
                                    <span class="text-muted small">Upfront (No split)</span>
                                <?php elseif ($balanced): ?>
                                    <span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i><?= count($fs->activeTemplates) ?> Installments</span>
                                <?php else: ?>
                                    <span class="fx-pill fx-tone-bad"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>Mismatch (<?= $fmt($fs->getTemplateTotal()) ?>)</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <?= Html::a('Configure Items', ['structure-view', 'id' => $fs->id], ['class' => 'btn btn-sm btn-ghost']) ?>
                                <?= Html::a('Edit', ['structure-update', 'id' => $fs->id], ['class' => 'btn btn-sm btn-ghost ms-1']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$dataProvider->getModels()): ?>
                        <tr>
                            <td colspan="8" class="fx-empty">
                                <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                                No fee structures created yet.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($dataProvider->pagination && $dataProvider->pagination->pageCount > 1): ?>
            <div class="fx-pager">
                <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
            </div>
        <?php endif; ?>
    </div>
</div>
