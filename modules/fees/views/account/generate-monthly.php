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

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    --bs-btn-active-bg: var(--fx-brand-dark); --bs-btn-active-border-color: var(--fx-brand-dark);
    --bs-btn-focus-shadow-rgb: 91, 63, 217;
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
.fx-split-sec { display: grid; grid-template-columns: minmax(0, 1fr); gap: 1.25rem; margin-bottom: 1.75rem; align-items: start; }
@media (min-width: 992px) { .fx-split-sec { grid-template-columns: minmax(220px, 32%) minmax(0, 1fr); gap: 2rem; } }
.fx-split-aside { position: sticky; top: 1.25rem; }
.fx-split-aside h2 { font-size: 1rem; font-weight: 700; margin: 0 0 .35rem; color: var(--fx-ink); display: flex; align-items: center; gap: .45rem; }
.fx-split-aside h2 i { color: var(--fx-brand); }
.fx-split-aside p { font-size: .84rem; color: var(--fx-muted); margin: 0; line-height: 1.5; }
.fx-split-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); padding: 1.5rem; }
.fx-split-card .form-label { font-size: .78rem; font-weight: 600; color: var(--fx-ink); margin-bottom: .35rem; }
.fx-split-card .form-control, .fx-split-card .form-select { border: 1px solid var(--fx-line); border-radius: 12px; font-size: .88rem; padding: .52rem .8rem; }
.fx-split-card .form-control:focus, .fx-split-card .form-select:focus { border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft); }
.fx-sticky-bar { position: sticky; bottom: 1rem; z-index: 20; display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap; padding: .9rem 1.25rem; background: rgba(255,255,255,.92); backdrop-filter: blur(8px); border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 8px 24px rgba(27,27,58,.08); }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Billing</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Generates monthly recurring liabilities (such as <code>TUT-YYYY-MM</code>) across active accounts on <code>MONTHLY</code> or <code>BOTH</code> plans.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to Accounts', ['index'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <?= Html::beginForm(['generate-monthly'], 'post') ?>
    <div class="fx-split-sec">
        <div class="fx-split-aside">
            <h2><i class="fa-solid fa-calendar-plus" aria-hidden="true"></i>Billing Period &amp; Scope</h2>
            <p>Select the billing month and optionally narrow by course or batch. Accounts already billed for this period are skipped automatically.</p>
        </div>
        <div class="fx-split-card">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="gen-year-month">Billing Month <span class="text-danger">*</span></label>
                    <?= Html::input('month', 'year_month', $yearMonth, ['class' => 'form-control', 'id' => 'gen-year-month', 'required' => true]) ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="gen-course">Course (Optional)</label>
                    <?= Html::dropDownList('course_id', $courseId, $lists['course'], ['class' => 'form-select', 'id' => 'gen-course', 'prompt' => 'All Courses']) ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="gen-batch">Batch (Optional)</label>
                    <?= Html::dropDownList('batch_id', $batchId, $lists['batch'], ['class' => 'form-select', 'id' => 'gen-batch', 'prompt' => 'All Batches']) ?>
                </div>
                <div class="col-12">
                    <div class="form-check pt-1">
                        <?= Html::checkbox('prorate', $prorate, ['class' => 'form-check-input', 'id' => 'chk-bulk-prorate']) ?>
                        <label class="form-check-label small" for="chk-bulk-prorate">
                            Prorate tuition for students admitted mid-way during this billing month
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="fx-sticky-bar">
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-ghost']) ?>
        <?= Html::submitButton('<i class="fa-solid fa-bolt me-1" aria-hidden="true"></i> Run Monthly Demand Generator', ['class' => 'btn btn-primary']) ?>
    </div>
    <?= Html::endForm() ?>
</div>
