<?php

use yii\grid\GridView;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\student\models\StuMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Deleted Students (Trash)';
$this->params['breadcrumbs'][] = ['label' => 'Students', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$flashIcons = [
    'success' => 'fa-circle-check',
    'danger' => 'fa-circle-exclamation',
    'warning' => 'fa-triangle-exclamation',
    'info' => 'fa-circle-info',
];
?>

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-brand: #5b3fd9;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .75rem; }
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-col-serial { width: 56px; color: var(--fx-muted); text-align: center; }
.fx-col-act { width: 140px; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; font-weight: 600; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; background: #f3f2f8; color: var(--fx-ink); font-size: .75rem; font-weight: 600; }
.fx-pager-wrap { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; color: var(--fx-muted); font-size: .825rem; }
.fx .pagination { margin: 0; gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx student-trash">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Students · Archive</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Review archived or soft-deleted students. You can restore them to active status at any time.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to Students', ['index'], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

<div class="fx-card">
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-hover align-middle fx-table'],
                'layout' => "{items}\n<div class='fx-pager-wrap'>{summary}{pager}</div>",
                'emptyText' => '<div class="text-center text-muted py-5"><i class="fa-solid fa-trash-can d-block mb-2 fs-4" aria-hidden="true"></i>Trash is empty.</div>',
                'columns' => [
                    [
                        'class' => 'yii\grid\SerialColumn',
                        'headerOptions' => ['class' => 'fx-col-serial'],
                        'contentOptions' => ['class' => 'fx-col-serial'],
                    ],
                    [
                        'attribute' => 'stu_unique_id',
                        'label' => 'Reg. No',
                        'format' => 'raw',
                        'value' => function ($m) {
                            $val = $m->info ? $m->info->stu_unique_id : null;
                            return $val ? '<span class="fx-pill fx-mono">' . Html::encode($val) . '</span>' : '<span class="text-muted">—</span>';
                        },
                    ],
                    [
                        'attribute' => 'name',
                        'label' => 'Student Name',
                        'format' => 'raw',
                        'value' => function ($m) {
                            $name = $m->info ? $m->info->fullName : '(no info)';
                            return '<div class="fw-semibold"><i class="fa-solid fa-user-xmark text-muted me-2" aria-hidden="true"></i>' . Html::encode($name) . '</div>';
                        },
                    ],
                    [
                        'attribute' => 'updated_at',
                        'label' => 'Deleted At',
                        'format' => 'datetime',
                    ],
                    [
                        'label' => 'Actions',
                        'format' => 'raw',
                        'headerOptions' => ['class' => 'text-end fx-col-act'],
                        'contentOptions' => ['class' => 'text-end'],
                        'value' => function ($m) {
                            return Html::a('<i class="fa-solid fa-rotate-left me-1" aria-hidden="true"></i> Restore', ['restore', 'id' => $m->stu_master_id], [
                                'class' => 'btn btn-sm btn-ghost',
                                'data' => [
                                    'method' => 'post',
                                    'confirm' => 'Are you sure you want to restore this student to active status?',
                                ],
                            ]);
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
