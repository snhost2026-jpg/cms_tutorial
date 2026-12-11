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
.fx-err-card {
    max-width: 520px;
    width: 100%;
    background: var(--fx-surface);
    border: 1px solid var(--fx-line);
    border-radius: 16px;
    box-shadow: var(--fx-shadow);
    padding: 2.5rem 2rem;
    text-align: center;
}
.fx-err-code {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: .3rem .85rem;
    border-radius: 999px;
    background: var(--fx-brand-soft);
    color: var(--fx-brand);
    border: 1px solid var(--fx-brand-line);
    font-size: .85rem;
    font-weight: 700;
    margin-bottom: 1rem;
}
.fx-err-title { font-size: 1.5rem; font-weight: 700; letter-spacing: -.02em; margin: 0 0 .6rem; color: var(--fx-ink); }
.fx-err-desc { font-size: .92rem; color: var(--fx-muted); margin: 0 0 1.5rem; line-height: 1.5; }
.fx-err .btn-primary {
    background: var(--fx-brand); border-color: var(--fx-brand); color: #fff;
    border-radius: 10px; font-weight: 600; font-size: .875rem; padding: .55rem 1.15rem;
}
.fx-err .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
</style>

<div class="fx-err site-error">
    <div class="fx-err-card">
        <div class="fx-err-code">Error <?= Html::encode((string) $statusCode) ?></div>
        <h1 class="fx-err-title"><?= Html::encode($message) ?></h1>
        <p class="fx-err-desc">
            The above error occurred while the Web server was processing your request.
            Please contact us if you think this is a server error. Thank you.
        </p>
        <?= Html::a(
            '<i class="fa-solid fa-house me-1" aria-hidden="true"></i> Go to Homepage',
            Yii::$app->homeUrl,
            ['class' => 'btn btn-primary'],
        ) ?>
    </div>
</div>
