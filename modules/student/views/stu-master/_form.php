<?php

use app\modules\student\models\StuInfo;
use app\modules\student\models\StuMaster;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $master app\modules\student\models\StuMaster */
/* @var $info app\modules\student\models\StuInfo */
/* @var $lists array */

$form = ActiveForm::begin(['options' => ['class' => 'student-form fx-split-form', 'enctype' => 'multipart/form-data']]);

$col = function ($model, $attr, $size = 4, $type = 'text') use ($form) {
    return '<div class="col-md-' . $size . '">'
        . $form->field($model, $attr)->input($type, ['maxlength' => true, 'class' => 'form-control'])
        . '</div>';
};
$select = function ($model, $attr, $items, $size = 4) use ($form) {
    return '<div class="col-md-' . $size . '">'
        . $form->field($model, $attr)->dropDownList($items, ['prompt' => '— Select —', 'class' => 'form-select'])
        . '</div>';
};
$classField = function ($attr, $key, $size = 4) use ($form, $master, $lists) {
    $field = $form->field($master, $attr);
    $html = !empty($lists[$key])
        ? $field->dropDownList($lists[$key], ['prompt' => '— Select —', 'class' => 'form-select'])
        : $field->input('number', ['min' => 0, 'class' => 'form-control']);
    return '<div class="col-md-' . $size . '">' . $html . '</div>';
};
?>

