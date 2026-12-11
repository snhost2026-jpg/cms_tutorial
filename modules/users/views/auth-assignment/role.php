<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\Json;

/* @var $this yii\web\View */
/* @var $role array */
/* @var $items array */

$roleName = $role['name'];
$this->title = 'Manage Role Access: ' . $roleName;
$this->params['breadcrumbs'][] = ['label' => 'Auth Assignments', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => 'Role Access', 'url' => ['roles']];
$this->params['breadcrumbs'][] = $roleName;

$opts = Json::htmlEncode([
    'items' => $items,
    'assignUrl' => Url::to(['assign-role', 'name' => $roleName]),
    'revokeUrl' => Url::to(['revoke-role', 'name' => $roleName]),
]);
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

.fx-card {
    background: var(--fx-surface); border: 1px solid var(--fx-line);
    border-radius: 18px; box-shadow: var(--fx-shadow);
}
.fx-card-h {
    display: flex; align-items: center; justify-content: space-between; gap: .75rem;
    padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); flex-wrap: wrap;
}
.fx-card-t { font-size: .95rem; font-weight: 700; margin: 0; color: var(--fx-ink); }
.fx-card-b { padding: 1.25rem; }

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-brand   { background: var(--fx-brand-soft); color: var(--fx-brand); border-color: var(--fx-brand-line); }
.fx-pill-ok      { background: var(--fx-ok-soft); color: var(--fx-ok-ink); border-color: var(--fx-ok); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }

.fx-col-lbl { font-size: .74rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: var(--fx-muted); }
.fx-col-lbl-ok { color: var(--fx-ok-ink); }
.fx .list-box { height: 420px; border-radius: 12px; border: 1px solid var(--fx-line); }
.fx-tip { font-size: .72rem; color: var(--fx-muted); }
</style>

