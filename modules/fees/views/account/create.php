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
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .75rem; }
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
.fx-preview { padding: .75rem 1rem; border: 1px solid var(--fx-brand-line); border-radius: 12px; background: var(--fx-brand-soft); color: var(--fx-ink); font-size: .85rem; }
.fx-subcard { border: 1px solid var(--fx-line); border-radius: 12px; background: #faf9fd; padding: 1rem; margin-top: 1.25rem; }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Accounts</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Create a student fee agreement and snapshot installment demands from a pricing structure.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to Accounts', ['index'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <?php $form = ActiveForm::begin(['id' => 'fee-enroll-form']); ?>
    <div class="fx-split-sec">
        <div class="fx-split-aside">
            <h2><i class="fa-solid fa-user-graduate" aria-hidden="true"></i>Student &amp; Pricing Plan</h2>
            <p>Select a student and pricing structure to auto-fill course/batch placement and preview fee totals.</p>
        </div>
        <div class="fx-split-card">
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
                    <div class="fx-preview" id="acc-structure-preview-body"></div>
                </div>

                <div class="col-md-6">
                    <?php if (!empty($lists['course'])): ?>
                        <?= $form->field($model, 'course_id')->dropDownList($lists['course'], ['prompt' => 'Select Course', 'id' => 'acc-course-id', 'class' => 'form-select']) ?>
                    <?php else: ?>
                        <?= $form->field($model, 'course_id')->input('number', ['min' => 1, 'id' => 'acc-course-id']) ?>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <?php if (!empty($lists['batch'])): ?>
                        <?= $form->field($model, 'batch_id')->dropDownList($lists['batch'], ['prompt' => 'Optional Batch', 'id' => 'acc-batch-id', 'class' => 'form-select']) ?>
                    <?php else: ?>
                        <?= $form->field($model, 'batch_id')->input('number', ['min' => 1, 'id' => 'acc-batch-id']) ?>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <?php if (!empty($lists['academic_session'])): ?>
                        <?= $form->field($model, 'academic_session_id')->dropDownList($lists['academic_session'], ['id' => 'acc-session-id', 'class' => 'form-select']) ?>
                    <?php else: ?>
                        <?= $form->field($model, 'academic_session_id')->input('number', ['min' => 1, 'id' => 'acc-session-id']) ?>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'enrollment_date')->input('date') ?>
                </div>
            </div>
        </div>
    </div>

    <div class="fx-split-sec">
        <div class="fx-split-aside">
            <h2><i class="fa-solid fa-calendar-check" aria-hidden="true"></i>Billing &amp; Installments</h2>
            <p>Choose standard or custom installment scheduling, billing day, and optional first-month demand generation.</p>
        </div>
        <div class="fx-split-card">
            <div class="row g-3">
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
            <div id="custom-installments-wrap" class="fx-subcard <?= $model->installment_mode === StudentFeeAccount::MODE_CUSTOM ? '' : 'd-none' ?>">
                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                    <h6 class="fw-bold mb-0">Custom Installment Schedule</h6>
                    <button type="button" class="btn btn-sm btn-ghost" id="btn-add-custom-inst">+ Add Installment Row</button>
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
                                <button type="button" class="btn btn-sm btn-ghost text-danger btn-remove-custom-inst" aria-label="Remove installment row"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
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
        </div>
    </div>

    <div class="fx-sticky-bar">
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-ghost']) ?>
        <?= Html::submitButton('<i class="fa-solid fa-check me-1" aria-hidden="true"></i> Create Fee Account & Snapshot Demands', ['class' => 'btn btn-primary']) ?>
    </div>
    <?php ActiveForm::end(); ?>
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
                + '<div class="col-md-1 text-end"><button type="button" class="btn btn-sm btn-ghost text-danger btn-remove-custom-inst" aria-label="Remove installment row"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button></div>';
            rowsContainer.appendChild(div);
        });

        rowsContainer.addEventListener('click', function (e) {
            const rm = e.target.closest('.btn-remove-custom-inst');
            if (rm) rm.closest('.custom-inst-row').remove();
        });
    }
});
</script>
