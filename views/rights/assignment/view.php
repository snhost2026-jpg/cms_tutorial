<?php

use mdm\admin\AnimateAsset;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\YiiAsset;

/* @var $this yii\web\View */
/* @var $model mdm\admin\models\Assignment */
/* @var $fullnameField string */

$userName = $model->{$usernameField};
if (!empty($fullnameField)) {
    $userName .= ' (' . ArrayHelper::getValue($model, $fullnameField) . ')';
}
$encodedUserName = Html::encode($userName);

$this->title = 'User Rights: ' . $encodedUserName;
$this->params['breadcrumbs'][] = ['label' => 'Users & Access', 'url' => ['/users/user/index']];
$this->params['breadcrumbs'][] = ['label' => 'Assignments', 'url' => ['index']];
$this->params['breadcrumbs'][] = $encodedUserName;

AnimateAsset::register($this);
YiiAsset::register($this);

$itemsData = $model->getItems();
$opts = Json::htmlEncode([
    'items' => $itemsData,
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
.fx .btn-ghost-danger { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-bad-ink); }
.fx .btn-ghost-danger:hover { background: var(--fx-bad-soft); border-color: var(--fx-bad); color: var(--fx-bad-ink); }

.fx-av-lg {
    width: 38px; height: 38px; border-radius: 999px; flex: 0 0 auto;
    background: var(--fx-brand); color: #fff; font-weight: 700; font-size: 1rem;
    display: inline-flex; align-items: center; justify-content: center;
}
.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-brand   { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }
.fx-pill-ok      { background: var(--fx-ok-soft); color: var(--fx-ok-ink); border-color: var(--fx-ok); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 18px; box-shadow: var(--fx-shadow); padding: 1.25rem;
}
.fx-box {
    background: var(--fx-surface-soft); border: 1px solid var(--fx-line);
    border-radius: 14px; padding: 1rem; height: 100%;
}
.fx-info-banner {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 14px; padding: 1rem 1.25rem; margin-bottom: 1.25rem;
    display: flex; align-items: flex-start; gap: .85rem;
}
.fx .list { height: 380px; font-size: 13px; border-radius: 12px; border: 1px solid var(--fx-line); }
.fx .spinner-icon { display: none; }
</style>

<div class="fx user-assignment-view">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Rights &amp; RBAC</div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="fx-av-lg" aria-hidden="true">
                    <?= strtoupper(substr((string)$userName, 0, 1) ?: 'U') ?>
                </span>
                <h1 class="fx-title"><?= $encodedUserName ?></h1>
                <span class="fx-pill fx-pill-neutral">User #<?= (int)$model->id ?></span>
            </div>
            <p class="fx-sub">Assign system roles, module permissions, or specific page routes directly to this user</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Assignments', ['index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-users" aria-hidden="true"></i> User List', ['/users/user/index'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <div class="fx-info-banner">
        <i class="fa-solid fa-circle-info fs-5 mt-1" style="color:var(--fx-brand)" aria-hidden="true"></i>
        <div class="small text-muted flex-grow-1">
            <strong class="text-dark">How user rights work:</strong>
            <div class="mt-1">
                &bull; <b>Roles</b>: Bundles of permissions (e.g. <code>admin</code>, <code>employee</code>, <code>accountant</code>).<br>
                &bull; <b>Permissions</b>: High-level capabilities (e.g. <code>manageSales</code>, <code>createLead</code>).<br>
                &bull; <b>Specific Routes</b>: Direct URLs (e.g. <code>/sales/lead/create</code>, <code>/finance/*</code>, <code>/joining/admin/*</code>). Assigning a route grants access to that specific page or section directly.
            </div>
        </div>
    </div>

    <div class="fx-card">
        <div class="row g-4 align-items-center">
            <!-- Available Column -->
            <div class="col-lg-5">
                <div class="fx-box">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold mb-0">
                            <i class="fa-solid fa-boxes-stacked me-1" aria-hidden="true"></i> Available Rights &amp; Routes
                        </label>
                        <span class="fx-pill fx-pill-brand" id="available-count">0 items</span>
                    </div>

                    <div class="btn-group btn-group-sm w-100 mb-2" role="group" aria-label="Available filter">
                        <input type="radio" class="btn-check filter-type" name="filter-available" id="av-all" value="" checked data-target="available">
                        <label class="btn btn-outline-secondary" for="av-all">All</label>

                        <input type="radio" class="btn-check filter-type" name="filter-available" id="av-role" value="role" data-target="available">
                        <label class="btn btn-outline-secondary" for="av-role">Roles</label>

                        <input type="radio" class="btn-check filter-type" name="filter-available" id="av-perm" value="permission" data-target="available">
                        <label class="btn btn-outline-secondary" for="av-perm">Permissions</label>

                        <input type="radio" class="btn-check filter-type" name="filter-available" id="av-route" value="route" data-target="available">
                        <label class="btn btn-outline-secondary" for="av-route">Routes (/)</label>
                    </div>

                    <div class="input-group input-group-sm mb-3">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        </span>
                        <input class="form-control border-start-0 search" data-target="available" placeholder="Search available items or routes (e.g. /sales)...">
                    </div>

                    <select multiple size="18" class="form-select list font-monospace" data-target="available">
                    </select>
                    <small class="text-muted mt-2 d-block"><i class="fa-solid fa-keyboard me-1" aria-hidden="true"></i>Hold <b>Ctrl</b> (Windows) or <b>Cmd</b> (Mac) to select multiple items.</small>
                </div>
            </div>

            <!-- Transfer Buttons Column -->
            <div class="col-lg-2 text-center d-flex flex-column align-items-center justify-content-center gap-3">
                <button type="button"
                        class="btn btn-primary btn-assign w-100 justify-content-center"
                        data-action="<?= Url::to(['assign', 'id' => (string)$model->id]) ?>"
                        data-target="available"
                        title="Assign selected item(s) to this user">
                    <span class="btn-text">Assign <i class="fa-solid fa-angles-right ms-1" aria-hidden="true"></i></span>
                    <i class="fa-solid fa-spinner fa-spin ms-1 spinner-icon" aria-hidden="true"></i>
                </button>

                <button type="button"
                        class="btn btn-ghost-danger btn-assign w-100 justify-content-center"
                        data-action="<?= Url::to(['revoke', 'id' => (string)$model->id]) ?>"
                        data-target="assigned"
                        title="Remove selected item(s) from this user">
                    <span class="btn-text"><i class="fa-solid fa-angles-left me-1" aria-hidden="true"></i> Remove</span>
                    <i class="fa-solid fa-spinner fa-spin ms-1 spinner-icon" aria-hidden="true"></i>
                </button>

                <div class="text-muted small mt-2 px-2 text-center">
                    Select one or more items and click <b>Assign</b> or <b>Remove</b>.
                </div>
            </div>

            <!-- Assigned Column -->
            <div class="col-lg-5">
                <div class="fx-box">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label fw-bold mb-0">
                            <i class="fa-solid fa-shield-halved me-1" aria-hidden="true"></i> Assigned to This User
                        </label>
                        <span class="fx-pill fx-pill-ok" id="assigned-count">0 items</span>
                    </div>

                    <div class="btn-group btn-group-sm w-100 mb-2" role="group" aria-label="Assigned filter">
                        <input type="radio" class="btn-check filter-type" name="filter-assigned" id="as-all" value="" checked data-target="assigned">
                        <label class="btn btn-outline-secondary" for="as-all">All</label>

                        <input type="radio" class="btn-check filter-type" name="filter-assigned" id="as-role" value="role" data-target="assigned">
                        <label class="btn btn-outline-secondary" for="as-role">Roles</label>

                        <input type="radio" class="btn-check filter-type" name="filter-assigned" id="as-perm" value="permission" data-target="assigned">
                        <label class="btn btn-outline-secondary" for="as-perm">Permissions</label>

                        <input type="radio" class="btn-check filter-type" name="filter-assigned" id="as-route" value="route" data-target="assigned">
                        <label class="btn btn-outline-secondary" for="as-route">Routes (/)</label>
                    </div>

                    <div class="input-group input-group-sm mb-3">
                        <span class="input-group-text bg-white border-end-0 text-muted">
                            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        </span>
                        <input class="form-control border-start-0 search" data-target="assigned" placeholder="Search assigned items or routes...">
                    </div>

                    <select multiple size="18" class="form-select list font-monospace" data-target="assigned">
                    </select>
                    <small class="text-muted mt-2 d-block"><i class="fa-solid fa-check-double me-1" aria-hidden="true"></i>These permissions and routes are currently active for this user.</small>
                </div>
            </div>
        </div>
    </div>
</div>