<div class="fx auth-assignment-role">
    <div class="fx-head">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="fx-pill fx-pill-brand">Role Authorization</span>
                <span class="fx-pill fx-pill-neutral font-monospace">System Role: <?= Html::encode($roleName) ?></span>
            </div>
            <h1 class="fx-title"><?= Html::encode(ucfirst($roleName)) ?> Role</h1>
            <p class="fx-sub"><?= Html::encode($role['description'] ?: 'Configure specific page routes and permissions for this role.') ?></p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Back to Roles List', ['roles'], ['class' => 'btn btn-ghost btn-sm']) ?>
            <?= Html::a('<i class="fa-solid fa-users" aria-hidden="true"></i> User Assignments', ['index'], ['class' => 'btn btn-ghost btn-sm']) ?>
        </div>
    </div>

    <div class="fx-card mb-4">
        <div class="fx-card-h">
            <span class="fx-card-t">
                <i class="fa-solid fa-sliders me-2 text-muted" aria-hidden="true"></i>Dual-Listbox Role Access Manager
            </span>
            <div class="small text-muted">
                Select page routes on the left and click <strong>&gt;&gt; Assign</strong> to grant specific page access to all users with the <strong><?= Html::encode($roleName) ?></strong> role.
            </div>
        </div>
        <div class="fx-card-b">
            <div class="row g-3 align-items-center">
                <!-- 1. AVAILABLE COLUMN -->
                <div class="col-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="fx-col-lbl mb-0">
                            <i class="fa-solid fa-list-check me-1" aria-hidden="true"></i> Available Page Routes &amp; Permissions
                        </label>
                        <span class="fx-pill fx-pill-neutral" id="count-available">0 items</span>
                    </div>
                    <div class="input-group input-group-sm mb-2">
                        <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
                        <input type="text" class="form-control border-start-0 search-box" data-target="available" placeholder="Search available items...">
                    </div>
                    <select multiple size="20" class="form-select font-monospace small list-box" data-target="available">
                    </select>
                </div>

                <!-- 2. ACTION BUTTONS COLUMN -->
                <div class="col-md-2 text-center d-flex flex-column align-items-center justify-content-center gap-3">
                    <button type="button" class="btn btn-primary w-100 justify-content-center btn-assign-action" data-action="assign">
                        <i class="fa-solid fa-angles-right" aria-hidden="true"></i> Assign <span class="spinner-border spinner-border-sm d-none" id="spin-assign"></span>
                    </button>
                    <button type="button" class="btn btn-ghost-danger w-100 justify-content-center btn-assign-action" data-action="revoke">
                        <i class="fa-solid fa-angles-left" aria-hidden="true"></i> Remove <span class="spinner-border spinner-border-sm d-none" id="spin-revoke"></span>
                    </button>
                    <div class="fx-tip mt-1">
                        Tip: Hold <kbd>Ctrl</kbd> or <kbd>Shift</kbd> to select multiple routes
                    </div>
                </div>

                <!-- 3. ASSIGNED COLUMN -->
                <div class="col-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="fx-col-lbl fx-col-lbl-ok mb-0">
                            <i class="fa-solid fa-circle-check me-1" aria-hidden="true"></i> Assigned to Role: <?= Html::encode($roleName) ?>
                        </label>
                        <span class="fx-pill fx-pill-ok" id="count-assigned">0 items</span>
                    </div>
                    <div class="input-group input-group-sm mb-2">
                        <span class="input-group-text bg-white text-muted border-end-0"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></span>
                        <input type="text" class="form-control border-start-0 search-box" data-target="assigned" placeholder="Search assigned items...">
                    </div>
                    <select multiple size="20" class="form-select font-monospace small list-box" data-target="assigned">
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var _opts = <?= $opts ?>;

    function renderList(target) {
        var $select = document.querySelector('select.list-box[data-target="' + target + '"]');
        var query = (document.querySelector('input.search-box[data-target="' + target + '"]').value || '').toLowerCase();
        $select.innerHTML = '';

        var groups = {
            role: { label: 'Child Roles', optgroup: document.createElement('optgroup'), count: 0 },
            permission: { label: 'System Permissions', optgroup: document.createElement('optgroup'), count: 0 },
            route: { label: 'Page Routes (CMS Style)', optgroup: document.createElement('optgroup'), count: 0 }
        };

        groups.role.optgroup.label = 'Child Roles';
        groups.permission.optgroup.label = 'System Permissions';
        groups.route.optgroup.label = 'Page Routes (CMS Style)';

        var total = 0;
        var itemsObj = _opts.items[target] || {};

        for (var name in itemsObj) {
            if (!itemsObj.hasOwnProperty(name)) continue;
            var groupType = itemsObj[name] || 'route';
            if (!groups[groupType]) groupType = 'route';

            if (!query || name.toLowerCase().indexOf(query) !== -1) {
                var opt = document.createElement('option');
                opt.value = name;
                opt.textContent = name;
                groups[groupType].optgroup.appendChild(opt);
                groups[groupType].count++;
                total++;
            }
        }

        ['route', 'permission', 'role'].forEach(function(k) {
            if (groups[k].count > 0) {
                $select.appendChild(groups[k].optgroup);
            }
        });

        var countBadge = document.getElementById('count-' + target);
        if (countBadge) {
            countBadge.textContent = total + ' items';
        }
    }

    function refreshBoth() {
        renderList('available');
        renderList('assigned');
    }

    // Search filter event listeners
    document.querySelectorAll('.search-box').forEach(function(input) {
        input.addEventListener('keyup', function() {
            renderList(this.getAttribute('data-target'));
        });
    });

    // Assign & Revoke click handlers
    document.querySelectorAll('.btn-assign-action').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var action = this.getAttribute('data-action');
            var isAssign = (action === 'assign');
            var targetList = isAssign ? 'available' : 'assigned';
            var select = document.querySelector('select.list-box[data-target="' + targetList + '"]');
            var selectedOptions = Array.from(select.selectedOptions).map(function(o) { return o.value; });

            if (!selectedOptions.length) {
                alert('Please select at least one item from the ' + (isAssign ? 'Available' : 'Assigned') + ' list.');
                return;
            }

            var spinner = document.getElementById('spin-' + action);
            if (spinner) spinner.classList.remove('d-none');
            this.disabled = true;

            var url = isAssign ? _opts.assignUrl : _opts.revokeUrl;

            var formData = new FormData();
            selectedOptions.forEach(function(item) {
                formData.append('items[]', item);
            });

            // Include CSRF token
            var csrfParam = '<?= Yii::$app->request->csrfParam ?>';
            var csrfToken = '<?= Yii::$app->request->csrfToken ?>';
            formData.append(csrfParam, csrfToken);

            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data.available && data.assigned) {
                    _opts.items = data;
                    refreshBoth();
                } else if (data.error) {
                    alert(data.error);
                }
            })
            .catch(function(err) {
                console.error(err);
                alert('An error occurred while saving role assignments.');
            })
            .finally(function() {
                if (spinner) spinner.classList.add('d-none');
                btn.disabled = false;
            });
        });
    });

    refreshBoth();
});
</script>
