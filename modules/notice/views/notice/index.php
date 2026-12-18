<?php

use app\modules\notice\models\Notice;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\StringHelper;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\modules\notice\models\NoticeSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var bool $isAdmin */
/** @var bool $canAdd */
/** @var int $userId */
/** @var array $stats */

$this->title = 'Notice Board';
$this->params['breadcrumbs'][] = ['label' => 'Notices'];
$this->params['breadcrumbs'][] = $this->title;

$hasFilters = ($searchModel->q !== null && $searchModel->q !== '')
    || ($searchModel->audience !== null && $searchModel->audience !== '')
    || ($searchModel->priority !== null && $searchModel->priority !== '')
    || ($searchModel->status !== null && $searchModel->status !== '')
    || ((string) $searchModel->mine === '1');

/** @var Notice[] $notices */
$notices = $dataProvider->getModels();
?>
<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-surface-soft: #f8f7fc;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;   --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
    --fx-warn: #d97706; --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-bad: #e11d48;  --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
    --fx-info: #0284c7; --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .52rem .95rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .68rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; color: var(--fx-muted); font-size: .925rem; }
.fx-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: .85rem; margin-bottom: 1.25rem; }
.fx-kpi { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; padding: 1rem 1.15rem; display: flex; align-items: center; gap: .9rem; box-shadow: 0 1px 2px rgba(27,27,58,.04); }
.fx-kpi-ico { width: 42px; height: 42px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; }
.fx-kpi-lbl { color: var(--fx-muted); font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; }
.fx-kpi-val { font-size: 1.3rem; font-weight: 700; line-height: 1.25; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); overflow: hidden; }
.fx-toolbar { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); background: #fcfbfe; }
.fx-toolbar .form-label { color: var(--fx-muted); font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand-dark); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }

