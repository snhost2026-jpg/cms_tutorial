<?php

use yii\grid\GridView;
use yii\helpers\Html;
use app\modules\student\models\StuInfo;
use app\modules\student\models\StuMaster;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\student\models\StuMasterSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $lists array */

$this->title = 'Student Management';
$this->params['breadcrumbs'][] = $this->title;

$label = function ($key, $id) use ($lists) {
    if ($id === null || $id === '') {
        return '';
    }
    return isset($lists[$key][$id]) ? $lists[$key][$id] : $id;
};
$filterFor = function ($key) use ($lists) {
    return !empty($lists[$key]) ? $lists[$key] : null;
};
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
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;   --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
    --fx-bad: #e11d48;  --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .65rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    --bs-btn-active-bg: var(--fx-brand-dark); --bs-btn-active-border-color: var(--fx-brand-dark);
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 4px 16px rgba(27, 27, 58, .03); overflow: hidden; }
.fx-summary { padding: .85rem 1.25rem; border-bottom: 1px solid var(--fx-line); color: var(--fx-muted); font-size: .825rem; background: #fcfbfe; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem .85rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table thead tr.filters td { background: #fcfbfe; padding: .5rem .65rem; border-bottom: 1px solid var(--fx-line); }
.fx-table thead tr.filters .form-control,
.fx-table thead tr.filters .form-select { border-radius: 8px; border-color: var(--fx-line); font-size: .8rem; }
.fx-table thead th a { color: inherit; text-decoration: none; }
.fx-table tbody td { padding: .8rem .85rem; border-bottom: 1px solid var(--fx-line); font-size: .85rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-col-serial { width: 56px; color: var(--fx-muted); }
.fx-person { display: flex; align-items: center; gap: .65rem; }
.fx-avatar { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 999px; background: var(--fx-brand-soft); color: var(--fx-brand); font-size: .78rem; font-weight: 700; flex-shrink: 0; }
.fx-person-link { color: var(--fx-ink); font-weight: 600; text-decoration: none; }
.fx-person-link:hover { color: var(--fx-brand); text-decoration: underline; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .78rem; font-weight: 600; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx .pagination { margin: 0; padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx student-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Students</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Browse student directory, admissions, and class placements.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-file-csv me-1" aria-hidden="true"></i> Export CSV', array_merge(['export'], Yii::$app->request->queryParams), [
                'class' => 'btn btn-ghost',
                'data-pjax' => 0,
            ]) ?>
            <?= Html::a('<i class="fa-solid fa-trash-can me-1" aria-hidden="true"></i> Trash', ['trash'], [
                'class' => 'btn btn-ghost text-danger',
            ]) ?>
            <?= Html::a('<i class="fa-solid fa-user-plus me-1" aria-hidden="true"></i> Add Student', ['create'], [
                'class' => 'btn btn-primary',
            ]) ?>
        </div>
    </div>

<div class="fx-card">
        <div class="table-responsive">
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'filterModel' => $searchModel,
                'tableOptions' => ['class' => 'table table-hover align-middle fx-table'],
                'summaryOptions' => ['class' => 'fx-summary'],
                'emptyText' => '<div class="text-center text-muted py-5"><i class="fa-solid fa-user-graduate d-block mb-2 fs-4" aria-hidden="true"></i>No students match the current filter.</div>',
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
                            if (!$m->info || empty($m->info->stu_unique_id)) return '<span class="text-muted">-</span>';
                            return '<span class="fx-pill fx-tone-neutral fx-mono">' . Html::encode($m->info->stu_unique_id) . '</span>';
                        },
                    ],
                    [
                        'attribute' => 'name',
                        'label' => 'Name',
                        'format' => 'raw',
                        'value' => function ($m) {
                            $name = $m->info ? $m->info->fullName : '(no info)';
                            $initial = strtoupper(substr(trim((string) $name), 0, 1) ?: 'S');
                            $email = ($m->info && $m->info->stu_email_id) ? '<div class="small text-muted">' . Html::encode($m->info->stu_email_id) . '</div>' : '';
                            return '<div class="fx-person"><span class="fx-avatar" aria-hidden="true">' . Html::encode($initial) . '</span><div>'
                                . Html::a(Html::encode($name), ['view', 'id' => $m->stu_master_id], ['class' => 'fx-person-link'])
                                . $email . '</div></div>';
                        },
                    ],
                    [
                        'attribute' => 'gender',
                        'label' => 'Gender',
                        'filter' => StuInfo::genderOptions(),
                        'format' => 'raw',
                        'value' => function ($m) {
                            $g = $m->info ? $m->info->stu_gender : null;
                            if (!$g) return '<span class="text-muted">-</span>';
                            return Html::encode($g);
                        },
                    ],
                    [
                        'attribute' => 'stu_master_course_id',
                        'label' => 'Course',
                        'filter' => $filterFor('course'),
                        'value' => function ($m) use ($label) { return $label('course', $m->stu_master_course_id) ?: '-'; },
                    ],
                    [
                        'attribute' => 'stu_master_batch_id',
                        'label' => 'Batch',
                        'filter' => $filterFor('batch'),
                        'value' => function ($m) use ($label) { return $label('batch', $m->stu_master_batch_id) ?: '-'; },
                    ],
                    [
                        'attribute' => 'stu_master_section_id',
                        'label' => 'Section',
                        'filter' => $filterFor('section'),
                        'value' => function ($m) use ($label) { return $label('section', $m->stu_master_section_id) ?: '-'; },
                    ],
                    [
                        'attribute' => 'mobile',
                        'label' => 'Mobile',
                        'value' => function ($m) { return ($m->info && $m->info->stu_mobile_no) ? $m->info->stu_mobile_no : '-'; },
                    ],
                    [
                        'label' => 'Father',
                        'value' => function ($m) { return ($m->info && $m->info->father_name) ? $m->info->father_name : '-'; },
                    ],
                    [
                        'attribute' => 'is_status',
                        'label' => 'Status',
                        'filter' => StuMaster::statusOptions(),
                        'format' => 'raw',
                        'value' => function ($m) {
                            if ($m->is_status == StuMaster::STATUS_ACTIVE) {
                                return '<span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Active</span>';
                            } elseif ($m->is_status == StuMaster::STATUS_INACTIVE) {
                                return '<span class="fx-pill fx-tone-neutral">Inactive</span>';
                            }
                            return '<span class="fx-pill fx-tone-neutral">' . Html::encode($m->statusLabel) . '</span>';
                        },
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'header' => 'Actions',
                        'headerOptions' => ['class' => 'text-end'],
                        'contentOptions' => ['class' => 'text-end text-nowrap'],
                        'buttons' => [
                            'view' => function ($url) {
                                return Html::a('<i class="fa-solid fa-eye" aria-hidden="true"></i>', $url, [
                                    'class' => 'btn btn-sm btn-ghost me-1',
                                    'title' => 'View',
                                    'aria-label' => 'View student',
                                ]);
                            },
                            'update' => function ($url) {
                                return Html::a('<i class="fa-solid fa-pen-to-square" aria-hidden="true"></i>', $url, [
                                    'class' => 'btn btn-sm btn-ghost me-1',
                                    'title' => 'Edit',
                                    'aria-label' => 'Edit student',
                                ]);
                            },
                            'delete' => function ($url) {
                                return Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i>', $url, [
                                    'class' => 'btn btn-sm btn-ghost text-danger',
                                    'title' => 'Delete',
                                    'aria-label' => 'Move student to trash',
                                    'data' => [
                                        'confirm' => 'Move this student to the trash?',
                                        'method' => 'post',
                                    ],
                                ]);
                            },
                        ],
                        'urlCreator' => function ($action, $model) {
                            return [$action, 'id' => $model->stu_master_id];
                        },
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>
