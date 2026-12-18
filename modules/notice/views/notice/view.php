<?php

use app\modules\notice\models\Notice;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var Notice $model */
/** @var bool $isAdmin */
/** @var bool $canEdit */
/** @var bool $canDelete */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Notice Board', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$dateText = $model->published_at ?: date('Y-m-d H:i:s', (int) $model->created_at);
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
    --fx-warn: #d97706; --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-bad: #e11d48;  --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
    --fx-info: #0284c7; --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    color: var(--fx-ink);
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 12px; font-size: .875rem; font-weight: 600; padding: .52rem .95rem; }
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
}
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 18px; box-shadow: 0 1px 3px rgba(27,27,58,.05), 0 4px 16px rgba(27,27,58,.03); overflow: hidden; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .24rem .65rem; border-radius: 999px; font-size: .75rem; font-weight: 600; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-info { background: var(--fx-info-soft); color: var(--fx-info-ink); }
.fx-tone-brand { background: var(--fx-brand-soft); color: var(--fx-brand-dark); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-read-body { font-size: .98rem; line-height: 1.75; color: var(--fx-ink); white-space: pre-wrap; }
</style>

<div class="fx notice-view">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <div style="color:var(--fx-brand);font-size:.75rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;margin-bottom:.3rem;">
                <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Notice Board', ['index'], ['style' => 'color:var(--fx-brand);text-decoration:none;']) ?>
            </div>
            <div class="d-flex flex-wrap gap-1 mb-2">
                <?php if ((int) $model->is_pinned === 1): ?>
                    <span class="fx-pill fx-tone-brand"><i class="fa-solid fa-thumbtack" aria-hidden="true"></i> Pinned</span>
                <?php endif; ?>
                <span class="fx-pill fx-tone-<?= $model->priorityTone() ?>">
                    <i class="fa-solid <?= $model->priorityIcon() ?>" aria-hidden="true"></i> <?= Html::encode($model->priorityLabel()) ?>
                </span>
                <span class="fx-pill fx-tone-neutral"><?= Html::encode($model->audienceLabel()) ?></span>
                <?php if ($model->status !== Notice::STATUS_PUBLISHED): ?>
                    <span class="fx-pill fx-tone-<?= $model->statusTone() ?>"><?= Html::encode($model->statusLabel()) ?></span>
                <?php endif; ?>
            </div>
            <h1 style="margin:0;font-size:1.65rem;font-weight:700;letter-spacing:-.02em;"><?= Html::encode($model->title) ?></h1>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <?php if ($canEdit): ?>
                <?= Html::a('<i class="fa-solid fa-pen me-1" aria-hidden="true"></i> Edit', ['update', 'id' => $model->id], ['class' => 'btn btn-ghost']) ?>
            <?php endif; ?>
            <?php if ($canDelete): ?>
                <?= Html::a('<i class="fa-solid fa-trash me-1" aria-hidden="true"></i> Delete', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-ghost text-danger',
                    'data' => ['method' => 'post', 'confirm' => 'Delete this notice permanently?'],
                ]) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="fx-card">
        <div class="px-4 py-3 border-bottom d-flex flex-wrap gap-3 align-items-center small text-muted" style="background:#fcfbfe;border-color:var(--fx-line)!important;">
            <span>
                <i class="fa-solid fa-user-pen me-1" aria-hidden="true"></i>
                Sent by <strong style="color:var(--fx-ink);"><?= Html::encode($model->getSenderName()) ?></strong>
                (<?= Html::encode($model->getSenderRoleLabel()) ?>)
            </span>
            <span>
                <i class="fa-regular fa-clock me-1" aria-hidden="true"></i>
                <?= Html::encode(Yii::$app->formatter->asDatetime($dateText, 'php:d M Y, h:i A')) ?>
            </span>
            <?php if (!empty($model->expires_at)): ?>
                <span>
                    <i class="fa-regular fa-calendar-xmark me-1" aria-hidden="true"></i>
                    Expires <?= Html::encode(Yii::$app->formatter->asDate($model->expires_at, 'php:d M Y')) ?>
                </span>
            <?php endif; ?>
        </div>
        <div class="p-4">
            <div class="fx-read-body"><?= nl2br(Html::encode($model->body)) ?></div>
        </div>
    </div>
</div>
