<?php

use app\modules\exam\models\ExamAttempt;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $exam app\modules\exam\models\Exam */
/* @var $attempts app\modules\exam\models\ExamAttempt[] */
/* @var $stats array */

$this->title = 'Results: ' . $exam->title;
$this->params['breadcrumbs'][] = ['label' => 'Online Exams', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $exam->title, 'url' => ['view', 'id' => $exam->id]];
$this->params['breadcrumbs'][] = 'Results';
?>

<style>
.fx {
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-brand: #5b3fd9;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;   --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
    --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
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
.fx-actions { display: flex; flex-wrap: wrap; gap: .5rem; }
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-kpis { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; margin-bottom: 1.25rem; }
.fx-kpi { padding: 1.15rem 1.25rem; }
.fx-kpi-label { color: var(--fx-muted); font-size: .78rem; font-weight: 600; }
.fx-kpi-val { margin-top: .35rem; font-size: 1.5rem; font-weight: 700; letter-spacing: -.02em; }
.fx-table { margin: 0; --bs-table-bg: transparent; --bs-table-hover-bg: var(--fx-brand-soft); }
.fx-table thead th { padding: .7rem 1rem; border-bottom: 1px solid var(--fx-line); background: var(--fx-surface-soft, #f8f7fc); color: var(--fx-muted); font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; white-space: nowrap; }
.fx-table tbody td { padding: .85rem 1rem; border-bottom: 1px solid var(--fx-line); font-size: .875rem; }
.fx-table tbody tr:last-child td { border-bottom: 0; }
.fx-table th:first-child, .fx-table td:first-child { padding-left: 1.25rem; }
.fx-table th:last-child, .fx-table td:last-child { padding-right: 1.25rem; }
.fx-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .6rem; border-radius: 999px; font-size: .74rem; font-weight: 600; white-space: nowrap; }
.fx-tone-ok { background: var(--fx-ok-soft); color: var(--fx-ok-ink); }
.fx-tone-warn { background: var(--fx-warn-soft); color: var(--fx-warn-ink); }
.fx-tone-bad { background: var(--fx-bad-soft); color: var(--fx-bad-ink); }
.fx-tone-neutral { background: #f3f2f8; color: var(--fx-muted); }
</style>

<div class="fx exam-results">
    <div class="fx-head">
        <div>
            <div class="fx-eyebrow">Online Examination · Results</div>
            <h1 class="fx-title">Exam Results</h1>
            <p class="fx-sub"><?= Html::encode($exam->title) ?></p>
        </div>
        <div class="fx-actions">
            <?= Html::a('<i class="fa-solid fa-file-csv me-1" aria-hidden="true"></i> Export CSV', ['export-results', 'id' => $exam->id], ['class' => 'btn btn-ghost']) ?>
            <?= Html::a('<i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Back to Exam', ['view', 'id' => $exam->id], ['class' => 'btn btn-ghost']) ?>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="fx-kpis">
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Total Attempts</div>
            <div class="fx-kpi-val"><?= $stats['total'] ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Submitted</div>
            <div class="fx-kpi-val" style="color:var(--fx-brand)"><?= $stats['submitted'] ?></div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Average Score</div>
            <div class="fx-kpi-val"><?= $stats['avg_percentage'] ?>%</div>
        </div>
        <div class="fx-card fx-kpi">
            <div class="fx-kpi-label">Passed</div>
            <div class="fx-kpi-val" style="color:var(--fx-ok-ink)">
                <?= $exam->pass_percentage !== null ? ($stats['passed'] . ' / ' . $stats['submitted']) : 'N/A' ?>
            </div>
        </div>
    </div>

    <!-- Attempts Table -->
    <div class="fx-card">
        <?php if (empty($attempts)): ?>
            <div class="text-center py-5 text-muted">
                <i class="fa-solid fa-user-clock fa-2x mb-2 d-block" aria-hidden="true"></i>
                No students have attempted this exam yet.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle fx-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student</th>
                            <th>Status</th>
                            <th class="text-center">Answered</th>
                            <th class="text-center">Score</th>
                            <th class="text-center">Percentage</th>
                            <th class="text-center">Result</th>
                            <th>Time Taken</th>
                            <th>Submitted At</th>
                            <th class="text-end">Sheet</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attempts as $i => $a): ?>
                            <tr>
                                <td class="text-muted"><?= $i + 1 ?></td>
                                <td>
                                    <div class="fw-semibold"><?= Html::encode($a->getStudentDisplayName()) ?></div>
                                    <?php if ($a->user): ?><small class="text-muted">@<?= Html::encode($a->user->username) ?></small><?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($a->status === ExamAttempt::STATUS_SUBMITTED): ?>
                                        <span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Submitted</span>
                                    <?php else: ?>
                                        <span class="fx-pill fx-tone-warn"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i>In Progress</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center"><?= $a->answered_count ?> / <?= $a->total_questions ?></td>
                                <td class="text-center fw-semibold">
                                    <?= rtrim(rtrim(number_format((float) $a->obtained_marks, 2), '0'), '.') ?> / <?= rtrim(rtrim(number_format((float) $a->total_marks, 2), '0'), '.') ?>
                                </td>
                                <td class="text-center"><?= number_format((float) $a->percentage, 1) ?>%</td>
                                <td class="text-center">
                                    <?php if ($a->status !== ExamAttempt::STATUS_SUBMITTED): ?>
                                        <span class="text-muted">—</span>
                                    <?php elseif ($a->is_passed === null): ?>
                                        <span class="fx-pill fx-tone-neutral">Graded</span>
                                    <?php elseif ($a->is_passed): ?>
                                        <span class="fx-pill fx-tone-ok"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>PASS</span>
                                    <?php else: ?>
                                        <span class="fx-pill fx-tone-bad"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>FAIL</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= Html::encode($a->getFormattedDuration()) ?></td>
                                <td class="small text-muted"><?= $a->submitted_at ? Yii::$app->formatter->asDatetime($a->submitted_at) : '—' ?></td>
                                <td class="text-end">
                                    <?= Html::a('<i class="fa-solid fa-eye me-1" aria-hidden="true"></i> Review', ['attempt-view', 'attempt_id' => $a->id], ['class' => 'btn btn-sm btn-ghost']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
