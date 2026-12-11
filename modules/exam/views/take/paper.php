<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $attempt app\modules\exam\models\ExamAttempt */
/* @var $exam app\modules\exam\models\Exam */
/* @var $questions app\modules\exam\models\ExamQuestion[] */
/* @var $savedAnswers app\modules\exam\models\ExamAttemptAnswer[] */
/* @var $remainingSeconds int|null */

$this->title = $exam->title;
$this->params['breadcrumbs'] = [];

$saveUrl = Url::to(['save-answer']);
$submitUrl = Url::to(['submit', 'attempt_id' => $attempt->id]);
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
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
    --fx-bad: #e11d48;
    color: var(--fx-ink);
    font-variant-numeric: tabular-nums;
}
.fx *:focus-visible { outline: 2px solid var(--fx-brand); outline-offset: 2px; }
.fx .btn { border-radius: 10px; font-size: .875rem; font-weight: 600; padding: .55rem 1rem; min-height: 42px; display: inline-flex; align-items: center; }
.fx .btn-sm { border-radius: 8px; font-size: .8rem; padding: .4rem .8rem; min-height: 40px; }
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
.fx-card { background: #fff; border: 1px solid var(--fx-line); border-radius: 16px; box-shadow: 0 1px 2px rgba(27, 27, 58, .04); overflow: hidden; }
.fx-sticky-top { position: sticky; top: .75rem; z-index: 20; margin-bottom: 1.25rem; }
.fx-timer-box { padding: .5rem .85rem; border-radius: 10px; background: var(--fx-surface-soft, #f8f7fc); border: 1px solid var(--fx-line); display: inline-flex; align-items: center; gap: .5rem; min-height: 42px; }
.fx-q-text { font-size: 1.15rem; font-weight: 600; line-height: 1.55; white-space: pre-line; margin-bottom: 1.5rem; }
.exam-option-card {
    cursor: pointer;
    transition: border-color .15s ease, background-color .15s ease;
    border: 2px solid var(--fx-line);
    border-radius: 12px;
    padding: .9rem 1rem;
    min-height: 52px;
    background: #fff;
}
.exam-option-card:hover {
    border-color: var(--fx-brand-line);
    background: var(--fx-brand-soft);
}
.exam-option-card.selected {
    border-color: var(--fx-brand);
    background: var(--fx-brand-soft);
}
.fx-opt-key { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 8px; background: #f3f2f8; color: var(--fx-ink); font-size: .78rem; font-weight: 700; flex-shrink: 0; }
.exam-option-card.selected .fx-opt-key { background: var(--fx-brand); color: #fff; }
.palette-btn {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    font-weight: 600;
    font-size: .825rem;
    border: 2px solid var(--fx-line);
    background: #fff;
    color: var(--fx-ink);
    transition: border-color .15s ease, box-shadow .15s ease;
}
.palette-btn.answered {
    background: var(--fx-ok);
    border-color: var(--fx-ok);
    color: #fff;
}
.palette-btn.review {
    background: var(--fx-warn-soft);
    border-color: var(--fx-warn);
    color: var(--fx-warn-ink);
}
.palette-btn.current {
    box-shadow: 0 0 0 3px var(--fx-brand-line);
    border-color: var(--fx-brand);
}
.fx-legend-dot { display: inline-block; width: 12px; height: 12px; border-radius: 4px; vertical-align: middle; margin-right: .4rem; }
.fx-legend-dot.is-ok { background: var(--fx-ok); }
.fx-legend-dot.is-warn { background: var(--fx-warn); }
.fx-legend-dot.is-empty { background: #fff; border: 1px solid var(--fx-line); }
.btn-toggle-review.active { background: var(--fx-warn-soft); border-color: var(--fx-warn); color: var(--fx-warn-ink); }
</style>

<div class="fx exam-paper-screen">
    <!-- Top Sticky Bar -->
    <div class="fx-card fx-sticky-top">
        <div class="py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="h5 fw-bold mb-0"><?= Html::encode($exam->title) ?></h1>
                <div class="small text-muted">
                    <span id="saveStatus" class="text-success"><i class="fa-solid fa-cloud-check me-1" aria-hidden="true"></i>All changes saved</span>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <?php if ($remainingSeconds !== null): ?>
                    <div class="fx-timer-box">
                        <i class="fa-regular fa-clock" style="color:var(--fx-bad)" aria-hidden="true"></i>
                        <span class="fw-bold fs-5 font-monospace" id="examTimer">--:--</span>
                    </div>
                <?php else: ?>
                    <span class="fx-timer-box small fw-semibold"><i class="fa-regular fa-clock" aria-hidden="true"></i> Untimed</span>
                <?php endif; ?>

                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#submitExamModal">
                    <i class="fa-solid fa-paper-plane me-1" aria-hidden="true"></i> Submit Exam
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Question Area -->
        <div class="col-lg-8">
            <?php foreach ($questions as $index => $q): ?>
                <?php
                $ans = $savedAnswers[$q->id] ?? null;
                $selected = $ans ? $ans->selected_option : null;
                $isReview = $ans ? (bool) $ans->is_marked_review : false;
                ?>
                <div class="fx-card question-slide <?= $index === 0 ? '' : 'd-none' ?>"
                     data-index="<?= $index ?>"
                     data-qid="<?= $q->id ?>">
                    <div class="py-3 px-4 d-flex justify-content-between align-items-center" style="border-bottom:1px solid var(--fx-line);">
                        <span class="fw-bold" style="color:var(--fx-brand)">Question <?= $index + 1 ?> of <?= count($questions) ?></span>
                        <span class="px-2 py-1 rounded-pill small fw-semibold" style="background:var(--fx-brand-soft);color:var(--fx-brand);"><?= rtrim(rtrim(number_format((float) $q->marks, 2), '0'), '.') ?> Mark(s)</span>
                    </div>
                    <div class="p-4">
                        <div class="fx-q-text"><?= Html::encode($q->question_text) ?></div>

                        <div class="d-flex flex-column gap-3 options-list">
                            <?php foreach ($q->getAvailableOptions() as $optKey => $optText): ?>
                                <label class="exam-option-card d-flex align-items-center gap-3 mb-0 <?= $selected === $optKey ? 'selected' : '' ?>">
                                    <input type="radio"
                                           class="form-check-input mt-0 option-radio"
                                           name="q_<?= $q->id ?>"
                                           value="<?= $optKey ?>"
                                           data-qid="<?= $q->id ?>"
                                           data-index="<?= $index ?>"
                                           <?= $selected === $optKey ? 'checked' : '' ?>>
                                    <span class="fx-opt-key"><?= $optKey ?></span>
                                    <span><?= Html::encode($optText) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2" style="border-top:1px solid var(--fx-line);">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-ghost btn-toggle-review <?= $isReview ? 'active' : '' ?>"
                                    data-qid="<?= $q->id ?>" data-index="<?= $index ?>" data-review="<?= $isReview ? '1' : '0' ?>">
                                <i class="fa-solid fa-flag me-1" aria-hidden="true"></i> <span><?= $isReview ? 'Marked for Review' : 'Mark for Review' ?></span>
                            </button>
                            <button type="button" class="btn btn-sm btn-ghost btn-clear-answer"
                                    data-qid="<?= $q->id ?>" data-index="<?= $index ?>">
                                <i class="fa-solid fa-eraser me-1" aria-hidden="true"></i> Clear
                            </button>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-ghost btn-prev" <?= $index === 0 ? 'disabled' : '' ?>>
                                <i class="fa-solid fa-arrow-left me-1" aria-hidden="true"></i> Previous
                            </button>
                            <?php if ($index < count($questions) - 1): ?>
                                <button type="button" class="btn btn-primary btn-next">
                                    Next <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#submitExamModal">
                                    Finish &amp; Submit <i class="fa-solid fa-check ms-1" aria-hidden="true"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Question Palette -->
        <div class="col-lg-4">
            <div class="fx-card">
                <div class="py-3 px-4" style="border-bottom:1px solid var(--fx-line);">
                    <h2 class="h6 fw-bold mb-0"><i class="fa-solid fa-grip me-2" style="color:var(--fx-brand)" aria-hidden="true"></i>Question Palette</h2>
                </div>
                <div class="p-4">
                    <div class="d-flex flex-wrap gap-2 mb-4" id="questionPalette">
                        <?php foreach ($questions as $index => $q): ?>
                            <?php
                            $ans = $savedAnswers[$q->id] ?? null;
                            $cls = '';
                            if ($ans && $ans->is_marked_review) {
                                $cls = 'review';
                            } elseif ($ans && $ans->selected_option) {
                                $cls = 'answered';
                            }
                            if ($index === 0) {
                                $cls .= ' current';
                            }
                            ?>
                            <button type="button" class="palette-btn <?= trim($cls) ?>" data-index="<?= $index ?>" aria-label="Go to question <?= $index + 1 ?>">
                                <?= $index + 1 ?>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="small text-muted d-flex flex-column gap-2 pt-3" style="border-top:1px solid var(--fx-line);">
                        <div class="d-flex justify-content-between">
                            <span><span class="fx-legend-dot is-ok" aria-hidden="true"></span>Answered</span>
                            <strong id="countAnswered" style="color:var(--fx-ink)">0</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><span class="fx-legend-dot is-warn" aria-hidden="true"></span>Marked for Review</span>
                            <strong id="countReview" style="color:var(--fx-ink)">0</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span><span class="fx-legend-dot is-empty" aria-hidden="true"></span>Unanswered</span>
                            <strong id="countUnanswered" style="color:var(--fx-ink)">0</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Submit Confirmation Modal -->
<div class="modal fade" id="submitExamModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Submit Exam?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">Are you sure you want to submit <strong><?= Html::encode($exam->title) ?></strong>?</p>
                <p class="small text-muted mb-0" id="submitSummaryText">Once submitted, you cannot change your answers.</p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <?= Html::beginForm($submitUrl, 'post', ['id' => 'submitExamForm', 'class' => 'd-inline']) ?>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">Yes, Submit Now</button>
                <?= Html::endForm() ?>
            </div>
        </div>
    </div>
</div>

<?php
$attemptId = (int) $attempt->id;
$remSecJs = $remainingSeconds === null ? 'null' : (int) $remainingSeconds;
$totalQ = count($questions);

$js = <<<JS
(function() {
    var attemptId = {$attemptId};
    var saveUrl = "{$saveUrl}";
    var csrfParam = "{$csrfParam}";
    var csrfToken = "{$csrfToken}";
    var remaining = {$remSecJs};
    var totalQuestions = {$totalQ};
    var currentIndex = 0;

    var slides = document.querySelectorAll('.question-slide');
    var paletteBtns = document.querySelectorAll('.palette-btn');
    var saveStatus = document.getElementById('saveStatus');

    function showQuestion(idx) {
        if (idx < 0 || idx >= totalQuestions) return;
        currentIndex = idx;
        slides.forEach(function(s, i) { s.classList.toggle('d-none', i !== idx); });
        paletteBtns.forEach(function(b, i) { b.classList.toggle('current', i === idx); });
    }

    function updateSummary() {
        var answered = 0, review = 0;
        paletteBtns.forEach(function(b) {
            if (b.classList.contains('review')) review++;
            if (b.classList.contains('answered')) answered++;
        });
        var unanswered = totalQuestions - answered;
        document.getElementById('countAnswered').textContent = answered;
        document.getElementById('countReview').textContent = review;
        document.getElementById('countUnanswered').textContent = unanswered;
        var summaryEl = document.getElementById('submitSummaryText');
        if (summaryEl) {
            summaryEl.textContent = 'Answered: ' + answered + ' / ' + totalQuestions + (unanswered > 0 ? ' (' + unanswered + ' unanswered).' : ' (All answered).');
        }
    }

    function syncAnswer(qid, idx, selectedOption, isMarkedReview) {
        if (saveStatus) {
            saveStatus.className = 'text-muted';
            saveStatus.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i>Saving...';
        }
        var formData = new FormData();
        formData.append(csrfParam, csrfToken);
        formData.append('attempt_id', attemptId);
        formData.append('question_id', qid);
        if (selectedOption !== undefined) formData.append('selected_option', selectedOption);
        if (isMarkedReview !== undefined) formData.append('is_marked_review', isMarkedReview ? '1' : '0');

        fetch(saveUrl, { method: 'POST', body: formData, credentials: 'same-origin' })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.expired) {
                    document.getElementById('submitExamForm').submit();
                    return;
                }
                if (data.ok) {
                    var btn = paletteBtns[idx];
                    if (btn) {
                        btn.classList.toggle('answered', !!data.selected_option);
                        btn.classList.toggle('review', !!data.is_marked_review);
                    }
                    updateSummary();
                    if (saveStatus) {
                        saveStatus.className = 'text-success';
                        saveStatus.innerHTML = '<i class="fa-solid fa-cloud-check me-1"></i>Saved';
                    }
                }
            })
            .catch(function() {
                if (saveStatus) {
                    saveStatus.className = 'text-danger';
                    saveStatus.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-1"></i>Save failed, check connection';
                }
            });
    }

    paletteBtns.forEach(function(btn) {
        btn.addEventListener('click', function() {
            showQuestion(parseInt(btn.getAttribute('data-index'), 10));
        });
    });

    document.querySelectorAll('.btn-prev').forEach(function(btn) {
        btn.addEventListener('click', function() { showQuestion(currentIndex - 1); });
    });
    document.querySelectorAll('.btn-next').forEach(function(btn) {
        btn.addEventListener('click', function() { showQuestion(currentIndex + 1); });
    });

    document.querySelectorAll('.option-radio').forEach(function(radio) {
        radio.addEventListener('change', function() {
            var qid = radio.getAttribute('data-qid');
            var idx = parseInt(radio.getAttribute('data-index'), 10);
            var slide = slides[idx];
            slide.querySelectorAll('.exam-option-card').forEach(function(c) { c.classList.remove('selected'); });
            radio.closest('.exam-option-card').classList.add('selected');
            syncAnswer(qid, idx, radio.value, undefined);
        });
    });

    document.querySelectorAll('.btn-clear-answer').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var qid = btn.getAttribute('data-qid');
            var idx = parseInt(btn.getAttribute('data-index'), 10);
            var slide = slides[idx];
            slide.querySelectorAll('.option-radio').forEach(function(r) { r.checked = false; });
            slide.querySelectorAll('.exam-option-card').forEach(function(c) { c.classList.remove('selected'); });
            syncAnswer(qid, idx, '', undefined);
        });
    });

    document.querySelectorAll('.btn-toggle-review').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var qid = btn.getAttribute('data-qid');
            var idx = parseInt(btn.getAttribute('data-index'), 10);
            var nextState = btn.getAttribute('data-review') !== '1';
            btn.setAttribute('data-review', nextState ? '1' : '0');
            btn.classList.toggle('active', nextState);
            btn.querySelector('span').textContent = nextState ? 'Marked for Review' : 'Mark for Review';
            syncAnswer(qid, idx, undefined, nextState);
        });
    });

    if (remaining !== null) {
        var timerEl = document.getElementById('examTimer');
        function renderTimer() {
            var hrs = Math.floor(remaining / 3600);
            var mins = Math.floor((remaining % 3600) / 60);
            var secs = remaining % 60;
            var txt = (hrs > 0 ? String(hrs).padStart(2, '0') + ':' : '') + String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
            if (timerEl) {
                timerEl.textContent = txt;
                if (remaining <= 60) timerEl.classList.add('text-danger');
            }
        }
        renderTimer();
        var interval = setInterval(function() {
            remaining--;
            if (remaining <= 0) {
                clearInterval(interval);
                renderTimer();
                document.getElementById('submitExamForm').submit();
            } else {
                renderTimer();
            }
        }, 1000);
    }

    updateSummary();
})();
JS;
$this->registerJs($js);
?>