<style>
.fx-split-form .fx-split-sec {
    display: grid;
    grid-template-columns: minmax(220px, 32%) minmax(0, 1fr);
    gap: 1.5rem 2rem;
    padding-bottom: 1.75rem;
    margin-bottom: 1.75rem;
    border-bottom: 1px solid var(--fx-line, #e8e6f0);
    align-items: start;
}
.fx-split-form .fx-split-sec:last-of-type { border-bottom: 0; margin-bottom: 1rem; }
.fx-split-form .fx-split-aside { position: sticky; top: 1rem; }
.fx-split-form .fx-split-title {
    font-size: 1rem; font-weight: 700; color: var(--fx-ink, #1b1b3a);
    display: flex; align-items: center; gap: .5rem; margin: 0 0 .35rem;
}
.fx-split-form .fx-split-title i { color: var(--fx-brand, #5b3fd9); }
.fx-split-form .fx-split-desc { font-size: .84rem; color: var(--fx-muted, #6b6a80); line-height: 1.5; margin: 0; }
.fx-split-form .fx-split-card {
    background: #fff; border: 1px solid var(--fx-line, #e8e6f0);
    border-radius: 16px; padding: 1.35rem 1.5rem;
    box-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 8px 24px -14px rgba(27, 27, 58, .12);
}
.fx-split-form .fx-hr { border: 0; border-top: 1px solid var(--fx-line, #e8e6f0); margin: 1.25rem 0; opacity: 1; }
.fx-split-form .fx-sticky-bar {
    position: sticky; bottom: 1rem; z-index: 20;
    display: flex; justify-content: flex-end; gap: .6rem; flex-wrap: wrap;
    padding: .9rem 1.25rem; border-radius: 14px;
    background: rgba(255, 255, 255, .94); backdrop-filter: blur(8px);
    border: 1px solid var(--fx-line, #e8e6f0);
    box-shadow: 0 8px 24px -8px rgba(27, 27, 58, .14);
}
@media (max-width: 991.98px) {
    .fx-split-form .fx-split-sec { grid-template-columns: 1fr; gap: .85rem; }
    .fx-split-form .fx-split-aside { position: static; }
}
</style>

<?= $form->errorSummary([$master, $info], ['class' => 'alert alert-danger rounded-4']) ?>

<!-- Student Personal Details -->
<section class="fx-split-sec">
    <div class="fx-split-aside">
        <h2 class="fx-split-title"><i class="fa-solid fa-user-graduate" aria-hidden="true"></i> Student Information</h2>
        <p class="fx-split-desc">Core enrollment identity, profile photo, demographics, and direct contact numbers.</p>
    </div>
    <div class="fx-split-card">
        <div class="row g-3">
            <?= $col($info, 'stu_unique_id', 3) ?>
            <?= $col($info, 'application_no', 3) ?>
            <?= $col($info, 'stu_admission_date', 3, 'date') ?>
            <?= $select($master, 'is_status', StuMaster::statusOptions(), 3) ?>
        </div>
        <div class="row g-3 mt-1 align-items-end">
            <div class="col-md-6">
                <?= $form->field($info, 'profileImageFile')->fileInput(['accept' => 'image/png,image/jpeg,image/webp', 'class' => 'form-control']) ?>
            </div>
            <?php if (!empty($info->Profile_image)): ?>
                <div class="col-md-6">
                    <div class="text-muted small mb-1">Current profile image</div>
                    <?= Html::img($info->Profile_image, ['alt' => 'Student profile', 'class' => 'fx-thumb-preview']) ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="row g-3 mt-1">
            <?= $select($info, 'stu_title', StuInfo::titleOptions(), 2) ?>
            <?= $col($info, 'stu_first_name', 4) ?>
            <?= $col($info, 'stu_middle_name', 3) ?>
            <?= $col($info, 'stu_last_name', 3) ?>
        </div>
        <div class="row g-3 mt-1">
            <?= $select($info, 'stu_gender', StuInfo::genderOptions(), 3) ?>
            <?= $col($info, 'stu_dob', 3, 'date') ?>
            <?= $col($info, 'stu_birthplace', 3) ?>
            <?= $col($info, 'stu_religion', 3) ?>
        </div>
        <div class="row g-3 mt-1">
            <?= $col($info, 'stu_aadhaar', 3) ?>
            <?= $col($info, 'stu_mobile_no', 3, 'tel') ?>
            <?= $col($info, 'stu_whatsapp_no', 3, 'tel') ?>
            <?= $col($info, 'stu_email_id', 3, 'email') ?>
        </div>
    </div>
</section>

<!-- Class Placement -->
<section class="fx-split-sec">
    <div class="fx-split-aside">
        <h2 class="fx-split-title"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i> Class Placement</h2>
        <p class="fx-split-desc">Assign the student to their active course, batch, and section.</p>
    </div>
    <div class="fx-split-card">
        <div class="row g-3">
            <?= $classField('stu_master_course_id', 'course', 4) ?>
            <?= $classField('stu_master_batch_id', 'batch', 4) ?>
            <?= $classField('stu_master_section_id', 'section', 4) ?>
        </div>
    </div>
</section>

<!-- Parent & Guardian Information -->
<section class="fx-split-sec">
    <div class="fx-split-aside">
        <h2 class="fx-split-title"><i class="fa-solid fa-users" aria-hidden="true"></i> Family &amp; Guardian</h2>
        <p class="fx-split-desc">Father, mother, and legal guardian contact information for academic and fee notices.</p>
    </div>
    <div class="fx-split-card">
        <h3 class="fx-subhead">Father's Details</h3>
        <div class="row g-3">
            <?= $col($info, 'father_name', 4) ?>
            <?= $col($info, 'father_occupation', 4) ?>
            <?= $col($info, 'father_email', 4, 'email') ?>
        </div>
        <div class="row g-3 mt-1">
            <?= $col($info, 'father_mobile', 4, 'tel') ?>
            <?= $col($info, 'father_whatsapp', 4, 'tel') ?>
        </div>

        <hr class="fx-hr">

        <h3 class="fx-subhead">Mother's Details</h3>
        <div class="row g-3">
            <?= $col($info, 'mother_name', 4) ?>
            <?= $col($info, 'mother_occupation', 4) ?>
            <?= $col($info, 'mother_email', 4, 'email') ?>
        </div>
        <div class="row g-3 mt-1">
            <?= $col($info, 'mother_mobile', 4, 'tel') ?>
            <?= $col($info, 'mother_whatsapp', 4, 'tel') ?>
        </div>

        <hr class="fx-hr">

        <h3 class="fx-subhead">Legal Guardian (if different from parents)</h3>
        <div class="row g-3">
            <?= $col($info, 'guardian_name', 4) ?>
            <?= $col($info, 'guardian_relation', 4) ?>
            <?= $col($info, 'guardian_mobile', 4, 'tel') ?>
        </div>
    </div>
</section>

<!-- Address & Previous School -->
<section class="fx-split-sec">
    <div class="fx-split-aside">
        <h2 class="fx-split-title"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Address &amp; Education</h2>
        <p class="fx-split-desc">Current residential address and previous school record.</p>
    </div>
    <div class="fx-split-card">
        <div class="row g-3">
            <?= $col($info, 'address_line', 12) ?>
        </div>
        <div class="row g-3 mt-1">
            <?= $col($info, 'city', 4) ?>
            <?= $col($info, 'state', 4) ?>
            <?= $col($info, 'pincode', 4) ?>
        </div>

        <hr class="fx-hr">

        <h3 class="fx-subhead">Previous School Details</h3>
        <div class="row g-3">
            <?= $col($info, 'prev_school_name', 8) ?>
            <?= $col($info, 'prev_class', 4) ?>
        </div>
    </div>
</section>

<!-- Emergency Contact -->
<section class="fx-split-sec">
    <div class="fx-split-aside">
        <h2 class="fx-split-title"><i class="fa-solid fa-phone-volume" aria-hidden="true"></i> Emergency Contact</h2>
        <p class="fx-split-desc">Primary person to reach in case of an urgent campus situation.</p>
    </div>
    <div class="fx-split-card">
        <div class="row g-3">
            <?= $col($info, 'emergency_contact_name', 6) ?>
            <?= $col($info, 'emergency_contact_phone', 6, 'tel') ?>
        </div>
    </div>
</section>

<div class="fx-sticky-bar">
    <?= Html::a('Cancel', $master->isNewRecord ? ['index'] : ['view', 'id' => $master->stu_master_id], ['class' => 'btn btn-ghost']) ?>
    <?= Html::submitButton($master->isNewRecord ? '<i class="fa-solid fa-check me-1" aria-hidden="true"></i> Create Student' : '<i class="fa-solid fa-floppy-disk me-1" aria-hidden="true"></i> Save Changes', ['class' => 'btn btn-primary']) ?>
</div>

<?php ActiveForm::end(); ?>
