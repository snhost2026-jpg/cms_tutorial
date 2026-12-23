<?php

use app\models\User;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\modules\users\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\User[] $users */
/** @var array $roles */
/** @var app\modules\users\models\UserCreateForm $quickTempModel */

$this->title = 'User Management';
$tempBanner = Yii::$app->session->get('temp_user_created_banner');
if ($tempBanner !== null) {
    Yii::$app->session->remove('temp_user_created_banner');
}

$roleOptions = [];
foreach ($roles ?? [] as $roleObj) {
    $roleOptions[$roleObj->name] = ucfirst($roleObj->name);
}

$durationOptions = [
    1 => '1 Hour',
    6 => '6 Hours',
    12 => '12 Hours',
    24 => '24 Hours (Default)',
    48 => '48 Hours (2 Days)',
    72 => '72 Hours (3 Days)',
];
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
    --fx-warn: #d97706;
    --fx-warn-soft: #fef3e2;
    --fx-warn-ink: #92400e;
    --fx-bad: #e11d48;
    --fx-bad-soft: #ffe9ee;
    --fx-bad-ink: #9f1239;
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
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .65rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-temp { background: #f59e0b; border-color: #f59e0b; color: #1b1b3a; }
.fx .btn-temp:hover { background: #d97706; border-color: #d97706; color: #fff; }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }
.fx .btn-ghost-warn { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-warn-ink); }
.fx .btn-ghost-warn:hover { background: var(--fx-warn-soft); border-color: var(--fx-warn); color: var(--fx-warn-ink); }
.fx .btn-ghost-danger { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-bad-ink); }
.fx .btn-ghost-danger:hover { background: var(--fx-bad-soft); border-color: var(--fx-bad); color: var(--fx-bad-ink); }
.fx .btn-ghost-ok { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ok-ink); }
.fx .btn-ghost-ok:hover { background: var(--fx-ok-soft); border-color: var(--fx-ok); color: var(--fx-ok-ink); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 18px; box-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 8px 24px -14px rgba(27, 27, 58, .12);
    overflow: hidden;
}
.fx-toolbar { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); background: var(--fx-surface); }
.fx-card-b { padding: 1.15rem 1.25rem; }
.fx-card-f { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); }
.fx-hidden { display: none; }

