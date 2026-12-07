<?php

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\users\models\UserLoginHistorySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\modules\users\models\UserLoginHistory[] $history */

$this->title = 'User Login History';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0"><?= Html::encode($this->title) ?></h3>
    <?= Html::a('<i class="fa-solid fa-arrow-left me-1"></i> Back to Users', ['index'], ['class' => 'btn btn-outline-secondary btn-sm']) ?>
</div>

<div class="card border-0 shadow-sm rounded-4 mb-3">
    <div class="card-body p-3">
        <?= Html::beginForm(['login-history'], 'get', ['class' => 'row g-2 align-items-end']) ?>
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Search</label>
                <?= Html::activeTextInput($searchModel, 'q', [
                    'class' => 'form-control form-control-sm',
                    'placeholder' => 'Username, IP address, or reason...',
                ]) ?>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Session</label>
                <?= Html::activeDropDownList($searchModel, 'is_active', ['1' => 'Active', '0' => 'Closed'], [
                    'prompt' => 'All Sessions',
                    'class' => 'form-select form-select-sm',
                ]) ?>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">From</label>
                <?= Html::activeInput('date', $searchModel, 'date_from', ['class' => 'form-control form-control-sm']) ?>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">To</label>
                <?= Html::activeInput('date', $searchModel, 'date_to', ['class' => 'form-control form-control-sm']) ?>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <?= Html::submitButton('Filter', ['class' => 'btn btn-sm btn-primary flex-grow-1']) ?>
                <?= Html::a('Reset', ['login-history'], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Login At</th>
                        <th>Logout At</th>
                        <th>IP Address</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td><?= $row->id ?></td>
                            <td><?= Html::encode($row->user->username ?? '-') ?></td>
                            <td><?= !empty($row->login_at) ? date('d M Y h:i A', strtotime($row->login_at)) : '-' ?></td>
                            <td><?= !empty($row->logout_at) ? date('d M Y h:i A', strtotime($row->logout_at)) : '-' ?></td>
                            <td><?= Html::encode($row->ip_address ?: '-') ?></td>
                            <td><?= Html::encode($row->location ?: '-') ?></td>
                            <td>
                                <?php if ((int)$row->is_active === 1): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Closed</span>
                                <?php endif; ?>
                            </td>
                            <td><?= Html::encode($row->logout_reason ?: '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($history)): ?>
                        <tr><td colspan="8" class="text-center text-muted py-4">No login history records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (isset($dataProvider) && $dataProvider->pagination && $dataProvider->pagination->pageCount > 1): ?>
            <div class="p-3 border-top">
                <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
            </div>
        <?php endif; ?>
    </div>
</div>
