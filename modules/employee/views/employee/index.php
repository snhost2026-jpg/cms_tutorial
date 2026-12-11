<?php

use app\modules\employee\models\Employee;
use app\modules\employee\models\EmployeeInfo;
use yii\grid\GridView;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\modules\employee\models\EmployeeSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Employee Management';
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
    --fx-warn: #d97706;
    --fx-warn-soft: #fef3e2;
    --fx-warn-ink: #92400e;
    --fx-bad: #e11d48;
    --fx-bad-soft: #ffe9ee;
    --fx-bad-ink: #9f1239;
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
    border-radius: 16px; box-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 8px 24px -14px rgba(27, 27, 58, .12);
    overflow: hidden;
}
.fx-toolbar {
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--fx-line);
    background: var(--fx-surface);
}
.fx-chips {
    display: flex; flex-wrap: wrap; align-items: center; gap: .4rem;
    padding: .65rem 1.25rem; border-bottom: 1px solid var(--fx-line);
    background: var(--fx-surface-soft); font-size: .78rem;
}
.fx-chip {
    display: inline-flex; align-items: center; gap: .35rem;
    padding: .2rem .6rem; border-radius: 999px;
    background: var(--fx-brand-soft); color: var(--fx-brand);
    border: 1px solid var(--fx-brand-line); font-weight: 600;
}
.fx-chip-clear {
    margin-left: auto; color: var(--fx-muted); font-weight: 600; text-decoration: none;
}
.fx-chip-clear:hover { color: var(--fx-brand); }
.fx-card-b { padding: 1.15rem 1.25rem; }

.fx .form-label {
    font-size: .74rem; font-weight: 600; color: var(--fx-muted);
    text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem;
}
.fx .form-control, .fx .form-select {
    border: 1px solid var(--fx-line); border-radius: 10px;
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
.fx-table thead th a { color: var(--fx-muted); text-decoration: none; }
.fx-table thead th a:hover { color: var(--fx-brand); }
.fx-table tbody td {
    padding: .8rem 1rem; border-bottom: 1px solid var(--fx-line);
    vertical-align: middle; font-size: .875rem;
}
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table tbody tr:hover { background: var(--fx-surface-soft); }

.fx-person { display: flex; align-items: center; gap: .7rem; }
.fx-av {
    width: 34px; height: 34px; border-radius: 999px; flex: 0 0 auto;
    background: var(--fx-brand-soft); color: var(--fx-brand); border: 1px solid var(--fx-brand-line);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: .8rem; font-weight: 700;
}
.fx-person-name { font-weight: 600; color: var(--fx-ink); line-height: 1.25; }
.fx-person-sub { font-size: .76rem; color: var(--fx-muted); }

.fx-pill {
    display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .62rem;
    border-radius: 999px; font-size: .74rem; font-weight: 600;
    border: 1px solid transparent; white-space: nowrap;
}
.fx-pill-ok      { background: var(--fx-ok-soft); color: var(--fx-ok-ink); border-color: var(--fx-ok); }
.fx-pill-neutral { background: var(--fx-neutral-soft); color: var(--fx-muted); border-color: var(--fx-line); }

.fx .summary { font-size: .8rem; color: var(--fx-muted); padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); }
.fx .pagination { margin: 0; padding: .85rem 1.25rem; gap: .3rem; }
.fx .page-link {
    border-radius: 8px; border: 1px solid var(--fx-line); color: var(--fx-ink);
    font-size: .82rem; font-weight: 600; padding: .35rem .7rem;
}
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx .empty { padding: 2.5rem 1.25rem; text-align: center; color: var(--fx-muted); }
</style>

