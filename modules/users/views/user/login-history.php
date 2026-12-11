<?php

use yii\bootstrap5\LinkPager;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\users\models\UserLoginHistorySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\modules\users\models\UserLoginHistory[] $history */

$this->title = 'User Login History';
?>

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface: #ffffff;
    --fx-surface-soft: #f8f7fc;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;
    --fx-ok-soft: #e6f7ef;
    --fx-ok-ink: #046c4e;
    --fx-neutral-soft: #f3f2f8;
    --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx-head {
    display: flex; align-items: flex-end; justify-content: space-between;
    gap: 1rem; flex-wrap: wrap; margin-bottom: 1.25rem;
}
.fx-eyebrow {
    font-size: .72rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: var(--fx-brand); margin-bottom: .25rem;
}
.fx-title { font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; margin: 0; line-height: 1.2; color: var(--fx-ink); }
.fx-sub { font-size: .9rem; color: var(--fx-muted); margin: .25rem 0 0; }
.fx-actions { display: flex; gap: .5rem; flex-wrap: wrap; }

.fx .btn {
    border-radius: 12px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .68rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 18px; box-shadow: var(--fx-shadow);
}
.fx-card-b { padding: 1.15rem 1.25rem; }
.fx-card-f { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); }

.fx .form-label {
    font-size: .74rem; font-weight: 600; color: var(--fx-muted);
    text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem;
}
.fx .form-control, .fx .form-select {
    border: 1px solid var(--fx-line); border-radius: 12px;
    font-size: .86rem; color: var(--fx-ink); background-color: var(--fx-surface);
}
.fx .form-control:focus, .fx .form-select:focus {
    border-color: var(--fx-brand); box-shadow: 0 0 0 3px var(--fx-brand-soft);
}

.fx-table { width: 100%; margin-bottom: 0; border-collapse: separate; border-spacing: 0; }
.fx-table thead th {
    font-size: .7rem; text-transform: uppercase; letter-spacing: .06em; font-weight: 700;
    color: var(--fx-muted); background: var(--fx-surface-soft);
    border-bottom: 1px solid var(--fx-line); padding: .78rem 1rem; white-space: nowrap;
}
.fx-table tbody td {
    padding: .8rem 1rem; border-bottom: 1px solid var(--fx-line);
    vertical-align: middle; font-size: .875rem;
}
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table tbody tr:hover { background: var(--fx-surface-soft); }

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-ok      { background: var(--fx-ok-soft); color: var(--fx-ok-ink); border-color: var(--fx-ok); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }

.fx .pagination { margin: 0; gap: .3rem; }
.fx .page-link {
    border-radius: 8px; border: 1px solid var(--fx-line); color: var(--fx-ink);
    font-size: .82rem; font-weight: 600; padding: .35rem .7rem;
}
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Users</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Audit authentication sessions, IP addresses, locations, and logout reasons.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Users', ['index'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <div class="fx-card mb-3">
        <div class="fx-card-b">
            <?= Html::beginForm(['login-history'], 'get', ['class' => 'row g-2 align-items-end']) ?>
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <?= Html::activeTextInput($searchModel, 'q', [
                        'class' => 'form-control form-control-sm',
                        'placeholder' => 'Username, IP address, or reason...',
                    ]) ?>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Session</label>
                    <?= Html::activeDropDownList($searchModel, 'is_active', ['1' => 'Active', '0' => 'Closed'], [
                        'prompt' => 'All Sessions',
                        'class' => 'form-select form-select-sm',
                    ]) ?>
                </div>
                <div class="col-md-2">
                    <label class="form-label">From</label>
                    <?= Html::activeInput('date', $searchModel, 'date_from', ['class' => 'form-control form-control-sm']) ?>
                </div>
                <div class="col-md-2">
                    <label class="form-label">To</label>
                    <?= Html::activeInput('date', $searchModel, 'date_to', ['class' => 'form-control form-control-sm']) ?>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <?= Html::submitButton('Filter', ['class' => 'btn btn-sm btn-primary flex-grow-1 justify-content-center']) ?>
                    <?= Html::a('Reset', ['login-history'], ['class' => 'btn btn-sm btn-ghost']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>

    <div class="fx-card overflow-hidden">
        <div class="table-responsive">
            <table class="table fx-table">
                <thead>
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
                            <td class="text-muted font-monospace"><?= $row->id ?></td>
                            <td class="fw-semibold"><?= Html::encode($row->user->username ?? '-') ?></td>
                            <td><?= !empty($row->login_at) ? date('d M Y h:i A', strtotime($row->login_at)) : '-' ?></td>
                            <td><?= !empty($row->logout_at) ? date('d M Y h:i A', strtotime($row->logout_at)) : '-' ?></td>
                            <td class="font-monospace"><?= Html::encode($row->ip_address ?: '-') ?></td>
                            <td><?= Html::encode($row->location ?: '-') ?></td>
                            <td>
                                <?php if ((int)$row->is_active === 1): ?>
                                    <span class="fx-pill fx-pill-ok">
                                        <i class="fa-solid fa-circle-check" aria-hidden="true"></i> Active
                                    </span>
                                <?php else: ?>
                                    <span class="fx-pill fx-pill-neutral">
                                        <i class="fa-solid fa-circle-minus" aria-hidden="true"></i> Closed
                                    </span>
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
            <div class="fx-card-f">
                <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
            </div>
        <?php endif; ?>
    </div>
</div>
