<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $enquiryNo string|null */

$this->title = 'Enquiry Submitted';
$this->params['breadcrumbs'] = [$this->title];
?>
<div class="admission-enquiry-success py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 text-center p-4 p-lg-5">
                <div class="mb-3">
                    <i class="fa-solid fa-circle-check text-success fa-4x"></i>
                </div>
                <h3 class="fw-bold text-dark mb-2">Thank You for Your Enquiry!</h3>
                <p class="text-muted mb-3">
                    We have received your admission enquiry. Our admissions counselor will get in touch with you soon.
                </p>

                <?php if ($enquiryNo): ?>
                    <div class="p-3 bg-light rounded-3 border mb-4 d-inline-block mx-auto px-4">
                        <div class="small text-muted">Your Enquiry Reference Number</div>
                        <div class="fs-4 fw-bold font-monospace text-primary"><?= Html::encode($enquiryNo) ?></div>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <?= Html::a('<i class="fa-solid fa-plus me-1"></i> Submit Another Enquiry', ['public'], ['class' => 'btn btn-outline-primary rounded-pill px-4']) ?>
                    <?php if (Yii::$app->user->isGuest): ?>
                        <?= Html::a('<i class="fa-solid fa-right-to-bracket me-1"></i> Back to Login', ['/site/login'], ['class' => 'btn btn-primary rounded-pill px-4']) ?>
                    <?php else: ?>
                        <?= Html::a('<i class="fa-solid fa-list me-1"></i> View Enquiries', ['index'], ['class' => 'btn btn-primary rounded-pill px-4']) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
