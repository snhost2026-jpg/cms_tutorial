<?php

use app\modules\employee\models\Employee;
use app\modules\employee\models\EmployeeInfo;
use app\modules\notice\models\Notice;
use app\modules\timetable\models\CoachingTimetable;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\StringHelper;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array|null $dashboard */
/** @var app\modules\employee\models\Employee|null $employee */
/** @var bool $isStaffViewer */

$this->title = 'Employee Dashboard';
$this->params['breadcrumbs'][] = $this->title;

$days = CoachingTimetable::dayOptions();
$todayDay = (int) date('N');
$todayDate = date('Y-m-d');

$empty = static fn(string $icon, string $text): string =>
    '<div class="hx-empty"><span><i class="fa-solid ' . $icon . '"></i></span><p>' . Html::encode($text) . '</p></div>';
?>

<style>
.hx{--hx-pri:#5b3fd9;--hx-pri-d:#4a31b8;--hx-pri-s:#f1eeff;--hx-ink:#1b1b3a;--hx-sub:#6b6a80;--hx-line:#e8e6f0;--hx-soft:#faf8f4;--hx-cream:#fffdf8;--hx-ok:#0e9f6e;--hx-ok-s:#e6f7ef;--hx-warn:#d97706;--hx-warn-s:#fef3e2;--hx-bad:#e11d48;--hx-bad-s:#ffe9ee;--hx-sky:#0284c7;--hx-sky-s:#e6f4fb;--hx-r:20px;--hx-shadow:0 4px 20px rgba(85,68,48,.05),0 1px 3px rgba(27,27,58,.04);color:var(--hx-ink);font-feature-settings:"tnum" 1}
.hx *{box-sizing:border-box}
.hx a{text-decoration:none}
.hx *:focus-visible{outline:2px solid var(--hx-pri);outline-offset:2px}
.hx-top{position:relative;overflow:hidden;display:flex;flex-wrap:wrap;align-items:center;gap:16px 22px;margin-bottom:20px;padding:24px 26px;background:radial-gradient(640px 220px at 95% -15%,rgba(14,159,110,.12),transparent 65%),radial-gradient(520px 220px at 5% 110%,rgba(91,63,217,.10),transparent 60%),linear-gradient(135deg,var(--hx-cream) 0%,#f6f3ff 65%,#eefaf4 100%);border:1px solid #e6e1f2;border-radius:var(--hx-r);box-shadow:var(--hx-shadow)}
.hx-top::after{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(91,63,217,.10) 1px,transparent 1.2px);background-size:20px 20px;mask-image:linear-gradient(120deg,transparent 35%,#000);-webkit-mask-image:linear-gradient(120deg,transparent 35%,#000);pointer-events:none}
.hx-top>*{position:relative;z-index:1}
.hx-av{width:68px;height:68px;border-radius:20px;flex-shrink:0;object-fit:cover;display:grid;place-items:center;color:#fff;font-weight:700;font-size:26px;background:linear-gradient(135deg,#5b3fd9,#8b5cf6);box-shadow:0 8px 20px rgba(91,63,217,.22);border:3px solid #fff}
.hx-hello{display:inline-flex;align-items:center;gap:6px;font-size:11.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--hx-pri);background:#fff;border:1px solid #e6e1f2;padding:3px 10px;border-radius:999px}
.hx-name{font-size:25px;font-weight:700;letter-spacing:-.02em;margin:7px 0 0;line-height:1.2}
.hx-desk-note{margin:6px 0 0;font-size:13.5px;color:#4a4863;font-weight:500}
.hx-meta{display:flex;flex-wrap:wrap;align-items:center;gap:6px 12px;margin-top:10px;font-size:12.5px;color:var(--hx-sub)}
.hx-meta i{margin-right:5px;opacity:.75}
.hx-actions{margin-left:auto;display:flex;flex-wrap:wrap;gap:8px}
.hx-btn{display:inline-flex;align-items:center;gap:8px;padding:9px 16px;border-radius:12px;font-size:13.5px;font-weight:600;color:var(--hx-ink);background:#fff;border:1px solid var(--hx-line);transition:all .18s ease;cursor:pointer}
.hx-btn:hover{color:var(--hx-pri);background:var(--hx-pri-s);border-color:#d9d2ff;transform:translateY(-1px)}
.hx-btn-pri{color:#fff;background:var(--hx-pri);border-color:var(--hx-pri);box-shadow:0 4px 12px rgba(91,63,217,.24)}
.hx-btn-pri:hover{color:#fff;background:var(--hx-pri-d);border-color:var(--hx-pri-d)}
.hx-btn-sm{padding:5px 12px;border-radius:8px;font-size:12.5px}
.hx-pill{display:inline-flex;align-items:center;gap:6px;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;background:#f1f5f9;color:#475569;white-space:nowrap}
.hx-pill.ok{background:var(--hx-ok-s);color:var(--hx-ok)}
.hx-pill.warn{background:var(--hx-warn-s);color:var(--hx-warn)}
.hx-pill.bad{background:var(--hx-bad-s);color:var(--hx-bad)}
.hx-pill.pri{background:var(--hx-pri-s);color:var(--hx-pri)}
.hx-pill .dot{width:6px;height:6px;border-radius:50%;background:currentColor}

.hx-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(215px,1fr));gap:16px;margin-bottom:20px}
.hx-kpi{display:flex;align-items:center;gap:14px;padding:18px;background:#fff;border:1px solid var(--hx-line);border-radius:var(--hx-r);box-shadow:var(--hx-shadow);color:inherit;transition:all .2s ease}
a.hx-kpi:hover{color:inherit;transform:translateY(-2px);border-color:#d9d2ff;box-shadow:0 12px 26px rgba(27,27,58,.08)}
.hx-kpi-arrow{margin-left:auto;color:var(--hx-sub);font-size:12px;opacity:.45;transition:all .18s ease}
a.hx-kpi:hover .hx-kpi-arrow{opacity:1;color:var(--hx-pri);transform:translateX(2px)}
.hx-ico{width:46px;height:46px;border-radius:13px;flex-shrink:0;display:grid;place-items:center;font-size:18px}
.hx-ico.indigo{background:var(--hx-pri-s);color:var(--hx-pri)}
.hx-ico.green{background:var(--hx-ok-s);color:var(--hx-ok)}
.hx-ico.amber{background:var(--hx-warn-s);color:var(--hx-warn)}
.hx-ico.rose{background:var(--hx-bad-s);color:var(--hx-bad)}
.hx-ico.sky{background:var(--hx-sky-s);color:var(--hx-sky)}
.hx-kv{font-size:27px;font-weight:700;line-height:1;letter-spacing:-.02em}
.hx-kl{margin-top:6px;font-size:12.5px;color:var(--hx-sub);line-height:1.3;font-weight:500}
.hx-ring{--p:0;--c:var(--hx-ok);width:54px;height:54px;border-radius:50%;flex-shrink:0;display:grid;place-items:center;background:conic-gradient(var(--c) calc(var(--p)*1%),#eceff6 0)}
.hx-ring::after{content:attr(data-v);width:42px;height:42px;border-radius:50%;background:#fff;display:grid;place-items:center;font-size:11.5px;font-weight:700}

.hx-grid{display:grid;grid-template-columns:minmax(0,1fr);gap:20px;align-items:start}
@media(min-width:1100px){.hx-grid{grid-template-columns:minmax(0,1fr) 348px}}
.hx-side{display:flex;flex-direction:column;gap:20px}
.hx-panel{background:#fff;border:1px solid var(--hx-line);border-radius:var(--hx-r);box-shadow:var(--hx-shadow);overflow:hidden}
.hx-ph{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:16px 20px 0}
.hx-pt{font-size:15px;font-weight:700;margin:0}
.hx-ps{font-size:12px;color:var(--hx-sub)}
.hx-pb{padding:18px 20px 20px}
.hx-tabs{display:flex;flex-wrap:nowrap;gap:4px;padding:8px 16px 0;margin:0;list-style:none;background:var(--hx-soft);border-bottom:1px solid var(--hx-line);overflow-x:auto;scrollbar-width:none}
.hx-tabs::-webkit-scrollbar{display:none}
.hx-tabs .nav-link{position:relative;border:0;border-radius:0;background:none;padding:11px 13px;font-size:13.5px;font-weight:600;color:var(--hx-sub);white-space:nowrap;transition:color .15s}
.hx-tabs .nav-link:hover{color:var(--hx-ink)}
.hx-tabs .nav-link.active{color:var(--hx-pri);background:none}
.hx-tabs .nav-link.active::after{content:"";position:absolute;left:11px;right:11px;bottom:-1px;height:3px;border-radius:3px 3px 0 0;background:var(--hx-pri)}
.hx-tabs .cnt{margin-left:6px;padding:1px 7px;border-radius:999px;font-size:11px;background:#eceaf4;color:var(--hx-sub)}
.hx-tabs .nav-link.active .cnt{background:var(--hx-pri-s);color:var(--hx-pri)}

.hx-list{display:flex;flex-direction:column;gap:10px}
.hx-item{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 14px;padding:14px 16px;background:#fff;border:1px solid var(--hx-line);border-left:4px solid var(--ac,var(--hx-pri));border-radius:14px;transition:all .18s ease}
.hx-item:hover{background:#fafbff;box-shadow:0 8px 20px rgba(15,23,42,.06);transform:translateX(2px)}
.hx-it{font-weight:700;font-size:14.5px;display:flex;flex-wrap:wrap;align-items:center;gap:8px}
.hx-im{margin-top:3px;font-size:12.5px;color:var(--hx-sub)}
.hx-im i{margin-right:5px;opacity:.7}
.hx-im span+span{margin-left:12px}
.hx-time{display:inline-flex;align-items:center;gap:6px;padding:5px 11px;border-radius:10px;background:var(--hx-pri-s);color:var(--hx-pri);font-size:12.5px;font-weight:600;white-space:nowrap}
.hx-end{display:flex;align-items:center;gap:8px;flex-wrap:wrap}

.hx-day{display:grid;grid-template-columns:96px minmax(0,1fr);gap:14px;padding:14px 0;border-bottom:1px dashed var(--hx-line)}
.hx-day:first-child{padding-top:0}.hx-day:last-child{border-bottom:0;padding-bottom:0}
.hx-dn{font-weight:700;font-size:14px}
.hx-dn small{display:block;margin-top:3px;font-size:11px;font-weight:600;color:var(--hx-pri)}
.hx-day.is-today .hx-dn{color:var(--hx-pri)}
.hx-ln{display:grid;grid-template-columns:150px minmax(0,1fr);gap:4px 12px;padding:8px 12px;border-radius:10px;font-size:13px;align-items:center}
.hx-ln+.hx-ln{margin-top:4px}
.hx-day.is-today .hx-ln{background:var(--hx-pri-s)}
.hx-ln .lt{font-weight:600;color:var(--hx-sub);white-space:nowrap}
.hx-ln .ls{font-weight:600}
.hx-ln .lm{grid-column:2;font-size:12px;color:var(--hx-sub)}
@media(max-width:575.98px){.hx-day{grid-template-columns:1fr;gap:8px}.hx-ln{grid-template-columns:1fr}.hx-ln .lm{grid-column:1}}

.hx-tbl{width:100%;border-collapse:collapse;font-size:13px}
.hx-tbl th{padding:0 10px 10px;font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--hx-sub);text-align:left;white-space:nowrap}
.hx-tbl td{padding:12px 10px;border-top:1px solid var(--hx-line);vertical-align:middle}
.hx-tbl tbody tr:hover td{background:#fafbff}
.hx-tbl .r{text-align:right}
.hx-sec{margin:0 0 10px;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--hx-sub)}
.hx-sec:not(:first-child){margin-top:24px}
.hx-scroll{overflow-x:auto}

.hx-bar{height:8px;border-radius:99px;background:#eceff6;overflow:hidden}
.hx-bar>i{display:block;height:100%;border-radius:99px;background:var(--hx-ok)}
.hx-bar.bad>i{background:var(--hx-bad)}
.hx-bar.pri>i{background:var(--hx-pri)}
.hx-arow{margin-bottom:16px}
.hx-arow:last-child{margin-bottom:0}
.hx-arow .t{display:flex;justify-content:space-between;gap:10px;margin-bottom:6px;font-size:13px}

.hx-empty{text-align:center;padding:34px 10px;color:var(--hx-sub);font-size:13px}
.hx-empty span{display:inline-grid;place-items:center;width:54px;height:54px;margin-bottom:10px;border-radius:50%;background:var(--hx-pri-s);color:var(--hx-pri);font-size:20px}
.hx-empty p{margin:0}

.hx-cal-h{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
.hx-cal-t{font-weight:700;font-size:14px}
.hx-ib{width:30px;height:30px;display:inline-grid;place-items:center;border-radius:9px;border:1px solid var(--hx-line);background:#fff;color:var(--hx-sub);font-size:12px;cursor:pointer;transition:all .15s}
.hx-ib:hover{color:var(--hx-pri);border-color:#c7d2fe}
.hx-cal{display:grid;grid-template-columns:repeat(7,1fr);gap:4px;text-align:center}
.hx-cal-w{padding:4px 0 6px;font-size:11px;font-weight:700;color:var(--hx-sub)}
.hx-cal-d{aspect-ratio:1/1;display:grid;place-items:center;border-radius:10px;font-size:12.5px;font-weight:500}
.hx-cal-d.is-today{background:var(--hx-pri);color:#fff;font-weight:700;box-shadow:0 6px 12px rgba(79,70,229,.3)}
.hx-cal-d.is-hol{background:var(--hx-ok-s);color:var(--hx-ok);font-weight:700}
.hx-cal-d.is-off{color:#e11d48}
.hx-legend{display:flex;flex-wrap:wrap;gap:14px;margin-top:14px;font-size:11.5px;color:var(--hx-sub)}
.hx-legend i{display:inline-block;width:9px;height:9px;border-radius:3px;margin-right:6px}
.hx-leg-today{background:var(--hx-pri)}.hx-leg-hol{background:#a7f3d0}.hx-leg-off{background:#fda4af}
.hx-crs.is-past{opacity:.5}

.hx-hol{display:flex;align-items:center;gap:12px;padding:9px 0}
.hx-hol+.hx-hol{border-top:1px solid var(--hx-line)}
.hx-hd{width:46px;flex-shrink:0;padding:5px 0;border-radius:12px;text-align:center;line-height:1.1;background:var(--hx-warn-s);color:var(--hx-warn)}
.hx-hd b{display:block;font-size:17px}.hx-hd small{font-size:10.5px;font-weight:700;text-transform:uppercase}
.hx-hn{font-size:13px;font-weight:600}
.hx-hs{font-size:11.5px;color:var(--hx-sub)}
.hx-more{margin-top:10px;font-size:12.5px}
.hx-more summary{cursor:pointer;color:var(--hx-pri);font-weight:600;list-style:none}
.hx-more summary::-webkit-details-marker{display:none}
.hx-more[open] summary{margin-bottom:6px}

.hx-fee-v{font-size:30px;font-weight:700;letter-spacing:-.02em;line-height:1.1}
.hx-split{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:16px}
.hx-split div{padding:10px 12px;border-radius:12px;background:#f8fafc;font-size:12px;color:var(--hx-sub)}
.hx-split b{display:block;margin-top:2px;font-size:14px;color:var(--hx-ink)}

.hx-crs{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:9px 0;font-size:13px;font-weight:600}
.hx-crs+.hx-crs{border-top:1px solid var(--hx-line)}
.hx-crs-s{max-height:230px;overflow-y:auto}
.hx-main-col{display:flex;flex-direction:column;gap:20px;min-width:0}
.hx-nt-list{display:flex;flex-direction:column;gap:10px}
.hx-nt-item{padding:12px 14px;border:1px solid var(--hx-line);border-radius:14px;background:#fafbff;transition:border-color .15s,background .15s}
.hx-nt-item:hover{border-color:#c7d2fe;background:#fff}
.hx-nt-item.is-pinned{border-left:4px solid var(--hx-pri)}
.hx-nt-top{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;margin-bottom:4px}
.hx-nt-title{font-size:14px;font-weight:700;color:var(--hx-ink);text-decoration:none}
.hx-nt-title:hover{color:var(--hx-pri);text-decoration:underline}
.hx-nt-body{font-size:12.5px;color:var(--hx-sub);line-height:1.45;margin:4px 0 6px}
.hx-nt-meta{display:flex;flex-wrap:wrap;gap:6px 12px;font-size:11.5px;color:var(--hx-sub)}

.hx-pane-in{animation:hxIn .3s ease both}
@keyframes hxIn{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
.hx-top,.hx-kpi,.hx-panel{animation:hxIn .45s ease both}
.hx-kpi:nth-child(2){animation-delay:.05s}.hx-kpi:nth-child(3){animation-delay:.1s}.hx-kpi:nth-child(4){animation-delay:.15s}
@media(prefers-reduced-motion:reduce){.hx *{animation:none!important;transition:none!important}}
@media(max-width:575.98px){.hx-name{font-size:21px}.hx-actions{margin-left:0;width:100%}.hx-pb{padding:16px}}
@media(max-width:575.98px){.hx-kpis{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.hx-kpi{flex-direction:column;align-items:flex-start;gap:10px;padding:14px}.hx-kv{font-size:23px}.hx-av{width:54px;height:54px;border-radius:16px;font-size:21px}}
</style>

<div class="hx hx-employee">
    <?php if (!$dashboard || !$employee): ?>
        <div class="hx-panel">
            <div class="hx-pb">
                <?= $empty('fa-user-tie', 'No active employee profile found. Once an employee record is created and linked to your account, your overview, schedule and activity will appear here.') ?>
            </div>
        </div>
    <?php else: ?>
        <?php
        $info = $dashboard['info'];
        $stats = $dashboard['stats'];
        $fullName = $info ? $info->fullName : ('Employee #' . $employee->emp_master_id);
        $initials = strtoupper(substr(trim($fullName), 0, 1) ?: 'E');
        $isActive = (int) $employee->is_status === Employee::STATUS_ACTIVE;
        $holidays = $dashboard['holidays'] ?? [];
        $coursesSummary = $dashboard['coursesSummary'] ?? [];
        $notices = $dashboard['notices'] ?? [];
        $canPostNotice = !Yii::$app->user->isGuest && Notice::canAddNotice((int) Yii::$app->user->id);
        $profileUrl = $isStaffViewer
            ? ['/site/employee-profile', 'id' => $employee->emp_master_id]
            : ['/site/employee-profile'];

        $hour = (int) date('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

        $upcoming = array_values(array_filter($holidays, static fn($h) => $h['date'] >= $todayDate));
        usort($upcoming, static fn($a, $b) => strcmp($a['date'], $b['date']));
        $nextHolidays = array_slice($upcoming, 0, 3);
        $todayCount = count($dashboard['todayClasses'] ?? []);
        $assignedCount = count($dashboard['assignedClasses'] ?? []);
        $deskNote = $todayCount > 0
            ? $todayCount . ' class(es) on your teaching planner today across ' . (int) $stats['studentsTaught'] . ' student(s).'
            : 'A lighter day on your planner — great time to prep lessons or review exams.';
        ?>

        <!-- HEADER -->
        <header class="hx-top">
            <div class="hx-av"><?= Html::encode($initials) ?></div>
            <div>
                <div class="hx-hello"><i class="fa-solid fa-mug-hot" aria-hidden="true"></i><?= Html::encode($greeting) ?> · <?= date('l, d M Y') ?></div>
                <h1 class="hx-name"><?= Html::encode($fullName) ?></h1>
                <p class="hx-desk-note"><?= Html::encode($deskNote) ?></p>
                <div class="hx-meta">
                    <span><i class="fa-solid fa-briefcase"></i><?= Html::encode($info && $info->designation ? $info->designation : 'Staff Member') ?></span>
                    <?php if ($info && $info->department): ?>
                        <span><i class="fa-solid fa-building"></i><?= Html::encode($info->department) ?></span>
                    <?php endif; ?>
                    <span><i class="fa-solid fa-id-badge"></i><?= Html::encode($info && $info->employee_code ? $info->employee_code : ('#' . $employee->emp_master_id)) ?></span>
                    <?php if ($info && $info->emp_mobile_no): ?>
                        <span><i class="fa-solid fa-phone"></i><?= Html::encode($info->emp_mobile_no) ?></span>
                    <?php endif; ?>
                    <?php if ($info && $info->emp_email_id): ?>
                        <span><i class="fa-solid fa-envelope"></i><?= Html::encode($info->emp_email_id) ?></span>
                    <?php endif; ?>
                    <?php if ($info && $info->emp_joining_date): ?>
                        <span><i class="fa-solid fa-calendar-plus"></i>Joined <?= Html::encode(Yii::$app->formatter->asDate($info->emp_joining_date)) ?></span>
                    <?php endif; ?>
                    <span class="hx-pill <?= $isActive ? 'ok' : '' ?>"><span class="dot"></span><?= Html::encode(Employee::getStatusOptions()[$employee->is_status] ?? '-') ?></span>
                </div>
            </div>
            <div class="hx-actions">
                <?= Html::a('<i class="fa-solid fa-id-card"></i> My Profile', $profileUrl, ['class' => 'hx-btn']) ?>
                <?= Html::a('<i class="fa-solid fa-file-pen"></i> Online Exams', ['/exam/exam/index'], ['class' => 'hx-btn hx-btn-pri']) ?>
            </div>
        </header>

        <!-- KPIs -->
        <section class="hx-kpis">
            <div class="hx-kpi">
                <div class="hx-ico indigo"><i class="fa-solid fa-chalkboard-user"></i></div>
                <div>
                    <div class="hx-kv"><?= (int) $stats['todayClasses'] ?></div>
                    <div class="hx-kl">Classes today</div>
                </div>
            </div>
            <div class="hx-kpi">
                <div class="hx-ico sky"><i class="fa-solid fa-calendar-week"></i></div>
                <div>
                    <div class="hx-kv"><?= (int) $stats['weeklyClasses'] ?></div>
                    <div class="hx-kl">Weekly slots · <?= Html::encode((string) $stats['weeklyHours']) ?>h</div>
                </div>
            </div>
            <div class="hx-kpi">
                <div class="hx-ico green"><i class="fa-solid fa-layer-group"></i></div>
                <div>
                    <div class="hx-kv"><?= (int) $stats['assignedSubjects'] ?></div>
                    <div class="hx-kl">Assigned sections · <?= (int) $stats['studentsTaught'] ?> students</div>
                </div>
            </div>
            <a class="hx-kpi" href="<?= Url::to(['/exam/exam/index']) ?>">
                <div class="hx-ico amber"><i class="fa-solid fa-file-circle-check"></i></div>
                <div>
                    <div class="hx-kv"><?= (int) $stats['examsCreated'] ?></div>
                    <div class="hx-kl">Exams created</div>
                </div>
                <i class="fa-solid fa-arrow-right hx-kpi-arrow" aria-hidden="true"></i>
            </a>
        </section>

        <div class="hx-grid">
            <!-- MAIN -->
            <div class="hx-main-col">
            <main class="hx-panel">
                <ul class="nav hx-tabs" role="tablist">
                    <li><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#hx-today" type="button">Today<span class="cnt"><?= $todayCount ?></span></button></li>
                    <li><button class="nav-link" data-bs-toggle="tab" data-bs-target="#hx-assigned" type="button">Assigned<span class="cnt"><?= $assignedCount ?></span></button></li>
                    <li><button class="nav-link" data-bs-toggle="tab" data-bs-target="#hx-week" type="button">Weekly timetable</button></li>
                    <li><button class="nav-link" data-bs-toggle="tab" data-bs-target="#hx-att" type="button">Attendance log</button></li>
                </ul>

                <div class="hx-pb tab-content">
                    <!-- Today -->
                    <div class="tab-pane fade show active" id="hx-today">
                        <?php if (empty($dashboard['todayClasses'])): ?>
                            <?= $empty('fa-mug-hot', 'No classes scheduled for ' . ($days[$todayDay] ?? 'today') . '. Enjoy the free time!') ?>
                        <?php else: ?>
                            <div class="hx-list">
                                <?php foreach ($dashboard['todayClasses'] as $slot): ?>
                                    <?php $meta = CoachingTimetable::classTypeMeta($slot->class_type); ?>
                                    <div class="hx-item" style="--ac: <?= Html::encode($meta['accent']) ?>;">
                                        <div>
                                            <div class="hx-it">
                                                <?= Html::encode($slot->subject ? $slot->subject->name : ('Subject #' . $slot->subject_id)) ?>
                                                <span class="badge border <?= $meta['badge'] ?>"><?= Html::encode($slot->class_type) ?></span>
                                            </div>
                                            <div class="hx-im">
                                                <?= Html::encode($slot->course ? $slot->course->name : '') ?>
                                                <?= $slot->batch ? (' · ' . Html::encode($slot->batch->name)) : '' ?>
                                                <?= $slot->section ? (' · ' . Html::encode($slot->section->name)) : '' ?>
                                            </div>
                                        </div>
                                        <div class="hx-end">
                                            <span class="hx-time"><i class="fa-regular fa-clock"></i><?= Html::encode($slot->getFormattedTimeRange()) ?></span>
                                            <?php if ($slot->section_id): ?>
                                                <?= Html::a('<i class="fa-solid fa-user-check"></i> Mark', [
                                                    '/academic/attendance/index',
                                                    'section_id' => $slot->section_id,
                                                    'subject_id' => $slot->subject_id,
                                                    'date' => $todayDate,
                                                ], ['class' => 'hx-btn hx-btn-pri hx-btn-sm']) ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Assigned -->
                    <div class="tab-pane fade" id="hx-assigned">
                        <?php if (empty($dashboard['assignedClasses'])): ?>
                            <?= $empty('fa-book-open', 'No subject assignments linked yet.') ?>
                        <?php else: ?>
                            <div class="hx-list">
                                <?php foreach ($dashboard['assignedClasses'] as $item): ?>
                                    <?php $asgn = $item['assignment']; $sub = $item['subject']; ?>
                                    <div class="hx-item">
                                        <div>
                                            <div class="hx-it">
                                                <?= Html::encode($sub ? $sub->name : $asgn->subject_code) ?>
                                                <span class="hx-pill"><?= Html::encode($asgn->subject_code) ?></span>
                                            </div>
                                            <div class="hx-im">
                                                <?= Html::encode($asgn->course ? $asgn->course->name : '-') ?>
                                                · <?= Html::encode($asgn->batch ? $asgn->batch->name : '-') ?>
                                                / <?= Html::encode($asgn->section ? $asgn->section->name : '-') ?>
                                            </div>
                                        </div>
                                        <div class="hx-end">
                                            <span class="hx-pill pri"><i class="fa-solid fa-users"></i><?= (int) $item['studentCount'] ?> students</span>
                                            <?php if ($sub): ?>
                                                <?= Html::a('Attendance', [
                                                    '/academic/attendance/index',
                                                    'section_id' => $asgn->section_id,
                                                    'subject_id' => $sub->id,
                                                    'date' => $todayDate,
                                                ], ['class' => 'hx-btn hx-btn-sm']) ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Week -->
                    <div class="tab-pane fade" id="hx-week">
                        <?php $anySlot = false; ?>
                        <?php foreach ($days as $dNum => $dName): ?>
                            <?php $daySlots = $dashboard['weeklyByDay'][$dNum] ?? []; ?>
                            <?php if (empty($daySlots)) { continue; } ?>
                            <?php $anySlot = true; ?>
                            <div class="hx-day <?= $dNum === $todayDay ? 'is-today' : '' ?>">
                                <div class="hx-dn"><?= Html::encode($dName) ?><?= $dNum === $todayDay ? '<small>Today</small>' : '' ?></div>
                                <div>
                                    <?php foreach ($daySlots as $slot): ?>
                                        <div class="hx-ln">
                                            <span class="lt"><?= Html::encode($slot->getFormattedTimeRange()) ?></span>
                                            <span class="ls"><?= Html::encode($slot->subject ? $slot->subject->name : ('#' . $slot->subject_id)) ?></span>
                                            <span class="lm">
                                                <?= Html::encode(($slot->batch ? $slot->batch->name : '-') . ($slot->section ? (' / ' . $slot->section->name) : '')) ?>
                                                <?= $slot->room_id ? (' · Room #' . (int) $slot->room_id) : '' ?>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php if (!$anySlot): ?>
                            <?= $empty('fa-calendar-xmark', 'No weekly timetable slots assigned yet.') ?>
                        <?php endif; ?>
                    </div>

                    <!-- Attendance log -->
                    <div class="tab-pane fade" id="hx-att">
                        <?php if (empty($dashboard['recentMarkedSessions'])): ?>
                            <?= $empty('fa-clipboard-check', 'No attendance sessions recorded yet.') ?>
                        <?php else: ?>
                            <div class="hx-scroll">
                                <table class="hx-tbl">
                                    <thead>
                                        <tr><th>Date</th><th>Section</th><th>Subject</th><th class="r">Summary</th></tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($dashboard['recentMarkedSessions'] as $sess): ?>
                                            <tr>
                                                <td class="fw-semibold text-nowrap"><?= Html::encode($sess['attendance_date']) ?></td>
                                                <td><?= Html::encode($sess['section_name'] ?: ('Section #' . $sess['section_id'])) ?></td>
                                                <td><?= Html::encode($sess['subject_name'] ?: ('Subject #' . $sess['subject_id'])) ?></td>
                                                <td class="r text-nowrap">
                                                    <span class="hx-pill ok">P <?= (int) $sess['present_count'] ?></span>
                                                    <span class="hx-pill bad">A <?= (int) $sess['absent_count'] ?></span>
                                                    <span class="hx-pill">Total <?= (int) $sess['total_count'] ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>

            <section class="hx-panel" id="hxNoticeBoard">
                <div class="hx-ph">
                    <div class="d-flex align-items-center gap-2">
                        <h3 class="hx-pt"><i class="fa-solid fa-bullhorn me-2" style="color:var(--hx-pri);" aria-hidden="true"></i>Notice Board</h3>
                        <span class="hx-pill"><?= count($notices) ?></span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <?php if ($canPostNotice): ?>
                            <?= Html::a('<i class="fa-solid fa-plus" aria-hidden="true"></i> Post notice', ['/notice/notice/create'], ['class' => 'hx-btn hx-btn-sm hx-btn-pri']) ?>
                        <?php endif; ?>
                        <?= Html::a('View all <i class="fa-solid fa-arrow-right ms-1" aria-hidden="true"></i>', ['/notice/notice/index'], ['class' => 'hx-btn hx-btn-sm']) ?>
                    </div>
                </div>
                <div class="hx-pb">
                    <?php if (empty($notices)): ?>
                        <?= $empty('fa-bullhorn', 'No notices posted right now.') ?>
                    <?php else: ?>
                        <div class="hx-nt-list">
                            <?php foreach ($notices as $notice): ?>
                                <?php
                                $priTone = $notice->priority === Notice::PRIORITY_URGENT ? 'bad' : ($notice->priority === Notice::PRIORITY_IMPORTANT ? 'warn' : '');
                                $dateRaw = $notice->published_at ?: date('Y-m-d H:i:s', (int) $notice->created_at);
                                ?>
                                <article class="hx-nt-item<?= ((int) $notice->is_pinned === 1) ? ' is-pinned' : '' ?>">
                                    <div class="hx-nt-top">
                                        <?= Html::a(Html::encode($notice->title), ['/notice/notice/view', 'id' => $notice->id], ['class' => 'hx-nt-title']) ?>
                                        <span class="d-flex flex-wrap gap-1">
                                            <?php if ((int) $notice->is_pinned === 1): ?>
                                                <span class="hx-pill pri"><i class="fa-solid fa-thumbtack" aria-hidden="true"></i>Pinned</span>
                                            <?php endif; ?>
                                            <span class="hx-pill <?= $priTone ?>"><?= Html::encode($notice->priorityLabel()) ?></span>
                                        </span>
                                    </div>
                                    <p class="hx-nt-body"><?= Html::encode(StringHelper::truncateWords(strip_tags($notice->body), 24)) ?></p>
                                    <div class="hx-nt-meta">
                                        <span><i class="fa-solid fa-user-pen me-1" aria-hidden="true"></i><?= Html::encode($notice->getSenderName()) ?> (<?= Html::encode($notice->getSenderRoleLabel()) ?>)</span>
                                        <span><i class="fa-regular fa-clock me-1" aria-hidden="true"></i><?= Html::encode(date('d M Y', strtotime($dateRaw))) ?></span>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
            </div>

            <!-- SIDEBAR -->
            <aside class="hx-side">
                <section class="hx-panel">
                    <div class="hx-pb">
                        <div class="hx-cal-h">
                            <span class="hx-cal-t" id="hxCalTitle"></span>
                            <span class="d-flex gap-1">
                                <button type="button" class="hx-ib" id="hxCalPrev" aria-label="Previous month"><i class="fa-solid fa-chevron-left"></i></button>
                                <button type="button" class="hx-ib" id="hxCalToday" aria-label="Today"><i class="fa-solid fa-circle-dot"></i></button>
                                <button type="button" class="hx-ib" id="hxCalNext" aria-label="Next month"><i class="fa-solid fa-chevron-right"></i></button>
                            </span>
                        </div>
                        <div class="hx-cal" id="hxCalGrid"></div>
                        <div class="hx-legend">
                            <span><i class="hx-leg-today"></i>Today</span>
                            <span><i class="hx-leg-hol"></i>Holiday</span>
                            <span><i class="hx-leg-off"></i>Weekly off</span>
                        </div>
                    </div>
                </section>

                <section class="hx-panel">
                    <div class="hx-ph">
                        <h3 class="hx-pt">Upcoming holidays</h3>
                        <span class="hx-ps"><?= date('Y') ?></span>
                    </div>
                    <div class="hx-pb">
                        <?php if (empty($nextHolidays)): ?>
                            <div class="hx-ps">No upcoming holidays configured.</div>
                        <?php else: ?>
                            <?php foreach ($nextHolidays as $h): ?>
                                <div class="hx-hol">
                                    <div class="hx-hd"><b><?= date('d', strtotime($h['date'])) ?></b><small><?= date('M', strtotime($h['date'])) ?></small></div>
                                    <div>
                                        <div class="hx-hn"><?= Html::encode($h['name']) ?></div>
                                        <div class="hx-hs"><?= date('l', strtotime($h['date'])) ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if (!empty($holidays)): ?>
                            <details class="hx-more">
                                <summary>View full list (<?= count($holidays) ?>)</summary>
                                <div class="hx-crs-s">
                                    <?php foreach ($holidays as $h): ?>
                                        <div class="hx-crs<?= $h['date'] < $todayDate ? ' is-past' : '' ?>">
                                            <span><?= Html::encode($h['name']) ?></span>
                                            <span class="hx-hs text-nowrap"><?= Html::encode(date('d M', strtotime($h['date']))) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </details>
                        <?php endif; ?>
                    </div>
                </section>

                <?php if (!empty($coursesSummary)): ?>
                    <section class="hx-panel">
                        <div class="hx-ph">
                            <h3 class="hx-pt">Courses</h3>
                            <span class="hx-pill"><?= count($coursesSummary) ?> active</span>
                        </div>
                        <div class="hx-pb">
                            <div class="hx-crs-s">
                                <?php foreach ($coursesSummary as $course): ?>
                                    <div class="hx-crs">
                                        <span><?= Html::encode($course['name']) ?></span>
                                        <span class="hx-pill pri"><i class="fa-solid fa-users"></i><?= (int) $course['students'] ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>
            </aside>
        </div>
    <?php endif; ?>
</div>

<?php if ($dashboard && $employee): ?>
<?php
$holidayDatesJson = Json::encode(array_column($dashboard['holidays'] ?? [], 'name', 'date'));
$js = <<<JS
(function() {
    var holidays = {$holidayDatesJson};
    var now = new Date();
    var vy = now.getFullYear(), vm = now.getMonth();
    var names = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    var grid = document.getElementById('hxCalGrid');
    var title = document.getElementById('hxCalTitle');
    if (!grid || !title) return;

    function esc(s) { return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/"/g,'&quot;'); }

    function render(y, m) {
        title.textContent = names[m] + ' ' + y;
        var h = '';
        ['S','M','T','W','T','F','S'].forEach(function(d) { h += '<div class="hx-cal-w">' + d + '</div>'; });
        var first = new Date(y, m, 1).getDay();
        var dim = new Date(y, m + 1, 0).getDate();
        for (var i = 0; i < first; i++) { h += '<div></div>'; }
        for (var d = 1; d <= dim; d++) {
            var key = y + '-' + String(m + 1).padStart(2, '0') + '-' + String(d).padStart(2, '0');
            var dow = new Date(y, m, d).getDay();
            var hn = holidays[key] || '';
            var cls = 'hx-cal-d';
            if (y === now.getFullYear() && m === now.getMonth() && d === now.getDate()) cls += ' is-today';
            else if (hn) cls += ' is-hol';
            else if (dow === 0) cls += ' is-off';
            h += '<div class="' + cls + '"' + (hn ? ' title="' + esc(hn) + '"' : '') + '>' + d + '</div>';
        }
        grid.innerHTML = h;
    }

    document.getElementById('hxCalPrev').addEventListener('click', function() { vm--; if (vm < 0) { vm = 11; vy--; } render(vy, vm); });
    document.getElementById('hxCalNext').addEventListener('click', function() { vm++; if (vm > 11) { vm = 0; vy++; } render(vy, vm); });
    document.getElementById('hxCalToday').addEventListener('click', function() { vy = now.getFullYear(); vm = now.getMonth(); render(vy, vm); });
    render(vy, vm);
})();
JS;
$this->registerJs($js);
?>
<?php endif; ?>