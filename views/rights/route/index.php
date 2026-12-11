<?php

use mdm\admin\AnimateAsset;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\YiiAsset;

/* @var $this yii\web\View */
/* @var $routes [] */

$this->title = 'System Routes Management';
$this->params['breadcrumbs'][] = ['label' => 'Users & Access', 'url' => ['/users/user/index']];
$this->params['breadcrumbs'][] = 'Routes';

AnimateAsset::register($this);
YiiAsset::register($this);

$opts = Json::htmlEncode([
    'routes' => $routes,
]);
$this->registerJs("var _opts = {$opts};");
$this->registerJs($this->render('_script.js'));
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
    --fx-bad: #e11d48;
    --fx-bad-soft: #ffe9ee;
    --fx-bad-ink: #9f1239;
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
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .68rem; }
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }
.fx .btn-ghost-danger { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-bad-ink); }
.fx .btn-ghost-danger:hover { background: var(--fx-bad-soft); border-color: var(--fx-bad); color: var(--fx-bad-ink); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 16px; box-shadow: var(--fx-shadow); padding: 1.25rem;
}
.fx-box {
    background: var(--fx-surface-soft); border: 1px solid var(--fx-line);
    border-radius: 14px; padding: 1rem; height: 100%;
}
.fx-lbl-cap {
    font-size: .74rem; font-weight: 700; text-transform: uppercase;
    letter-spacing: .05em; color: var(--fx-ink); margin-bottom: .5rem; display: block;
}
.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-brand { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }
.fx-pill-ok    { background: var(--fx-ok-soft); color: var(--fx-ok-ink); border-color: var(--fx-ok); }
.fx .list { height: 400px; font-size: 13px; border-radius: 10px; border: 1px solid var(--fx-line); }
.fx .list-assigned { color: var(--fx-brand); }
.fx .spinner-icon { display: none; }
</style>

<div class="fx user-rights-route-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Rights &amp; RBAC</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Discover controller routes and register them as assignable RBAC permissions</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-user-shield" aria-hidden="true"></i> Assignments', ['/rights/assignment'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Roles', ['/rights/role'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-key" aria-hidden="true"></i> Permissions', ['/rights/permission'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <!-- Quick Add Route Card -->
    <div class="fx-card mb-4">
        <label class="fx-lbl-cap">
            <i class="fa-solid fa-plus-circle me-1" aria-hidden="true"></i> Manually Register Custom Route / Wildcard
        </label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="fa-solid fa-link" aria-hidden="true"></i>
            </span>
            <input id="inp-route" type="text" class="form-control border-start-0 font-monospace" placeholder="e.g. /sales/lead/export or /finance/*">
            <button class="btn btn-primary px-4" id="btn-new" data-action="<?= Url::to(['create']) ?>">
                <span class="btn-text"><i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Add Route</span>
                <i class="fa-solid fa-spinner fa-spin ms-1 spinner-icon" aria-hidden="true"></i>
            </button>
        </div>
        <small class="text-muted mt-2 d-block">
            Tip: You can use wildcards like <code>/sales/*</code>, <code>/finance/record/*</code>, or <code>/*</code> to grant entire sections at once.
        </small>
    </div>

    <!-- Dual Listbox Card -->
    <div class="fx-card">
        <div class="row g-4 align-items-center">
            <!-- Available Column -->
            <div class="col-lg-5">
                <div class="fx-box">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold mb-0">
                            <i class="fa-solid fa-compass me-1" aria-hidden="true"></i> Discovered System Routes
                        </label>
                        <button type="button" class="btn btn-sm btn-ghost" id="btn-refresh" data-action="<?= Url::to(['refresh']) ?>" title="Re-scan system controllers">
                            <i class="fa-solid fa-arrows-rotate refresh-icon" aria-hidden="true"></i> Refresh Scan
                        </button>
                    </div>

                    <div class="input-group input-group-sm mb-3">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        </span>
                        <input class="form-control border-start-0 search" data-target="available" placeholder="Search discovered routes...">
                    </div>

                    <select multiple size="18" class="form-select list font-monospace" data-target="available">
                    </select>
                    <div class="d-flex justify-content-between align-items-center mt-2 text-muted small">
                        <span><i class="fa-solid fa-info-circle me-1" aria-hidden="true"></i>Routes found in code</span>
                        <span id="available-count" class="fx-pill fx-pill-brand">0 items</span>
                    </div>
                </div>
            </div>

            <!-- Transfer Buttons Column -->
            <div class="col-lg-2 text-center d-flex flex-column align-items-center justify-content-center gap-3">
                <button type="button"
                        class="btn btn-primary btn-assign w-100 justify-content-center"
                        data-action="<?= Url::to(['assign']) ?>"
                        data-target="available"
                        title="Register selected route(s) in auth_item">
                    <span class="btn-text">Register <i class="fa-solid fa-angles-right ms-1" aria-hidden="true"></i></span>
                    <i class="fa-solid fa-spinner fa-spin ms-1 spinner-icon" aria-hidden="true"></i>
                </button>

                <button type="button"
                        class="btn btn-ghost-danger btn-assign w-100 justify-content-center"
                        data-action="<?= Url::to(['remove']) ?>"
                        data-target="assigned"
                        title="Unregister selected route(s)">
                    <span class="btn-text"><i class="fa-solid fa-angles-left me-1" aria-hidden="true"></i> Unregister</span>
                    <i class="fa-solid fa-spinner fa-spin ms-1 spinner-icon" aria-hidden="true"></i>
                </button>

                <div class="text-muted small mt-2 px-2 text-center">
                    Registered routes can be directly assigned to users or bundled into roles.
                </div>
            </div>

            <!-- Registered Column -->
            <div class="col-lg-5">
                <div class="fx-box">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold mb-0">
                            <i class="fa-solid fa-circle-check me-1" aria-hidden="true"></i> Registered Active Routes
                        </label>
                        <span id="assigned-count" class="fx-pill fx-pill-ok">0 items</span>
                    </div>

                    <div class="input-group input-group-sm mb-3">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        </span>
                        <input class="form-control border-start-0 search" data-target="assigned" placeholder="Search registered routes...">
                    </div>

                    <select multiple size="18" class="form-select list list-assigned font-monospace" data-target="assigned">
                    </select>
                    <div class="d-flex justify-content-between align-items-center mt-2 text-muted small">
                        <span><i class="fa-solid fa-check-double me-1" aria-hidden="true"></i>Ready for assignment</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
