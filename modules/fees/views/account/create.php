<?php

use app\modules\fees\models\StudentFeeAccount;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var StudentFeeAccount $model */
/** @var array $customRows */
/** @var bool $generateFirstMonth */
/** @var bool $prorateFirstMonth */
/** @var array $lists */
/** @var array $placementMeta */

$this->title = 'Assign Fee Structure to Student';
$this->params['breadcrumbs'][] = ['label' => 'Student Fee Accounts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('@app/modules/fees/views/_nav') ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom py-3 px-4">
        <h5 class="fw-bold mb-0"><?= Html::encode($this->title) ?></h5>
    </div>
    <div class="card-body p-4">
        <?php $form = ActiveForm::begin(['id' => 'fee-enroll-form']); ?>
        <div class="row g-3">
            <div class="col-md-6">
                <?php if (!empty($lists['student'])): ?>
                    <?= $form->field($model, 'student_id')->dropDownList($lists['student'], [
                        'prompt' => 'Select Student',
                        'id' => 'acc-student-id',
                        'class' => 'form-select',
                    ]) ?>
                <?php else: ?>
                    <?= $form->field($model, 'student_id')->input('number', ['min' => 1, 'id' => 'acc-student-id', 'placeholder' => 'Student Master ID']) ?>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <?= $form->field($model, 'fee_structure_id')->dropDownList($lists['fee_structure'], [
                    'prompt' => 'Select Pricing Structure',
                    'id' => 'acc-structure-id',
                    'class' => 'form-select',
                ]) ?>
            </div>

            <div class="col-12 d-none" id="acc-structure-preview">
                <div class="alert alert-light border rounded-3 mb-0 py-2 px-3 small" id="acc-structure-preview-body"></div>
            </div>

            <div class="col-md-3">
                <?php if (!empty($lists['course'])): ?>
                    <?= $form->field($model, 'course_id')->dropDownList($lists['course'], ['prompt' => 'Select Course', 'id' => 'acc-course-id', 'class' => 'form-select']) ?>
                <?php else: ?>
                    <?= $form->field($model, 'course_id')->input('number', ['min' => 1, 'id' => 'acc-course-id']) ?>
                <?php endif; ?>
            </div>

            <div class="col-md-3">
                <?php if (!empty($lists['batch'])): ?>
                    <?= $form->field($model, 'batch_id')->dropDownList($lists['batch'], ['prompt' => 'Optional Batch', 'id' => 'acc-batch-id', 'class' => 'form-select']) ?>
                <?php else: ?>
                    <?= $form->field($model, 'batch_id')->input('number', ['min' => 1, 'id' => 'acc-batch-id']) ?>
                <?php endif; ?>
            </div>

            <div class="col-md-3">
                <?php if (!empty($lists['academic_session'])): ?>
                    <?= $form->field($model, 'academic_session_id')->dropDownList($lists['academic_session'], ['id' => 'acc-session-id', 'class' => 'form-select']) ?>
                <?php else: ?>
                    <?= $form->field($model, 'academic_session_id')->input('number', ['min' => 1, 'id' => 'acc-session-id']) ?>
                <?php endif; ?>
            </div>

            <div class="col-md-3">
                <?= $form->field($model, 'enrollment_date')->input('date') ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, 'installment_mode')->dropDownList(StudentFeeAccount::modeOptions(), [
                    'id' => 'acc-installment-mode',
                    'class' => 'form-select',
                ]) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, 'billing_day')->input('number', ['min' => 1, 'max' => 31]) ?>
            </div>

            <div class="col-md-4">
                <?= $form->field($model, 'remarks')->textInput(['maxlength' => true, 'placeholder' => 'Optional agreement remarks']) ?>
            </div>
        </div>

        <!-- Custom Installments Section -->
        <div id="custom-installments-wrap" class="border rounded-4 p-3 mt-3 bg-light-subtle <?= $model->installment_mode === StudentFeeAccount::MODE_CUSTOM ? '' : 'd-none' ?>">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Custom Installment Schedule</h6>
                <button type="button" class="btn btn-sm btn-outline-primary" id="btn-add-custom-inst">+ Add Installment Row</button>
            </div>
            <p class="small text-muted mb-2">Custom installment amounts must total the structure's agreed one-time charges.</p>
            <div id="custom-inst-rows">
                <?php
                $seedRows = !empty($customRows) ? $customRows : [
                    ['fee_head_id' => '', 'demand_name' => 'Custom Installment 1', 'amount' => '', 'due_date' => date('Y-m-d')],
                ];
                foreach ($seedRows as $idx => $cr):
                ?>
                    <div class="row g-2 mb-2 custom-inst-row align-items-center">
                        <div class="col-md-4">
                            <?= Html::dropDownList("custom_installments[{$idx}][fee_head_id]", $cr['fee_head_id'] ?? null, $lists['fee_head'], [
                                'class' => 'form-select form-select-sm',
                                'prompt' => 'Select Fee Head',
                            ]) ?>
                        </div>
                        <div class="col-md-3">
                            <?= Html::textInput("custom_installments[{$idx}][demand_name]", $cr['demand_name'] ?? '', [
                                'class' => 'form-control form-control-sm',
                                'placeholder' => 'Installment Title',
                            ]) ?>
                        </div>
                        <div class="col-md-2">
                            <?= Html::input('number', "custom_installments[{$idx}][amount]", $cr['amount'] ?? '', [
                                'class' => 'form-control form-control-sm',
                                'step' => '0.01',
                                'min' => '0',
                                'placeholder' => 'Amount',
                            ]) ?>
                        </div>
                        <div class="col-md-2">
                            <?= Html::input('date', "custom_installments[{$idx}][due_date]", $cr['due_date'] ?? date('Y-m-d'), [
                                'class' => 'form-control form-control-sm',
                            ]) ?>
                        </div>
                        <div class="col-md-1 text-end">
                            <button type="button" class="btn btn-sm btn-outline-danger btn-remove-custom-inst"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-4 mt-3">
            <div class="form-check">
                <?= Html::checkbox('generate_first_month', $generateFirstMonth, ['class' => 'form-check-input', 'id' => 'chk-gen-month']) ?>
                <label class="form-check-label small fw-semibold" for="chk-gen-month">
                    Immediately generate enrollment month's recurring tuition demand (for MONTHLY / BOTH plans)
                </label>
            </div>
            <div class="form-check">
                <?= Html::checkbox('prorate_first_month', $prorateFirstMonth, ['class' => 'form-check-input', 'id' => 'chk-prorate']) ?>
                <label class="form-check-label small" for="chk-prorate">
                    Prorate mid-month admission tuition by remaining days
                </label>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
            <?= Html::submitButton('<i class="fa-solid fa-check me-1"></i> Create Fee Account & Snapshot Demands', ['class' => 'btn btn-primary px-4']) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const meta = <?= json_encode($placementMeta) ?>;
    const headOptionsHtml = <?= json_encode(
        '<option value="">Select Fee Head</option>' . implode('', array_map(
            static fn($id, $lbl) => '<option value="' . (int) $id . '">' . Html::encode($lbl) . '</option>',
            array_keys($lists['fee_head']),
            array_values($lists['fee_head'])
        ))
    ) ?>;

    const studentEl = document.getElementById('acc-student-id');
    const structEl = document.getElementById('acc-structure-id');
    const courseEl = document.getElementById('acc-course-id');
    const batchEl = document.getElementById('acc-batch-id');
    const sessionEl = document.getElementById('acc-session-id');
    const modeEl = document.getElementById('acc-installment-mode');
    const customWrap = document.getElementById('custom-installments-wrap');
    const previewBox = document.getElementById('acc-structure-preview');
    const previewBody = document.getElementById('acc-structure-preview-body');

    if (studentEl) {
        studentEl.addEventListener('change', function () {
            const p = (meta.studentPlacement || {})[studentEl.value];
            if (p) {
                if (p.course_id && courseEl) courseEl.value = String(p.course_id);
                if (p.batch_id && batchEl) batchEl.value = String(p.batch_id);
            }
        });
    }

    function updateStructurePreview() {
        const info = (meta.structureMeta || {})[structEl ? structEl.value : ''];
        if (!info) {
            previewBox.classList.add('d-none');
            return;
        }
        if (courseEl) courseEl.value = String(info.course_id);
        if (info.batch_id && batchEl) batchEl.value = String(info.batch_id);
        if (info.academic_session_id && sessionEl) sessionEl.value = String(info.academic_session_id);

        previewBox.classList.remove('d-none');
        previewBody.innerHTML = '<strong>Selected Plan Summary:</strong> Model: <code>' + info.fee_model
            + '</code> · One-Time Charges: <strong>₹' + Number(info.one_time_total).toFixed(2)
            + '</strong> · Monthly Fee: <strong>₹' + Number(info.monthly_total).toFixed(2)
            + '</strong> · Predefined Installments: <strong>' + info.template_count + '</strong>';
    }

    if (structEl) {
        structEl.addEventListener('change', updateStructurePreview);
        updateStructurePreview();
    }

    if (modeEl) {
        modeEl.addEventListener('change', function () {
            customWrap.classList.toggle('d-none', modeEl.value !== 'CUSTOM');
        });
    }

    let nextIdx = 100;
    const rowsContainer = document.getElementById('custom-inst-rows');
    const addBtn = document.getElementById('btn-add-custom-inst');
    if (addBtn && rowsContainer) {
        addBtn.addEventListener('click', function () {
            const i = ++nextIdx;
            const div = document.createElement('div');
            div.className = 'row g-2 mb-2 custom-inst-row align-items-center';
            div.innerHTML = '<div class="col-md-4"><select name="custom_installments[' + i + '][fee_head_id]" class="form-select form-select-sm">' + headOptionsHtml + '</select></div>'
                + '<div class="col-md-3"><input type="text" name="custom_installments[' + i + '][demand_name]" class="form-control form-control-sm" placeholder="Installment Title"></div>'
                + '<div class="col-md-2"><input type="number" step="0.01" min="0" name="custom_installments[' + i + '][amount]" class="form-control form-control-sm" placeholder="Amount"></div>'
                + '<div class="col-md-2"><input type="date" name="custom_installments[' + i + '][due_date]" value="<?= date('Y-m-d') ?>" class="form-control form-control-sm"></div>'
                + '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-outline-danger btn-remove-custom-inst"><i class="fa-solid fa-xmark"></i></button></div>';
            rowsContainer.appendChild(div);
        });

        rowsContainer.addEventListener('click', function (e) {
            const rm = e.target.closest('.btn-remove-custom-inst');
            if (rm) rm.closest('.custom-inst-row').remove();
        });
    }
});
</script>