.fx-notice-feed { display: grid; gap: 0; }
.fx-notice-item {
    padding: 1.15rem 1.25rem; border-bottom: 1px solid var(--fx-line);
    display: flex; flex-direction: column; gap: .55rem; transition: background .14s ease;
}
.fx-notice-item:last-child { border-bottom: 0; }
.fx-notice-item:hover { background: #faf9ff; }
.fx-notice-item.is-pinned { border-left: 4px solid var(--fx-brand); background: #fcfbff; }
.fx-notice-top { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: .6rem 1rem; }
.fx-notice-title { font-size: 1.05rem; font-weight: 700; color: var(--fx-ink); text-decoration: none; }
.fx-notice-title:hover { color: var(--fx-brand); text-decoration: underline; }
.fx-notice-body { color: var(--fx-muted); font-size: .885rem; line-height: 1.55; margin: 0; }
.fx-notice-meta { display: flex; flex-wrap: wrap; align-items: center; gap: .45rem 1rem; font-size: .78rem; color: var(--fx-muted); }
.fx-pager-wrap { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: .75rem; color: var(--fx-muted); font-size: .825rem; }
.fx .pagination { margin: 0; gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
.fx-empty { text-align: center; padding: 3.25rem 1.5rem; color: var(--fx-muted); }
</style>

<div class="fx notice-index">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Notices</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Announcements sent by administration and authorized staff members.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <?php if ($canAdd): ?>
                <?= Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Post notice', ['create'], ['class' => 'btn btn-primary']) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="fx-kpis">
        <div class="fx-kpi">
            <div class="fx-kpi-ico fx-tone-brand"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i></div>
            <div>
                <div class="fx-kpi-lbl">Visible Notices</div>
                <div class="fx-kpi-val"><?= (int) ($stats['totalVisible'] ?? 0) ?></div>
            </div>
        </div>
        <div class="fx-kpi">
            <div class="fx-kpi-ico fx-tone-bad"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></div>
            <div>
                <div class="fx-kpi-lbl">Urgent</div>
                <div class="fx-kpi-val"><?= (int) ($stats['urgentCount'] ?? 0) ?></div>
            </div>
        </div>
        <div class="fx-kpi">
            <div class="fx-kpi-ico fx-tone-info"><i class="fa-solid fa-thumbtack" aria-hidden="true"></i></div>
            <div>
                <div class="fx-kpi-lbl">Pinned</div>
                <div class="fx-kpi-val"><?= (int) ($stats['pinnedCount'] ?? 0) ?></div>
            </div>
        </div>
    </div>

    <div class="fx-card">
        <div class="fx-toolbar">
            <?php $form = ActiveForm::begin([
                'action' => ['index'],
                'method' => 'get',
                'options' => ['class' => 'row g-2 align-items-end'],
            ]); ?>
                <div class="col-12 col-md-4">
                    <label class="form-label" for="q">Search notices</label>
                    <?= Html::activeTextInput($searchModel, 'q', ['class' => 'form-control form-control-sm', 'placeholder' => 'Title or message...', 'id' => 'q']) ?>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label" for="priority">Priority</label>
                    <?= Html::activeDropDownList($searchModel, 'priority', Notice::priorityOptions(), ['prompt' => 'All priorities', 'class' => 'form-select form-select-sm', 'id' => 'priority']) ?>
                </div>
                <?php if ($isAdmin || $canAdd): ?>
                    <div class="col-6 col-md-2">
                        <label class="form-label" for="audience">Audience</label>
                        <?= Html::activeDropDownList($searchModel, 'audience', Notice::audienceOptions(), ['prompt' => 'All audiences', 'class' => 'form-select form-select-sm', 'id' => 'audience']) ?>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label" for="status">Status</label>
                        <?= Html::activeDropDownList($searchModel, 'status', Notice::statusOptions(), ['prompt' => 'All statuses', 'class' => 'form-select form-select-sm', 'id' => 'status']) ?>
                    </div>
                    <div class="col-6 col-md-1">
                        <label class="form-label" for="mine">Scope</label>
                        <?= Html::activeDropDownList($searchModel, 'mine', ['' => 'All', '1' => 'Mine'], ['class' => 'form-select form-select-sm', 'id' => 'mine']) ?>
                    </div>
                <?php endif; ?>
                <div class="col-12 col-md-1 d-flex gap-1">
                    <button type="submit" class="btn btn-sm btn-primary w-100" title="Filter" aria-label="Filter">
                        <i class="fa-solid fa-filter" aria-hidden="true"></i>
                    </button>
                    <?php if ($hasFilters): ?>
                        <?= Html::a('<i class="fa-solid fa-xmark" aria-hidden="true"></i>', ['index'], ['class' => 'btn btn-sm btn-ghost', 'title' => 'Clear filters', 'aria-label' => 'Clear filters']) ?>
                    <?php endif; ?>
                </div>
            <?php ActiveForm::end(); ?>
        </div>

        <?php if (empty($notices)): ?>
            <div class="fx-empty">
                <div class="mb-2" style="font-size:1.6rem;color:var(--fx-brand);"><i class="fa-solid fa-bullhorn" aria-hidden="true"></i></div>
                <p class="fw-bold mb-1" style="color:var(--fx-ink);"><?= $hasFilters ? 'No notices match these filters.' : 'No notices posted yet.' ?></p>
                <p class="small mb-3"><?= $hasFilters ? 'Try clearing your search or filter selections.' : ($canAdd ? 'Post your first notice to share updates with students or staff.' : 'Notices sent by administration or authorized staff will appear here.') ?></p>
                <?php if ($hasFilters): ?>
                    <?= Html::a('Clear filters', ['index'], ['class' => 'btn btn-ghost btn-sm']) ?>
                <?php elseif ($canAdd): ?>
                    <?= Html::a('<i class="fa-solid fa-plus me-1" aria-hidden="true"></i> Post notice', ['create'], ['class' => 'btn btn-primary btn-sm']) ?>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="fx-notice-feed">
                <?php foreach ($notices as $n): ?>
                    <?php
                    $canEditThis = Notice::canEditNotice($n, $userId);
                    $canDeleteThis = Notice::canDeleteNotice($n, $userId);
                    $dateText = $n->published_at ?: date('Y-m-d H:i:s', (int) $n->created_at);
                    ?>
                    <article class="fx-notice-item <?= ((int) $n->is_pinned === 1) ? 'is-pinned' : '' ?>">
                        <div class="fx-notice-top">
                            <div>
                                <div class="d-flex flex-wrap gap-1 mb-1">
                                    <?php if ((int) $n->is_pinned === 1): ?>
                                        <span class="fx-pill fx-tone-brand"><i class="fa-solid fa-thumbtack" aria-hidden="true"></i> Pinned</span>
                                    <?php endif; ?>
                                    <span class="fx-pill fx-tone-<?= $n->priorityTone() ?>">
                                        <i class="fa-solid <?= $n->priorityIcon() ?>" aria-hidden="true"></i> <?= Html::encode($n->priorityLabel()) ?>
                                    </span>
                                    <span class="fx-pill fx-tone-neutral"><?= Html::encode($n->audienceLabel()) ?></span>
                                    <?php if ($n->status !== Notice::STATUS_PUBLISHED): ?>
                                        <span class="fx-pill fx-tone-<?= $n->statusTone() ?>">
                                            <i class="fa-solid <?= $n->statusIcon() ?>" aria-hidden="true"></i> <?= Html::encode($n->statusLabel()) ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($n->isExpired()): ?>
                                        <span class="fx-pill fx-tone-bad">Expired</span>
                                    <?php endif; ?>
                                </div>
                                <?= Html::a(Html::encode($n->title), ['view', 'id' => $n->id], ['class' => 'fx-notice-title']) ?>
                            </div>

                            <div class="d-flex flex-wrap gap-1">
                                <?= Html::a('<i class="fa-solid fa-eye me-1" aria-hidden="true"></i> Read', ['view', 'id' => $n->id], ['class' => 'btn btn-sm btn-ghost']) ?>
                                <?php if ($isAdmin): ?>
                                    <?= Html::a(
                                        '<i class="fa-solid fa-thumbtack" aria-hidden="true"></i>',
                                        ['toggle-pin', 'id' => $n->id],
                                        [
                                            'class' => 'btn btn-sm btn-ghost',
                                            'title' => (int) $n->is_pinned === 1 ? 'Unpin' : 'Pin to top',
                                            'aria-label' => (int) $n->is_pinned === 1 ? 'Unpin notice' : 'Pin notice',
                                            'data' => ['method' => 'post'],
                                        ]
                                    ) ?>
                                <?php endif; ?>
                                <?php if ($canEditThis): ?>
                                    <?= Html::a('<i class="fa-solid fa-pen" aria-hidden="true"></i>', ['update', 'id' => $n->id], ['class' => 'btn btn-sm btn-ghost', 'title' => 'Edit notice', 'aria-label' => 'Edit notice']) ?>
                                <?php endif; ?>
                                <?php if ($canDeleteThis): ?>
                                    <?= Html::a('<i class="fa-solid fa-trash" aria-hidden="true"></i>', ['delete', 'id' => $n->id], [
                                        'class' => 'btn btn-sm btn-ghost text-danger',
                                        'title' => 'Delete notice',
                                        'aria-label' => 'Delete notice',
                                        'data' => ['method' => 'post', 'confirm' => 'Delete "' . $n->title . '"?'],
                                    ]) ?>
                                <?php endif; ?>
                            </div>
                        </div>

                        <p class="fx-notice-body"><?= Html::encode(StringHelper::truncateWords(strip_tags($n->body), 34)) ?></p>

                        <div class="fx-notice-meta">
                            <span>
                                <i class="fa-solid fa-user-pen me-1" aria-hidden="true"></i>
                                Sent by <strong><?= Html::encode($n->getSenderName()) ?></strong>
                                (<?= Html::encode($n->getSenderRoleLabel()) ?>)
                            </span>
                            <span>
                                <i class="fa-regular fa-clock me-1" aria-hidden="true"></i>
                                <?= Html::encode(Yii::$app->formatter->asDatetime($dateText, 'php:d M Y, h:i A')) ?>
                            </span>
                            <?php if (!empty($n->expires_at)): ?>
                                <span>
                                    <i class="fa-regular fa-calendar-xmark me-1" aria-hidden="true"></i>
                                    Expires <?= Html::encode(Yii::$app->formatter->asDate($n->expires_at, 'php:d M Y')) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <div class="fx-pager-wrap">
                <div>
                    Showing <?= $dataProvider->getCount() ?> of <?= $dataProvider->getTotalCount() ?> notice(s)
                </div>
                <div>
                    <?= LinkPager::widget([
                        'pagination' => $dataProvider->getPagination(),
                        'options' => ['class' => 'pagination pagination-sm'],
                        'linkContainerOptions' => ['class' => 'page-item'],
                        'linkOptions' => ['class' => 'page-link'],
                        'disabledListItemSubTagOptions' => ['tag' => 'span', 'class' => 'page-link'],
                    ]) ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
