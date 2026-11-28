<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */

$route = Yii::$app->controller ? Yii::$app->controller->route : '';
$tabs = [
    ['label' => 'Overview', 'icon' => 'fa-chart-pie', 'url' => ['/fees/default/index'], 'routes' => ['fees/default/index']],
    ['label' => 'Student Accounts', 'icon' => 'fa-id-card', 'url' => ['/fees/account/index'], 'routes' => ['fees/account/index', 'fees/account/create', 'fees/account/view', 'fees/account/generate-monthly']],
    ['label' => 'Collect Fee', 'icon' => 'fa-hand-holding-dollar', 'url' => ['/fees/payment/collect'], 'routes' => ['fees/payment/collect']],
    ['label' => 'Receipts & Payments', 'icon' => 'fa-receipt', 'url' => ['/fees/payment/index'], 'routes' => ['fees/payment/index', 'fees/payment/receipt', 'fees/payment/allocate']],
    ['label' => 'Concessions', 'icon' => 'fa-percent', 'url' => ['/fees/payment/adjustments'], 'routes' => ['fees/payment/adjustments']],
    ['label' => 'Refunds', 'icon' => 'fa-rotate-left', 'url' => ['/fees/payment/refunds'], 'routes' => ['fees/payment/refunds', 'fees/payment/refund-create']],
    ['label' => 'Defaulters', 'icon' => 'fa-triangle-exclamation', 'url' => ['/fees/default/defaulters'], 'routes' => ['fees/default/defaulters']],
    ['label' => 'Collections', 'icon' => 'fa-coins', 'url' => ['/fees/default/collections'], 'routes' => ['fees/default/collections']],
    ['label' => 'Reminders', 'icon' => 'fa-bell', 'url' => ['/fees/default/notifications'], 'routes' => ['fees/default/notifications']],
    ['label' => 'Fee Structures', 'icon' => 'fa-layer-group', 'url' => ['/fees/setup/structures'], 'routes' => ['fees/setup/structures', 'fees/setup/structure-create', 'fees/setup/structure-update', 'fees/setup/structure-view']],
    ['label' => 'Fee Heads', 'icon' => 'fa-tags', 'url' => ['/fees/setup/heads'], 'routes' => ['fees/setup/heads']],
];
?>

<div class="d-flex flex-wrap gap-1 mb-4 pb-2 border-bottom fee-no-print">
    <?php foreach ($tabs as $tab): ?>
        <?php $active = in_array($route, $tab['routes'], true); ?>
        <a href="<?= Url::to($tab['url']) ?>"
           class="btn btn-sm <?= $active ? 'btn-primary' : 'btn-light border text-secondary' ?> rounded-pill px-3">
            <i class="fa-solid <?= Html::encode($tab['icon']) ?> me-1"></i><?= Html::encode($tab['label']) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
    <div class="alert alert-<?= $type === 'error' ? 'danger' : Html::encode($type) ?> alert-dismissible fade show shadow-sm fee-no-print" role="alert">
        <?= Html::encode($message) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endforeach; ?>
