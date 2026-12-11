<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $enquiryNo string|null */

$this->title = 'Enquiry Submitted';
$this->params['breadcrumbs'] = [$this->title];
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
    --fx-ok: #0e9f6e;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .6rem 1.15rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); padding: 2.5rem 2rem; text-align: center; }
.fx-ref-box { display: inline-block; padding: .85rem 1.5rem; margin-bottom: 1.5rem; border: 1px solid var(--fx-brand-line); border-radius: 12px; background: var(--fx-brand-soft); }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: 1.35rem; font-weight: 700; color: var(--fx-brand); }
</style>

<div class="fx admission-enquiry-success py-4">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="fx-card">
                <div class="mb-3">
                    <i class="fa-solid fa-circle-check fa-4x" style="color:var(--fx-ok)" aria-hidden="true"></i>
                </div>
                <h1 class="h3 fw-bold mb-2">Thank You for Your Enquiry!</h1>
                <p class="text-muted mb-3">
                    We have received your admission enquiry. Our admissions counselor will get in touch with you soon.
                </p>

                <?php if ($enquiryNo): ?>
                    <div class="fx-ref-box">
                        <div class="small text-muted">Your Enquiry Reference Number</div>
                        <div class="fx-mono"><?= Html::encode($enquiryNo) ?></div>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <?= Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Submit Another Enquiry', ['public'], ['class' => 'btn btn-ghost']) ?>
                    <?php if (Yii::$app->user->isGuest): ?>
                        <?= Html::a('<i class="fa-solid fa-right-to-bracket me-1" aria-hidden="true"></i> Back to Login', ['/site/login'], ['class' => 'btn btn-primary']) ?>
                    <?php else: ?>
                        <?= Html::a('<i class="fa-solid fa-list me-1" aria-hidden="true"></i> View Enquiries', ['index'], ['class' => 'btn btn-primary']) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
