<?php

use mdm\admin\AnimateAsset;
use mdm\admin\components\ItemController;
use mdm\admin\models\AuthItem;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;
use yii\web\YiiAsset;

/* @var $this View */
/* @var $model AuthItem */
/* @var $context ItemController */

$context = $this->context;
$labels = $context->labels();
$isRole = ($labels['Item'] === 'Role');

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Users & Access', 'url' => ['/users/user/index']];
$this->params['breadcrumbs'][] = ['label' => $labels['Items'], 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

AnimateAsset::register($this);
YiiAsset::register($this);

$opts = Json::htmlEncode([
    'items' => $model->getItems(),
    'users' => $model->getUsers(),
    'getUserUrl' => Url::to(['get-users', 'id' => $model->name])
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
    --fx-info: #0284c7;
    --fx-info-soft: #e6f4fb;
    --fx-info-ink: #075985;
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
    border-radius: 10px; font-weight: 600; font-size: .875rem;
    padding: .52rem .95rem; display: inline-flex; align-items: center; gap: .45rem;
}
.fx .btn-primary { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .btn-primary:hover { background: var(--fx-brand-dark); border-color: var(--fx-brand-dark); }
.fx .btn-ghost { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-ink); }
.fx .btn-ghost:hover { background: var(--fx-brand-soft); border-color: var(--fx-brand-line); color: var(--fx-brand); }
.fx .btn-ghost-danger { background: var(--fx-surface); border: 1px solid var(--fx-line); color: var(--fx-bad-ink); }
.fx .btn-ghost-danger:hover { background: var(--fx-bad-soft); border-color: var(--fx-bad); color: var(--fx-bad-ink); }

.fx-av-lg {
    width: 38px; height: 38px; border-radius: 999px; flex: 0 0 auto;
    font-weight: 700; font-size: 1rem; display: inline-flex; align-items: center; justify-content: center;
}
.fx-av-lg.is-role { background: var(--fx-brand); color: #fff; }
.fx-av-lg.is-perm { background: var(--fx-info); color: #fff; }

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
    border-radius: 16px; box-shadow: var(--fx-shadow);
}
.fx-card-h { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx-card-t { font-size: .95rem; font-weight: 700; margin: 0; color: var(--fx-ink); }
.fx-card-b { padding: 1.25rem; }
.fx-box {
    background: var(--fx-surface-soft); border: 1px solid var(--fx-line);
    border-radius: 14px; padding: 1rem; height: 100%;
}
.fx .list { height: 380px; font-size: 13px; border-radius: 10px; border: 1px solid var(--fx-line); }
.fx .spinner-icon { display: none; }
</style>

<div class="fx auth-item-view">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Rights &amp; RBAC</div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="fx-av-lg <?= $isRole ? 'is-role' : 'is-perm' ?>" aria-hidden="true">
                    <i class="fa-solid <?= $isRole ? 'fa-shield-halved' : 'fa-key' ?>"></i>
                </span>
                <h1 class="fx-title"><?= Html::encode($model->name) ?></h1>
                <span class="fx-pill fx-pill-neutral"><?= Html::encode($labels['Item']) ?></span>
            </div>
            <p class="fx-sub"><?= Html::encode($model->description ?: 'No description provided') ?></p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to ' . $labels['Items'], ['index'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i> Edit Details', ['update', 'id' => $model->name], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-plus" aria-hidden="true"></i> New ' . $labels['Item'], ['create'], ['class' => 'btn btn-primary']) ?>
            <?= Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i> Delete', ['delete', 'id' => $model->name], [
                'class' => 'btn btn-ghost-danger',
                'data-confirm' => 'Are you sure you want to delete this ' . strtolower($labels['Item']) . '?',
                'data-method' => 'post',
            ]) ?>
        </div>
    </div>

    <!-- Assigned Users Card -->
    <div class="fx-card mb-4">
        <div class="fx-card-h">
            <h6 class="fx-card-t">
                <i class="fa-solid fa-users me-2 text-muted" aria-hidden="true"></i>Users with this <?= Html::encode($labels['Item']) ?>
            </h6>
        </div>
        <div class="fx-card-b">
            <div id="list-users" class="d-flex gap-2 flex-wrap align-items-center">
                <span class="text-muted small">Loading users...</span>
            </div>
        </div>
    </div>

    <!-- Dual Listbox Card for permissions / routes -->
    <div class="fx-card">
        <div class="fx-card-b">
            <div class="row g-4 align-items-center">
                <!-- Available Column -->
                <div class="col-lg-5">
                    <div class="fx-box">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold mb-0">
                                <i class="fa-solid fa-boxes-stacked me-1" aria-hidden="true"></i> Available Permissions &amp; Routes
                            </label>
                            <span class="fx-pill fx-pill-brand" id="available-count">0 items</span>
                        </div>

                        <div class="btn-group btn-group-sm w-100 mb-2" role="group">
                            <input type="radio" class="btn-check filter-type" name="filter-available" id="av-all" value="" checked data-target="available">
                            <label class="btn btn-outline-secondary" for="av-all">All</label>

                            <?php if ($isRole): ?>
                                <input type="radio" class="btn-check filter-type" name="filter-available" id="av-role" value="role" data-target="available">
                                <label class="btn btn-outline-secondary" for="av-role">Roles</label>
                            <?php endif; ?>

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
                            data-action="<?= Url::to(['assign', 'id' => (string)$model->name]) ?>"
                            data-target="available"
                            title="Add selected item(s) to this <?= strtolower($labels['Item']) ?>">
                        <span class="btn-text">Assign <i class="fa-solid fa-angles-right ms-1" aria-hidden="true"></i></span>
                        <i class="fa-solid fa-spinner fa-spin ms-1 spinner-icon" aria-hidden="true"></i>
                    </button>

                    <button type="button"
                            class="btn btn-ghost-danger btn-assign w-100 justify-content-center"
                            data-action="<?= Url::to(['remove', 'id' => (string)$model->name]) ?>"
                            data-target="assigned"
                            title="Remove selected item(s) from this <?= strtolower($labels['Item']) ?>">
                        <span class="btn-text"><i class="fa-solid fa-angles-left me-1" aria-hidden="true"></i> Remove</span>
                        <i class="fa-solid fa-spinner fa-spin ms-1 spinner-icon" aria-hidden="true"></i>
                    </button>

                    <div class="text-muted small mt-2 px-2 text-center">
                        Select items on the left and click <b>Assign</b> to grant access.
                    </div>
                </div>

                <!-- Assigned Column -->
                <div class="col-lg-5">
                    <div class="fx-box">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold mb-0">
                                <i class="fa-solid fa-shield-halved me-1" aria-hidden="true"></i> Granted Permissions &amp; Routes
                            </label>
                            <span class="fx-pill fx-pill-ok" id="assigned-count">0 items</span>
                        </div>

                        <div class="btn-group btn-group-sm w-100 mb-2" role="group">
                            <input type="radio" class="btn-check filter-type" name="filter-assigned" id="as-all" value="" checked data-target="assigned">
                            <label class="btn btn-outline-secondary" for="as-all">All</label>

                            <?php if ($isRole): ?>
                                <input type="radio" class="btn-check filter-type" name="filter-assigned" id="as-role" value="role" data-target="assigned">
                                <label class="btn btn-outline-secondary" for="as-role">Roles</label>
                            <?php endif; ?>

                            <input type="radio" class="btn-check filter-type" name="filter-assigned" id="as-perm" value="permission" data-target="assigned">
                            <label class="btn btn-outline-secondary" for="as-perm">Permissions</label>

                            <input type="radio" class="btn-check filter-type" name="filter-assigned" id="as-route" value="route" data-target="assigned">
                            <label class="btn btn-outline-secondary" for="as-route">Routes (/)</label>
                        </div>

                        <div class="input-group input-group-sm mb-3">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                            </span>
                            <input class="form-control border-start-0 search" data-target="assigned" placeholder="Search granted items or routes...">
                        </div>

                        <select multiple size="18" class="form-select list font-monospace" data-target="assigned">
                        </select>
                        <small class="text-muted mt-2 d-block"><i class="fa-solid fa-check-double me-1" aria-hidden="true"></i>Users holding this role automatically inherit all these routes and permissions.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
