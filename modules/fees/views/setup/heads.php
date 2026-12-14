<?php

use app\modules\fees\models\FeeHead;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var FeeHead $model */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Fee Heads';
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['/fees/default/index']];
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
    --fx-ok-soft: #e6f7ef; --fx-ok-ink: #046c4e;
    --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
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
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-card-head { padding: .95rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-head h2 { margin: 0; font-size: 1rem; font-weight: 700; }
.fx-card-body { padding: 1.25rem; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; font-weight: 700; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx .form-label { font-size: .82rem; font-weight: 600; color: var(--fx-ink); }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Setup</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Define reusable charge heads for one-time fees and monthly recurring tuition.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="fx-card">
                <div class="fx-card-head">
                    <h2><?= $model->isNewRecord ? 'Add Fee Head' : 'Update Fee Head' ?></h2>
                </div>
                <div class="fx-card-body">
                    <?php $form = ActiveForm::begin(); ?>
                        <?= $form->field($model, 'fee_head_code')->textInput(['placeholder' => 'e.g. ADM, TUT, MAT', 'maxlength' => true]) ?>
                        <?= $form->field($model, 'fee_head_name')->textInput(['placeholder' => 'e.g. Tuition Fee', 'maxlength' => true]) ?>
                        <?= $form->field($model, 'description')->textInput(['maxlength' => true]) ?>
                        <?= $form->field($model, 'is_recurring')->dropDownList([0 => 'No (One-time)', 1 => 'Yes (Monthly Recurring)']) ?>
                        <?= $form->field($model, 'is_refundable')->dropDownList([1 => 'Yes (Refundable)', 0 => 'No (Non-refundable)']) ?>
                        <?= $form->field($model, 'status')->dropDownList([1 => 'Active', 0 => 'Inactive']) ?>
                        <div class="d-flex gap-2 mt-3">
                            <?= Html::submitButton($model->isNewRecord ? 'Create Head' : 'Save Changes', ['class' => 'btn btn-primary flex-grow-1']) ?>
                            <?php if (!$model->isNewRecord): ?>
                                <?= Html::a('Cancel', ['heads'], ['class' => 'btn btn-ghost']) ?>
                            <?php endif; ?>
                        </div>
                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="fx-card">
                <div class="fx-card-head">
                    <h2>Configured Fee Heads</h2>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle fx-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Name</th>
                                <th>Recurring</th>
                                <th>Refundable</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($dataProvider->getModels() as $head): ?>
                                <tr>
                                    <td class="fx-mono"><?= Html::encode($head->fee_head_code) ?></td>
                                    <td>
                                        <div class="fw-semibold"><?= Html::encode($head->fee_head_name) ?></div>
                                        <?php if ($head->description): ?>
                                            <div class="small text-muted"><?= Html::encode($head->description) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= (int) $head->is_recurring === 1 ? '<span class="fx-pill fx-tone-info">Monthly</span>' : '<span class="text-muted small">One-time</span>' ?></td>
                                    <td><?= (int) $head->is_refundable === 1 ? 'Yes' : 'No' ?></td>
                                    <td>
                                        <?= (int) $head->status === 1
                                            ? '<span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Active</span>'
                                            : '<span class="fx-pill fx-tone-neutral">Inactive</span>' ?>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <?= Html::a('Edit', ['heads', 'edit_id' => $head->id], ['class' => 'btn btn-sm btn-ghost']) ?>
                                        <?= Html::a((int) $head->status === 1 ? 'Disable' : 'Enable', ['head-toggle', 'id' => $head->id], [
                                            'class' => 'btn btn-sm btn-ghost ms-1',
                                            'data-method' => 'post',
                                        ]) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
