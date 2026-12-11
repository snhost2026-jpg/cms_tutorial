<?php

use app\modules\fees\models\StudentFeeAccount;
use yii\bootstrap5\LinkPager;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\modules\fees\models\StudentFeeAccountSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var StudentFeeAccount[] $accounts */
/** @var array<int, array> $ledgers */
/** @var array $lists */

$this->title = 'Student Fee Accounts';
$this->params['breadcrumbs'][] = ['label' => 'Fee Management', 'url' => ['/fees/default/index']];
$this->params['breadcrumbs'][] = $this->title;

$fmt = static fn($v) => '₹' . number_format((float) $v, 2);

$accountPill = static function (string $status): array {
    switch ($status) {
        case StudentFeeAccount::STATUS_ACTIVE:
            return ['ok', 'fa-circle-check', 'Active'];
        case StudentFeeAccount::STATUS_CLOSED:
            return ['neutral', 'fa-box-archive', 'Closed'];
        default:
            return ['neutral', 'fa-circle-dot', $status];
    }
};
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
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .35rem .75rem; }
.fx .btn-primary {
    --bs-btn-bg: var(--fx-brand); --bs-btn-border-color: var(--fx-brand);
    --bs-btn-hover-bg: var(--fx-brand-dark); --bs-btn-hover-border-color: var(--fx-brand-dark);
    --bs-btn-active-bg: var(--fx-brand-dark); --bs-btn-active-border-color: var(--fx-brand-dark);
    --bs-btn-focus-shadow-rgb: 91, 63, 217;
    box-shadow: 0 1px 2px rgba(27, 27, 58, .12);
}
.fx .btn-ghost {
    --bs-btn-color: var(--fx-ink); --bs-btn-bg: #fff; --bs-btn-border-color: var(--fx-line);
    --bs-btn-hover-color: var(--fx-brand); --bs-btn-hover-bg: var(--fx-brand-soft); --bs-btn-hover-border-color: var(--fx-brand-line);
    --bs-btn-active-color: var(--fx-brand); --bs-btn-active-bg: var(--fx-brand-soft); --bs-btn-active-border-color: var(--fx-brand-line);
}
.fx-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem; }
.fx-eyebrow { margin-bottom: .25rem; color: var(--fx-brand); font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
.fx-title { margin: 0 0 .25rem; font-size: 1.65rem; font-weight: 700; letter-spacing: -.02em; }
.fx-sub { margin: 0; max-width: 46rem; color: var(--fx-muted); font-size: .925rem; }
.fx-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 3px rgba(27, 27, 58, .05), 0 4px 16px rgba(27, 27, 58, .03); }
.fx-toolbar { padding: 1rem 1.25rem; border-bottom: 1px solid var(--fx-line); background: #fcfbfe; }
.fx-toolbar .form-label { color: var(--fx-muted); font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; margin-bottom: .3rem; }
.fx-table-card { overflow: hidden; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: #faf9fd; color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-mono { font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace; font-size: .8rem; color: var(--fx-muted); font-weight: 600; }
.fx-student { color: var(--fx-ink); font-weight: 600; text-decoration: none; }
.fx-student:hover { color: var(--fx-brand); text-decoration: underline; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
.fx-table tbody td.fx-empty { padding: 2.5rem 1rem; text-align: center; color: var(--fx-muted); }
.fx-empty i { display: block; margin-bottom: .5rem; font-size: 1.5rem; color: var(--fx-brand-line); }
.fx-pager { padding: .85rem 1.25rem; border-top: 1px solid var(--fx-line); background: #fff; }
.fx .pagination { margin: 0; gap: .25rem; }
.fx .page-link { border-radius: 8px; border-color: var(--fx-line); color: var(--fx-ink); font-size: .825rem; font-weight: 600; }
.fx .page-item.active .page-link { background: var(--fx-brand); border-color: var(--fx-brand); color: #fff; }
</style>

<div class="fx">
    <?= $this->render('@app/modules/fees/views/_nav') ?>

    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Finance · Accounts</div>
            <h1 class="fx-title"><?= Html::encode($this->title) ?></h1>
            <p class="fx-sub">Individual student fee agreements, live payable balances, advance credits, and ledgers.</p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-calendar-plus me-1" aria-hidden="true"></i> Bulk Monthly Billing', ['generate-monthly'], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-user-plus me-1" aria-hidden="true"></i> Assign Fee Structure', ['create'], ['class' => 'btn btn-primary']) ?>
        </div>
    </div>

    <div class="fx-card fx-table-card">
        <div class="fx-toolbar">
            <?= Html::beginForm(['index'], 'get', ['class' => 'row g-3 align-items-end']) ?>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="acc-search-q">Search</label>
                    <?= Html::activeTextInput($searchModel, 'q', [
                        'class' => 'form-control form-control-sm',
                        'placeholder' => 'Reg no, student name, mobile...',
                        'id' => 'acc-search-q',
                    ]) ?>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label" for="acc-search-student">Student</label>
                    <?= Html::activeDropDownList($searchModel, 'student_id', $lists['student'], [
                        'class' => 'form-select form-select-sm',
                        'prompt' => 'All Students',
                        'id' => 'acc-search-student',
                    ]) ?>
                </div>
                <div class="col-md-2 col-sm-4">
                    <label class="form-label" for="acc-search-course">Course</label>
                    <?= Html::activeDropDownList($searchModel, 'course_id', $lists['course'], [
                        'class' => 'form-select form-select-sm',
                        'prompt' => 'All Courses',
                        'id' => 'acc-search-course',
                    ]) ?>
                </div>
                <div class="col-md-2 col-sm-4">
                    <label class="form-label" for="acc-search-status">Status</label>
                    <?= Html::activeDropDownList($searchModel, 'status', StudentFeeAccount::statusOptions(), [
                        'class' => 'form-select form-select-sm',
                        'prompt' => 'All Statuses',
                        'id' => 'acc-search-status',
                    ]) ?>
                </div>
                <div class="col-md-2 col-sm-4 d-flex gap-2">
                    <?= Html::submitButton('Filter', ['class' => 'btn btn-primary btn-sm flex-grow-1']) ?>
                    <?= Html::a('Reset', ['index'], ['class' => 'btn btn-ghost btn-sm']) ?>
                </div>
            <?= Html::endForm() ?>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle fx-table">
                <thead>
                    <tr>
                        <th>Acct #</th>
                        <th>Student</th>
                        <th>Pricing Structure</th>
                        <th class="text-end">Net Payable</th>
                        <th class="text-end">Net Paid</th>
                        <th class="text-end">Advance Credit</th>
                        <th class="text-end">Outstanding</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($accounts as $acc): ?>
                        <?php
                        $t = $ledgers[(int) $acc->id] ?? ['net_payable' => 0, 'net_allocated' => 0, 'advance_credit' => 0, 'outstanding' => 0];
                        [$tone, $icon, $statusLabel] = $accountPill((string) $acc->status);
                        ?>
                        <tr>
                            <td class="fx-mono">#<?= (int) $acc->id ?></td>
                            <td>
                                <a href="<?= Url::to(['view', 'id' => $acc->id]) ?>" class="fx-student">
                                    <?= Html::encode($acc->getStudentDisplayName()) ?>
                                </a>
                                <div class="small text-muted">Enrolled: <?= Html::encode($acc->enrollment_date) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= Html::encode($acc->structure ? $acc->structure->structure_name : '-') ?></div>
                                <div class="small text-muted">
                                    <?= Html::encode($acc->course ? $acc->course->name : ('Course #' . $acc->course_id)) ?>
                                    <?= $acc->batch ? (' · ' . Html::encode($acc->batch->name)) : '' ?>
                                </div>
                            </td>
                            <td class="text-end"><?= $fmt($t['net_payable']) ?></td>
                            <td class="text-end fw-semibold" style="color:var(--fx-ok-ink)"><?= $fmt($t['net_allocated']) ?></td>
                            <td class="text-end" style="color:var(--fx-info-ink)"><?= $fmt($t['advance_credit']) ?></td>
                            <td class="text-end fw-bold"><?= $fmt($t['outstanding']) ?></td>
                            <td>
                                <span class="fx-pill fx-tone-<?= $tone ?>">
                                    <i class="fa-solid <?= $icon ?>" aria-hidden="true"></i><?= Html::encode($statusLabel) ?>
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <?= Html::a('Ledger', ['view', 'id' => $acc->id], ['class' => 'btn btn-sm btn-ghost']) ?>
                                <?php if ($acc->status === StudentFeeAccount::STATUS_ACTIVE): ?>
                                    <?= Html::a('Collect', ['/fees/payment/collect', 'account_id' => $acc->id], ['class' => 'btn btn-sm btn-primary ms-1']) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($accounts)): ?>
                        <tr>
                            <td colspan="9" class="fx-empty">
                                <i class="fa-solid fa-id-card" aria-hidden="true"></i>
                                No student fee accounts found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (isset($dataProvider) && $dataProvider->pagination && $dataProvider->pagination->pageCount > 1): ?>
            <div class="fx-pager">
                <?= LinkPager::widget(['pagination' => $dataProvider->pagination]) ?>
            </div>
        <?php endif; ?>
    </div>
</div>
