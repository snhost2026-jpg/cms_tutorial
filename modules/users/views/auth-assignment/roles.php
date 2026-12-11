<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $roles array */

$this->title = 'Role Access & Permissions';
$this->params['breadcrumbs'][] = ['label' => 'Auth Assignments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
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
    --fx-info: #0284c7;
    --fx-info-soft: #e6f4fb;
    --fx-info-ink: #075985;
    --fx-neutral-soft: #f3f2f8;
    --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx-head {
    display: flex; align-items: flex-end; justify-content: space-between;
    gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem;
}
.fx-eyebrow {
    font-size: .72rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .08em; color: var(--fx-brand); margin-bottom: .25rem;
}
.fx-title { font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; margin: 0; line-height: 1.2; color: var(--fx-ink); }
.fx-sub { font-size: .9rem; color: var(--fx-muted); margin: .25rem 0 0; }
.fx-actions { display: flex; gap: .5rem; flex-wrap: wrap; }

.fx .btn {
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .68rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }

.fx-tabs {
    display: flex; gap: .25rem; border-bottom: 1px solid var(--fx-line);
    margin-bottom: 1.25rem; overflow-x: auto;
}
.fx-tab {
    padding: .6rem .95rem; font-size: .85rem; font-weight: 600;
    color: var(--fx-muted); text-decoration: none; border-bottom: 2px solid transparent;
    white-space: nowrap; display: inline-flex; align-items: center; gap: .4rem;
}
.fx-tab:hover { color: var(--fx-ink); }
.fx-tab.active { color: var(--fx-brand); border-bottom-color: var(--fx-brand); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 16px; box-shadow: var(--fx-shadow); overflow: hidden;
}
.fx-card-h {
    display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); flex-wrap: wrap;
}
.fx-card-t { font-size: .95rem; font-weight: 700; margin: 0; color: var(--fx-ink); }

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
.fx-col-idx { width: 50px; color: var(--fx-muted); }
.fx-col-role { width: 220px; }
.fx-col-users { width: 140px; }
.fx-col-act { width: 130px; }
.fx-routes-hint { font-size: .74rem; color: var(--fx-muted); }

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-brand   { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }
.fx-pill-ok      { background: var(--fx-ok-soft); color: var(--fx-ok-ink); border-color: var(--fx-ok); }
.fx-pill-info    { background: var(--fx-info-soft); color: var(--fx-info-ink); border-color: var(--fx-info); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }

.fx-modal-content { border-radius: 16px; border: 1px solid var(--fx-line); }
.fx-modal-footer {
    border-top: 1px solid var(--fx-line); background: var(--fx-surface-soft);
    padding: .75rem 1.25rem; border-radius: 0 0 16px 16px;
}
</style>

