<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */

$route = Yii::$app->controller ? Yii::$app->controller->route : '';

// Lightweight in-page sub-nav shown only for sections with 3+ sibling pages.
$sections = [
    [
        'label' => 'Collect',
        'items' => [
            ['label' => 'Collect Fee', 'url' => ['/fees/payment/collect'], 'routes' => ['fees/payment/collect']],
            ['label' => 'Receipts & Payments', 'url' => ['/fees/payment/index'], 'routes' => ['fees/payment/index', 'fees/payment/receipt', 'fees/payment/allocate']],
            ['label' => 'Refunds', 'url' => ['/fees/payment/refunds'], 'routes' => ['fees/payment/refunds', 'fees/payment/refund-create']],
        ],
    ],
    [
        'label' => 'Reports',
        'items' => [
            ['label' => 'Collections', 'url' => ['/fees/default/collections'], 'routes' => ['fees/default/collections']],
            ['label' => 'Defaulters', 'url' => ['/fees/default/defaulters'], 'routes' => ['fees/default/defaulters']],
            ['label' => 'Reminders', 'url' => ['/fees/default/notifications'], 'routes' => ['fees/default/notifications']],
        ],
    ],
];

$activeSection = null;
$activeItem = null;
foreach ($sections as $si => $section) {
    foreach ($section['items'] as $ii => $item) {
        if (in_array($route, $item['routes'], true)) {
            $activeSection = $si;
            $activeItem = $ii;
            break 2;
        }
    }
}
?>

<?php if ($activeSection !== null): ?>
<style>
.fx-nav {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-brand: #5b3fd9;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    margin-bottom: 1.25rem;
}
.fx-nav-sub { display: flex; flex-wrap: wrap; gap: .375rem; }
.fx-nav-sub-link {
    padding: .35rem .85rem;
    border: 1px solid var(--fx-line);
    border-radius: 999px;
    color: var(--fx-muted);
    background: #fff;
    font-size: .825rem;
    font-weight: 500;
    text-decoration: none;
    transition: background .15s ease, color .15s ease, border-color .15s ease;
}
.fx-nav-sub-link:hover { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }
.fx-nav-sub-link.is-active {
    background: var(--fx-brand-soft);
    border-color: var(--fx-brand-line);
    color: var(--fx-brand);
    font-weight: 600;
}
</style>

<nav class="fx-nav fee-no-print" aria-label="<?= Html::encode($sections[$activeSection]['label']) ?> sections">
    <div class="fx-nav-sub">
        <?php foreach ($sections[$activeSection]['items'] as $ii => $item): ?>
            <a href="<?= Url::to($item['url']) ?>"
               class="fx-nav-sub-link<?= $ii === $activeItem ? ' is-active' : '' ?>"
               <?= $ii === $activeItem ? 'aria-current="page"' : '' ?>>
                <?= Html::encode($item['label']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</nav>
<?php endif; ?>
