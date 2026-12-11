<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;
use yii\web\HttpException;

$this->title = $name;
$statusCode = $exception instanceof HttpException ? $exception->statusCode : 500;
$friendlyHeadline = match ($statusCode) {
    404 => "We couldn't find that page",
    403 => "You don't have access to this page",
    400 => "That request didn't look quite right",
    default => 'Something went wrong on our end',
};
$friendlyHint = match ($statusCode) {
    404 => 'The link may have moved or been mistyped. Let us take you back to a safe place.',
    403 => 'If you believe you should have access, please check with your administrator.',
    400 => 'Please go back, refresh the page, and try your action again.',
    default => 'We ran into an unexpected issue while loading this page. Please try again in a moment.',
};
?>

<style>
.fx-err {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface: #ffffff;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
    padding: 3rem 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
}
.fx-err *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx-err-card {
    max-width: 520px;
    width: 100%;
    background: var(--fx-surface);
    border: 1px solid var(--fx-line);
    border-radius: 18px;
    box-shadow: var(--fx-shadow);
    padding: 2.5rem 2rem;
    text-align: center;
}
.fx-err-code {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: .4rem;
    padding: .3rem .85rem;
    border-radius: 999px;
    background: var(--fx-brand-soft);
    color: var(--fx-brand);
    border: 1px solid var(--fx-brand-line);
    font-size: .82rem;
    font-weight: 700;
    margin-bottom: 1rem;
}
.fx-err-title { font-size: 1.5rem; font-weight: 700; letter-spacing: -.02em; margin: 0 0 .5rem; color: var(--fx-ink); }
.fx-err-msg { font-size: .88rem; color: var(--fx-ink); font-weight: 500; margin: 0 0 .5rem; }
.fx-err-desc { font-size: .92rem; color: var(--fx-muted); margin: 0 0 1.5rem; line-height: 1.6; }
.fx-err-actions { display: flex; justify-content: center; flex-wrap: wrap; gap: .6rem; }
.fx-err .btn { border-radius: 12px; font-weight: 600; font-size: .875rem; padding: .55rem 1.15rem; }
.fx-err .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx-err .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx-err .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx-err .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }
</style>

<div class="fx-err site-error">
    <div class="fx-err-card">
        <div class="fx-err-code"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> Status <?= Html::encode((string) $statusCode) ?></div>
        <h1 class="fx-err-title"><?= Html::encode($friendlyHeadline) ?></h1>
        <?php if (!empty($message)): ?>
            <p class="fx-err-msg"><?= Html::encode($message) ?></p>
        <?php endif; ?>
        <p class="fx-err-desc"><?= Html::encode($friendlyHint) ?></p>
        <div class="fx-err-actions">
            <?= Html::a(
                '<i class="fa-solid fa-house me-1" aria-hidden="true"></i> Back to Home',
                Yii::$app->homeUrl,
                ['class' => 'btn btn-primary'],
            ) ?>
            <button type="button" class="btn btn-ghost" onclick="history.back()">
                <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Go Back
            </button>
        </div>
    </div>
</div>
