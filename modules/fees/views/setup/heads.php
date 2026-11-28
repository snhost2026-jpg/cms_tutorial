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

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h5 class="fw-bold mb-0"><?= $model->isNewRecord ? 'Add Fee Head' : 'Update Fee Head' ?></h5>
            </div>
            <div class="card-body p-4">
                <?php $form = ActiveForm::begin(); ?>
                    <?= $form->field($model, 'fee_head_code')->textInput(['placeholder' => 'e.g. ADM, TUT, MAT', 'maxlength' => true]) ?>
                    <?= $form->field($model, 'fee_head_name')->textInput(['placeholder' => 'e.g. Tuition Fee', 'maxlength' => true]) ?>
                    <?= $form->field($model, 'description')->textInput(['maxlength' => true]) ?>
                    <?= $form->field($model, 'is_recurring')->dropDownList([0 => 'No (One-time)', 1 => 'Yes (Monthly Recurring)']) ?>
                    <?= $form->field($model, 'is_refundable')->dropDownList([1 => 'Yes (Refundable)', 0 => 'No (Non-refundable)']) ?>
                    <?= $form->field($model, 'status')->dropDownList([1 => 'Active', 0 => 'Inactive']) ?>
                    <div class="d-flex gap-2">
                        <?= Html::submitButton($model->isNewRecord ? 'Create Head' : 'Save Changes', ['class' => 'btn btn-primary flex-grow-1']) ?>
                        <?php if (!$model->isNewRecord): ?>
                            <?= Html::a('Cancel', ['heads'], ['class' => 'btn btn-outline-secondary']) ?>
                        <?php endif; ?>
                    </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white border-bottom py-3 px-4">
                <h5 class="fw-bold mb-0">Configured Fee Heads</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Code</th>
                            <th>Name</th>
                            <th>Recurring</th>
                            <th>Refundable</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($dataProvider->getModels() as $head): ?>
                            <tr>
                                <td class="ps-4 font-monospace fw-bold"><?= Html::encode($head->fee_head_code) ?></td>
                                <td>
                                    <div class="fw-semibold"><?= Html::encode($head->fee_head_name) ?></div>
                                    <?php if ($head->description): ?>
                                        <div class="small text-muted"><?= Html::encode($head->description) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= (int) $head->is_recurring === 1 ? '<span class="badge bg-info-subtle text-info-emphasis">Monthly</span>' : '<span class="text-muted small">One-time</span>' ?></td>
                                <td><?= (int) $head->is_refundable === 1 ? 'Yes' : 'No' ?></td>
                                <td>
                                    <?= (int) $head->status === 1
                                        ? '<span class="badge bg-success-subtle text-success">Active</span>'
                                        : '<span class="badge bg-secondary-subtle text-secondary">Inactive</span>' ?>
                                </td>
                                <td class="text-end pe-4 text-nowrap">
                                    <?= Html::a('Edit', ['heads', 'edit_id' => $head->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                                    <?= Html::a((int) $head->status === 1 ? 'Disable' : 'Enable', ['head-toggle', 'id' => $head->id], [
                                        'class' => 'btn btn-sm btn-outline-secondary',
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