.fx-alert {
    border-radius: 14px; padding: .85rem 1.1rem; margin-bottom: 1rem;
    border: 1px solid var(--fx-line); font-size: .875rem;
}
.fx-alert-success { background: var(--fx-ok-soft); border-color: var(--fx-ok); color: var(--fx-ok-ink); }
.fx-alert-danger { background: var(--fx-bad-soft); border-color: var(--fx-bad); color: var(--fx-bad-ink); }
.fx-temp-creds-card {
    background: linear-gradient(135deg, #f8f7fc 0%, #fef9ee 100%);
    border: 1px solid #f59e0b; border-radius: 16px;
    padding: 1rem 1.25rem; margin-bottom: 1.15rem;
}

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
.fx-col-id { width: 70px; }
.fx-col-act { width: 260px; }

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap; text-decoration: none;
}
.fx-pill-brand   { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }
.fx-pill-brand:hover { background: var(--fx-brand); color: #fff; }
.fx-pill-ok      { background: var(--fx-ok-soft); color: var(--fx-ok-ink); border-color: var(--fx-ok); }
.fx-pill-warn    { background: var(--fx-warn-soft); color: var(--fx-warn-ink); border-color: var(--fx-warn); }
.fx-pill-bad     { background: var(--fx-bad-soft); color: var(--fx-bad-ink); border-color: var(--fx-bad); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }
.fx-pill-neutral:hover { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }

.fx .pagination { margin: 0; gap: .3rem; }
.fx .page-link {
    border-radius: 8px; border: 1px solid var(--fx-line); color: var(--fx-ink);
    font-size: .82rem; font-weight: 600; padding: .35rem .7rem;
}
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx-modal-content { border-radius: 18px; border: 1px solid var(--fx-line); }
.fx-modal-footer {
    border-top: 1px solid var(--fx-line); background: var(--fx-surface-soft);
    padding: .75rem 1.25rem; border-radius: 0 0 16px 16px;
}
</style>

<div class="fx">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Users</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Manage user accounts, 24-hour temporary IDs, RBAC role assignments, passwords, and active status.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-user-shield" aria-hidden="true"></i> User Rights', ['/rights/assignment'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Roles', ['/rights/role'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-key" aria-hidden="true"></i> Permissions', ['/rights/permission'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-route" aria-hidden="true"></i> Routes', ['/rights/route'], ['class' => 'btn btn-ghost']) ?>
            <button type="button" class="btn btn-temp" data-bs-toggle="modal" data-bs-target="#quickTempUserModal">
                <i class="fa-solid fa-hourglass-half" aria-hidden="true"></i> Temp User (24h)
            </button>
            <?= Html::a('<i class="fa-solid fa-user-plus" aria-hidden="true"></i> Add User', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <?php if (is_array($tempBanner) && !empty($tempBanner['username'])): ?>
        <div class="fx-temp-creds-card alert alert-dismissible fade show" role="alert">
            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                <div>
                    <div class="fw-bold mb-1">
                        <i class="fa-solid fa-hourglass-half text-warning me-1" aria-hidden="true"></i>
                        Temporary User ID Ready (Disappears automatically on <?= Html::encode($tempBanner['expires_at']) ?>)
                    </div>
                    <div class="d-flex flex-wrap gap-3 align-items-center mt-2">
                        <span><strong>Username:</strong> <code class="fs-6 px-2 py-1 bg-white rounded border"><?= Html::encode($tempBanner['username']) ?></code></span>
                        <span><strong>Password:</strong> <code class="fs-6 px-2 py-1 bg-white rounded border"><?= Html::encode($tempBanner['password']) ?></code></span>
                        <span><strong>Role:</strong> <span class="fx-pill fx-pill-brand"><?= Html::encode($tempBanner['role']) ?></span></span>
                        <button type="button"
                                class="btn btn-sm btn-ghost"
                                id="btn-copy-temp-creds"
                                data-creds="<?= Html::encode('Username: ' . $tempBanner['username'] . "\nPassword: " . $tempBanner['password'] . "\nExpires: " . $tempBanner['expires_at']) ?>">
                            <i class="fa-regular fa-copy" aria-hidden="true"></i> Copy Credentials
                        </button>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <div id="page-ajax-flash" class="fx-alert fx-alert-success alert-dismissible fade show fx-hidden" role="alert">
        <span id="page-ajax-flash-message"></span>
        <button type="button" class="btn-close" aria-label="Close" onclick="this.parentElement.style.display='none'"></button>
    </div>

    <div class="fx-card">
        <div class="fx-toolbar">
            <?= Html::beginForm(['index'], 'get', ['class' => 'row g-2 align-items-end']) ?>
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <?= Html::activeTextInput($searchModel, 'q', [
                        'class' => 'form-control form-control-sm',
                        'placeholder' => 'User ID, username, or email...',
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <?= Html::activeDropDownList($searchModel, 'status', ['10' => 'Active', '9' => 'Inactive', '0' => 'Deleted'], [
                        'prompt' => 'All Statuses',
                        'class' => 'form-select form-select-sm',
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Account Type</label>
                    <?= Html::activeDropDownList($searchModel, 'account_type', ['permanent' => 'Permanent', 'temporary' => 'Temporary (24h)'], [
                        'prompt' => 'All Accounts',
                        'class' => 'form-select form-select-sm',
                    ]) ?>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <?= Html::submitButton('Filter', ['class' => 'btn btn-sm btn-primary flex-grow-1 justify-content-center']) ?>
                    <?= Html::a('Reset', ['index'], ['class' => 'btn btn-sm btn-ghost']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
        <div class="table-responsive">
            <table class="table fx-table">
                <thead>
                    <tr>
                        <th class="fx-col-id">ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status / Lifespan</th>
                        <th class="fx-col-act text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr id="user-row-<?= $user->id ?>">
                            <td class="text-muted fw-semibold font-monospace">#<?= $user->id ?></td>
                            <td>
                                <span class="fw-semibold user-username-text" id="user-name-<?= $user->id ?>">
                                    <?= Html::encode($user->username) ?>
                                </span>
                            </td>
                            <td id="user-email-<?= $user->id ?>"><?= Html::encode($user->email ?: '-') ?></td>
                            <td>
                                <?php
                                $userRole = \app\modules\users\controllers\UserController::getUserRole($user->id);
                                $isAssigned = ($userRole !== 'Not Assigned');
                                $assignmentUrl = Url::to(['/rights/assignment/view', 'id' => $user->id]);
                                ?>
                                <a href="<?= $assignmentUrl ?>"
                                   class="fx-pill <?= $isAssigned ? 'fx-pill-brand' : 'fx-pill-neutral' ?>"
                                   data-bs-toggle="tooltip"
                                   title="<?= $isAssigned ? 'Role: ' . Html::encode($userRole) . ' - Click to manage rights' : 'Click to assign role & rights' ?>">
                                    <i class="fa-solid <?= $isAssigned ? 'fa-shield-halved' : 'fa-circle-plus' ?>" aria-hidden="true"></i>
                                    <?= Html::encode($userRole) ?>
                                </a>
                            </td>
                            <td>
                                <div class="d-inline-flex flex-wrap gap-1 align-items-center">
                                    <?php if ((int)$user->status === 10): ?>
                                        <span class="fx-pill fx-pill-ok">
                                            <i class="fa-solid fa-circle-check" aria-hidden="true"></i> Active
                                        </span>
                                    <?php else: ?>
                                        <span class="fx-pill fx-pill-bad">
                                            <i class="fa-solid fa-circle-xmark" aria-hidden="true"></i> Inactive
                                        </span>
                                    <?php endif; ?>

                                    <?php if ($user->isTemporary()): ?>
                                        <span class="fx-pill fx-pill-warn"
                                              data-bs-toggle="tooltip"
                                              title="Auto-disappears on <?= $user->expires_at ? Html::encode(Yii::$app->formatter->asDatetime((int) $user->expires_at)) : 'expiry' ?>">
                                            <i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>
                                            <?= Html::encode($user->getFormattedRemainingTime() ?: 'Temporary') ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 flex-wrap justify-content-end">
                                    <button type="button"
                                            class="btn btn-sm btn-ghost btn-open-edit-modal"
                                            data-id="<?= $user->id ?>"
                                            data-username="<?= Html::encode($user->username) ?>"
                                            data-email="<?= Html::encode($user->email ?: '') ?>"
                                            title="Edit Username & Email"
                                            data-bs-toggle="tooltip"
                                            aria-label="Edit Username & Email">
                                        <i class="fa-solid fa-user-pen" aria-hidden="true"></i>
                                    </button>
                                    <?= Html::a('<i class="fa-solid fa-sliders" aria-hidden="true"></i>', ['/rights/assignment/view', 'id' => $user->id], [
                                        'class' => 'btn btn-sm btn-ghost',
                                        'title' => 'Manage Rights & Permissions',
                                        'data-bs-toggle' => 'tooltip',
                                        'aria-label' => 'Manage Rights & Permissions',
                                    ]) ?>
                                    <?= Html::a('<i class="fa-solid fa-key" aria-hidden="true"></i>', ['reset-password', 'id' => $user->id], [
                                        'class' => 'btn btn-sm btn-ghost-warn',
                                        'title' => 'Reset Password',
                                        'data-bs-toggle' => 'tooltip',
                                        'aria-label' => 'Reset Password',
                                    ]) ?>
                                    <?php if ((int)$user->status === 10): ?>
                                        <?= Html::a('<i class="fa-solid fa-user-xmark" aria-hidden="true"></i>', ['toggle-status', 'id' => $user->id], [
                                            'class' => 'btn btn-sm btn-ghost-danger',
                                            'title' => 'Deactivate User',
                                            'data-bs-toggle' => 'tooltip',
                                            'aria-label' => 'Deactivate User',
                                        ]) ?>
                                    <?php else: ?>
                                        <?= Html::a('<i class="fa-solid fa-user-check" aria-hidden="true"></i>', ['toggle-status', 'id' => $user->id], [
                                            'class' => 'btn btn-sm btn-ghost-ok',
                                            'title' => 'Activate User',
                                            'data-bs-toggle' => 'tooltip',
                                            'aria-label' => 'Activate User',
                                        ]) ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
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

<!-- Quick Create 24-Hour Temporary User Modal -->
<div class="modal fade" id="quickTempUserModal" tabindex="-1" aria-labelledby="quickTempUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content fx-modal-content shadow">
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title fw-bold" id="quickTempUserModalLabel">
                    <i class="fa-solid fa-hourglass-half text-warning me-2" aria-hidden="true"></i>Create 24-Hour Temporary User
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?= Html::beginForm(['create-temp'], 'post', ['autocomplete' => 'off']) ?>
                <div class="modal-body p-4">
                    <p class="small text-muted mb-3">
                        This user ID can log in immediately and will automatically expire and disappear once its timer reaches zero.
                    </p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="temp-modal-username" class="form-label">Temp User ID <span class="text-danger">*</span></label>
                            <?= Html::activeTextInput($quickTempModel, 'username', [
                                'class' => 'form-control',
                                'id' => 'temp-modal-username',
                                'required' => true,
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <label for="temp-modal-password" class="form-label">Password <span class="text-danger">*</span></label>
                            <?= Html::activeTextInput($quickTempModel, 'password', [
                                'class' => 'form-control',
                                'id' => 'temp-modal-password',
                                'required' => true,
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <label for="temp-modal-role" class="form-label">Role <span class="text-danger">*</span></label>
                            <?= Html::activeDropDownList($quickTempModel, 'role', $roleOptions, [
                                'class' => 'form-select',
                                'id' => 'temp-modal-role',
                                'required' => true,
                            ]) ?>
                        </div>
                        <div class="col-md-6">
                            <label for="temp-modal-hours" class="form-label">Disappears After</label>
                            <?= Html::activeDropDownList($quickTempModel, 'expiry_hours', $durationOptions, [
                                'class' => 'form-select',
                                'id' => 'temp-modal-hours',
                            ]) ?>
                        </div>
                        <div class="col-12">
                            <label for="temp-modal-email" class="form-label">Email (Optional)</label>
                            <?= Html::activeInput('email', $quickTempModel, 'email', [
                                'class' => 'form-control',
                                'id' => 'temp-modal-email',
                                'placeholder' => 'Leave blank if not sending email',
                            ]) ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer fx-modal-footer d-flex justify-content-between">
                    <?= Html::a('Full Create Form', ['create', 'temp' => 1], ['class' => 'btn btn-link text-decoration-none p-0 small text-muted']) ?>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm px-3">
                            <i class="fa-solid fa-check me-1" aria-hidden="true"></i> Create Temp User
                        </button>
                    </div>
                </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>

<!-- Edit Username Modal -->
<div class="modal fade" id="editUsernameModal" tabindex="-1" aria-labelledby="editUsernameModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content fx-modal-content shadow">
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title fw-bold" id="editUsernameModalLabel">
                    <i class="fa-solid fa-user-pen me-2" aria-hidden="true"></i>Edit Username
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="edit-username-modal-form" autocomplete="off">
                <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
                <input type="hidden" id="modal-user-id" name="id" value="">

                <div class="modal-body p-4">
                    <div id="modal-global-alert" class="fx-alert fx-alert-danger py-2 small fx-hidden"></div>

                    <div class="mb-3">
                        <label for="modal-username-input" class="form-label">
                            Username <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" id="modal-username-input" name="UserUpdateForm[username]" required>
                        <div id="modal-username-error" class="text-danger small mt-1 fw-semibold fx-hidden"></div>
                        <div id="modal-username-hint" class="text-muted small mt-1">Username must be unique across all system users.</div>
                    </div>

                    <div class="mb-2">
                        <label for="modal-email-input" class="form-label">Email</label>
                        <input type="email" class="form-control" id="modal-email-input" name="UserUpdateForm[email]">
                    </div>
                </div>
                <div class="modal-footer fx-modal-footer d-flex justify-content-between">
                    <a id="modal-full-edit-link" href="#" class="btn btn-link text-decoration-none p-0 small text-muted">
                        <i class="fa-solid fa-arrow-up-right-from-square me-1" aria-hidden="true"></i> Full Edit Page
                    </a>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm px-3" id="modal-save-btn">
                            <i class="fa-solid fa-check me-1" aria-hidden="true"></i> Save Changes
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const copyBtn = document.getElementById('btn-copy-temp-creds');
    if (copyBtn && navigator.clipboard) {
        copyBtn.addEventListener('click', function () {
            const creds = this.getAttribute('data-creds') || '';
            navigator.clipboard.writeText(creds).then(() => {
                const orig = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="fa-solid fa-check"></i> Copied';
                setTimeout(() => { copyBtn.innerHTML = orig; }, 1800);
            });
        });
    }

    const modalEl = document.getElementById('editUsernameModal');
    if (!modalEl) return;

    const modal = new bootstrap.Modal(modalEl);
    const form = document.getElementById('edit-username-modal-form');
    const userIdInput = document.getElementById('modal-user-id');
    const usernameInput = document.getElementById('modal-username-input');
    const emailInput = document.getElementById('modal-email-input');
    const usernameError = document.getElementById('modal-username-error');
    const globalAlert = document.getElementById('modal-global-alert');
    const saveBtn = document.getElementById('modal-save-btn');
    const fullEditLink = document.getElementById('modal-full-edit-link');
    const pageFlash = document.getElementById('page-ajax-flash');
    const pageFlashMsg = document.getElementById('page-ajax-flash-message');

    const checkUrl = '<?= Url::to(['check-username']) ?>';
    const updateBaseUrl = '<?= Url::to(['update']) ?>';

    let originalUsername = '';
    let debounceTimer = null;

    // Open modal when edit button or pencil is clicked
    document.querySelectorAll('.btn-open-edit-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const username = this.getAttribute('data-username') || '';
            const email = this.getAttribute('data-email') || '';

            originalUsername = username;
            userIdInput.value = id;
            usernameInput.value = username;
            emailInput.value = email;

            usernameError.style.display = 'none';
            usernameError.textContent = '';
            usernameInput.classList.remove('is-invalid', 'is-valid');
            globalAlert.style.display = 'none';
            saveBtn.disabled = false;

            fullEditLink.href = `${updateBaseUrl}?id=${encodeURIComponent(id)}`;

            modal.show();
            setTimeout(() => usernameInput.focus(), 300);
        });
    });

    // Real-time live check for uniqueness with debounce
    usernameInput.addEventListener('input', function () {
        const val = this.value.trim();
        const currentId = userIdInput.value;
        clearTimeout(debounceTimer);

        if (val === '') {
            usernameInput.classList.add('is-invalid');
            usernameInput.classList.remove('is-valid');
            usernameError.style.display = 'block';
            usernameError.textContent = 'Username cannot be blank.';
            saveBtn.disabled = true;
            return;
        }

        if (val.toLowerCase() === originalUsername.toLowerCase()) {
            usernameInput.classList.remove('is-invalid', 'is-valid');
            usernameError.style.display = 'none';
            usernameError.textContent = '';
            saveBtn.disabled = false;
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(`${checkUrl}?username=${encodeURIComponent(val)}&id=${encodeURIComponent(currentId)}`)
                .then(r => r.json())
                .then(res => {
                    if (!res.available) {
                        usernameInput.classList.add('is-invalid');
                        usernameInput.classList.remove('is-valid');
                        usernameError.style.display = 'block';
                        usernameError.textContent = res.message || 'Username is already taken.';
                        saveBtn.disabled = true;
                    } else {
                        usernameInput.classList.remove('is-invalid');
                        usernameInput.classList.add('is-valid');
                        usernameError.style.display = 'none';
                        usernameError.textContent = '';
                        saveBtn.disabled = false;
                    }
                })
                .catch(() => {
                    usernameError.style.display = 'none';
                    saveBtn.disabled = false;
                });
        }, 250);
    });

    // Handle form submit via AJAX
    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const currentId = userIdInput.value;
        const newUsername = usernameInput.value.trim();

        if (newUsername === '') {
            usernameError.style.display = 'block';
            usernameError.textContent = 'Username cannot be blank.';
            return;
        }

        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Saving...';

        const formData = new FormData(form);

        fetch(`${updateBaseUrl}?id=${encodeURIComponent(currentId)}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
        .then(r => r.json())
        .then(res => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="fa-solid fa-check me-1"></i> Save Changes';

            if (res.success) {
                const nameEl = document.getElementById(`user-name-${currentId}`);
                if (nameEl) nameEl.textContent = res.user.username;

                const emailEl = document.getElementById(`user-email-${currentId}`);
                if (emailEl) emailEl.textContent = res.user.email || '-';

                document.querySelectorAll(`.btn-open-edit-modal[data-id="${currentId}"]`).forEach(b => {
                    b.setAttribute('data-username', res.user.username);
                    b.setAttribute('data-email', res.user.email || '');
                });

                const row = document.getElementById(`user-row-${currentId}`);
                if (row) {
                    row.classList.add('table-success');
                    setTimeout(() => row.classList.remove('table-success'), 2000);
                }

                modal.hide();

                pageFlashMsg.textContent = `Username updated successfully to "${res.user.username}".`;
                pageFlash.style.display = 'block';
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } else {
                if (res.errors && res.errors.username) {
                    usernameInput.classList.add('is-invalid');
                    usernameError.style.display = 'block';
                    usernameError.textContent = res.errors.username[0] || 'Username is already taken.';
                } else {
                    globalAlert.textContent = res.message || 'Failed to update user.';
                    globalAlert.style.display = 'block';
                }
            }
        })
        .catch(() => {
            saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="fa-solid fa-check me-1"></i> Save Changes';
            globalAlert.textContent = 'An error occurred while saving. Please try again.';
            globalAlert.style.display = 'block';
        });
    });
});
</script>