<div class="fx">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Employee</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Manage teaching and non-teaching employees.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-plus" aria-hidden="true"></i> Add Employee', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="fx-card">
        <div class="fx-toolbar">
            <?= Html::beginForm(['index'], 'get', ['class' => 'row g-2 align-items-end']) ?>
                <div class="col-md-5">
                    <?= Html::label('Search', 'employee-search', ['class' => 'form-label']) ?>
                    <?= Html::activeTextInput($searchModel, 'q', [
                        'id' => 'employee-search',
                        'class' => 'form-control',
                        'placeholder' => 'Employee ID, code, name, department, or contact',
                    ]) ?>
                </div>
                <div class="col-md-3">
                    <?= Html::label('Employee Type', 'employee-type', ['class' => 'form-label']) ?>
                    <?= Html::activeDropDownList($searchModel, 'employee_type', EmployeeInfo::getTypeOptions(), [
                        'id' => 'employee-type',
                        'class' => 'form-select',
                        'prompt' => 'All types',
                    ]) ?>
                </div>
                <div class="col-md-2">
                    <?= Html::label('Status', 'employee-status', ['class' => 'form-label']) ?>
                    <?= Html::activeDropDownList($searchModel, 'status', Employee::getStatusOptions(), [
                        'id' => 'employee-status',
                        'class' => 'form-select',
                        'prompt' => 'All statuses',
                    ]) ?>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <?= Html::submitButton('<i class="fa-solid fa-filter" aria-hidden="true"></i> Filter', ['class' => 'btn btn-primary flex-grow-1 justify-content-center']) ?>
                    <?= Html::a('Reset', ['index'], ['class' => 'btn btn-ghost']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
        <?php if ($searchModel->q !== null && $searchModel->q !== '' || $searchModel->employee_type !== null && $searchModel->employee_type !== '' || $searchModel->status !== null && $searchModel->status !== ''): ?>
            <div class="fx-chips">
                <span class="text-muted fw-semibold">Active filters:</span>
                <?php if ($searchModel->q !== null && $searchModel->q !== ''): ?>
                    <span class="fx-chip">Search: <?= Html::encode($searchModel->q) ?></span>
                <?php endif; ?>
                <?php if ($searchModel->employee_type !== null && $searchModel->employee_type !== ''): ?>
                    <span class="fx-chip">Type: <?= Html::encode(EmployeeInfo::getTypeOptions()[$searchModel->employee_type] ?? $searchModel->employee_type) ?></span>
                <?php endif; ?>
                <?php if ($searchModel->status !== null && $searchModel->status !== ''): ?>
                    <span class="fx-chip">Status: <?= Html::encode(Employee::getStatusOptions()[$searchModel->status] ?? $searchModel->status) ?></span>
                <?php endif; ?>
                <?= Html::a('Clear all', ['index'], ['class' => 'fx-chip-clear']) ?>
            </div>
        <?php endif; ?>
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'tableOptions' => ['class' => 'table fx-table'],
                'summaryOptions' => ['class' => 'summary'],
                'emptyText' => 'No employees found matching your filters.',
                'emptyTextOptions' => ['class' => 'empty'],
                'columns' => [
                    'emp_master_id',
                    'info.employee_code',
                    [
                        'label' => 'Full Name',
                        'format' => 'raw',
                        'value' => function (Employee $model) {
                            $name = $model->info->fullName ?? '-';
                            $initial = strtoupper(substr(trim((string) $name), 0, 1) ?: 'E');
                            $desig = $model->info->designation ?? '';
                            return '<div class="fx-person">'
                                . '<span class="fx-av" aria-hidden="true">' . Html::encode($initial) . '</span>'
                                . '<div><div class="fx-person-name">' . Html::encode($name) . '</div>'
                                . ($desig !== '' ? '<div class="fx-person-sub">' . Html::encode($desig) . '</div>' : '')
                                . '</div></div>';
                        },
                    ],
                    [
                        'label' => 'Employee Type',
                        'value' => function (Employee $model) {
                            $info = $model->info;
                            return $info === null ? '-' : (EmployeeInfo::getTypeOptions()[$info->employee_type] ?? '-');
                        },
                    ],
                    'info.designation',
                    'info.department',
                    [
                        'label' => 'Email',
                        'format' => 'email',
                        'value' => function (Employee $model) {
                            return $model->info->emp_email_id ?? null;
                        },
                    ],
                    'info.emp_mobile_no',
                    [
                        'attribute' => 'is_status',
                        'format' => 'raw',
                        'value' => function (Employee $model) {
                            $label = Employee::getStatusOptions()[$model->is_status] ?? '-';
                            $isActive = (int) $model->is_status === Employee::STATUS_ACTIVE;
                            $cls = $isActive ? 'fx-pill-ok' : 'fx-pill-neutral';
                            $ico = $isActive ? 'fa-circle-check' : 'fa-circle-minus';
                            return '<span class="fx-pill ' . $cls . '"><i class="fa-solid ' . $ico . '" aria-hidden="true"></i> ' . Html::encode($label) . '</span>';
                        },
                    ],
                    [
                        'class' => \yii\grid\ActionColumn::class,
                        'template' => '{view} {update} {delete}',
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'buttons' => [
                            'view' => function ($url) {
                                return Html::a('<i class="fa-solid fa-eye" aria-hidden="true"></i>', $url, [
                                    'class' => 'btn btn-sm btn-ghost',
                                    'aria-label' => 'View employee',
                                    'title' => 'View',
                                ]);
                            },
                            'update' => function ($url) {
                                return Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i>', $url, [
                                    'class' => 'btn btn-sm btn-ghost',
                                    'aria-label' => 'Update employee',
                                    'title' => 'Update',
                                ]);
                            },
                            'delete' => function ($url, $model) {
                                return Html::a('Delete', $url, [
                                    'class' => 'btn btn-sm btn-ghost-danger',
                                    'data' => [
                                        'method' => 'post',
                                        'confirm' => 'Delete this employee?',
                                    ],
                                ]);
                            },
                        ],
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