<div class="fx auth-assignment-roles">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Users &amp; RBAC</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Manage specific page routes, controller actions, and permissions granted to each system role.</p>
        </div>
        <div class="fx-actions">
            <?= Html::beginForm(['sync-routes'], 'post', ['class' => 'd-inline']) ?>
            <?= Html::submitButton('<i class="fa-solid fa-arrows-rotate" aria-hidden="true"></i> Sync Page Routes', [
                'class' => 'btn btn-ghost btn-sm',
                'title' => 'Populate standard CRM routes into auth_item table',
                'data-bs-toggle' => 'tooltip',
            ]) ?>
            <?= Html::endForm() ?>

            <?= Html::a('<i class="fa-solid fa-users" aria-hidden="true"></i> User Management', ['/users/user/index'], ['class' => 'btn btn-ghost btn-sm']) ?>

            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                <i class="fa-solid fa-plus" aria-hidden="true"></i> Create Role
            </button>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <nav class="fx-tabs" aria-label="RBAC sections">
        <a class="fx-tab" href="<?= Url::to(['index']) ?>">
            <i class="fa-solid fa-users" aria-hidden="true"></i> User Assignments
        </a>
        <a class="fx-tab active" aria-current="page" href="<?= Url::to(['roles']) ?>">
            <i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Role Access &amp; Permissions
        </a>
    </nav>

    <div class="fx-card">
        <div class="fx-card-h">
            <span class="fx-card-t">
                <i class="fa-solid fa-layer-group me-2 text-muted" aria-hidden="true"></i>Defined System Roles (<?= count($roles) ?>)
            </span>
            <span class="text-muted small">
                Click <strong>Access</strong> to configure specific page access and permissions for any role using the dual-listbox manager.
            </span>
        </div>
        <div class="table-responsive">
            <table class="table fx-table">
                <thead>
                    <tr>
                        <th class="fx-col-idx">#</th>
                        <th class="fx-col-role">Role Name</th>
                        <th>Description</th>
                        <th class="fx-col-users text-center">Assigned Users</th>
                        <th>Granted Page Routes &amp; Permissions</th>
                        <th class="fx-col-act text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($roles as $roleName => $r): ?>
                        <tr>
                            <td class="fx-col-idx fw-semibold"><?= $i++ ?></td>
                            <td>
                                <span class="fx-pill fx-pill-brand font-monospace">
                                    <i class="fa-solid fa-shield-halved" aria-hidden="true"></i><?= Html::encode($r['name']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="small">
                                    <?= Html::encode($r['description'] ?: 'Standard system role.') ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="fx-pill fx-pill-neutral">
                                    <i class="fa-solid fa-user" aria-hidden="true"></i><?= (int)$r['userCount'] ?> user<?= (int)$r['userCount'] === 1 ? '' : 's' ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="fx-pill fx-pill-ok">
                                        <?= (int)$r['routeCount'] ?> page route<?= (int)$r['routeCount'] === 1 ? '' : 's' ?>
                                    </span>
                                    <?php if ((int)$r['permCount'] > 0): ?>
                                        <span class="fx-pill fx-pill-info">
                                            <?= (int)$r['permCount'] ?> permission<?= (int)$r['permCount'] === 1 ? '' : 's' ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if (!empty($r['sampleRoutes'])): ?>
                                        <span class="fx-routes-hint">
                                            (<?= implode(', ', array_map(function($route) { return Html::encode($route); }, $r['sampleRoutes'])) ?><?= (int)$r['routeCount'] > count($r['sampleRoutes']) ? '…' : '' ?>)
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-end">
                                <a href="<?= Url::to(['role', 'name' => $r['name']]) ?>"
                                   class="btn btn-sm btn-ghost"
                                   title="Manage Page Access for <?= Html::encode($r['name']) ?>"
                                   data-bs-toggle="tooltip">
                                    <i class="fa-solid fa-sliders" aria-hidden="true"></i> Access
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Create New Role -->
<div class="modal fade" id="createRoleModal" tabindex="-1" aria-labelledby="createRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content fx-modal-content shadow">
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title fw-bold" id="createRoleModalLabel">
                    <i class="fa-solid fa-shield-halved me-2" aria-hidden="true"></i>Create New System Role
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?= Html::beginForm(['create-role'], 'post', ['autocomplete' => 'off']) ?>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label for="role-name-input" class="form-label fw-semibold">Role Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="role-name-input" name="name" placeholder="e.g. accountant, sales_executive" required>
                    <div class="text-muted small mt-1">Unique identifier for the role (lowercase, letters and hyphens/underscores).</div>
                </div>
                <div class="mb-2">
                    <label for="role-desc-input" class="form-label fw-semibold">Description</label>
                    <textarea class="form-control" id="role-desc-input" name="description" rows="2" placeholder="Brief summary of duties and responsibilities..."></textarea>
                </div>
            </div>
            <div class="modal-footer fx-modal-footer d-flex justify-content-end gap-2">
                <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-plus" aria-hidden="true"></i> Create Role
                </button>
            </div>
            <?= Html::endForm() ?>
        </div>
    </div>
</div>
