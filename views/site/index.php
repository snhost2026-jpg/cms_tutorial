<?php

use app\components\AccessHelper;
use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $dashboard */

$this->title = 'Dashboard';
$this->params['breadcrumbs'] = [];

$can = static function (array $route): bool {
    if (Yii::$app->user->isGuest) {
        return false;
    }
    if (Yii::$app->user->can('SuperAdmin') || Yii::$app->user->can('admin')) {
        return true;
    }
    return AccessHelper::checkRoute('/' . ltrim((string) $route[0], '/'));
};

$d = array_replace([
    'kpis' => [],
    'feeTrend' => ['summary' => ['collected' => 0, 'billed' => 0], 'months' => []],
    'attendance' => ['present' => 0, 'absent' => 0, 'late' => 0, 'classesRunning' => 0, 'examsToday' => 0],
    'funnel' => [],
    'courses' => [],
    'attention' => [],
    'payments' => [],
    'activity' => [],
], is_array($dashboard ?? null) ? $dashboard : []);

$inr = static function ($v): string {
    $v = (float) $v;
    $t = static fn(float $n): string => rtrim(rtrim(number_format($n, 2), '0'), '.');
    if ($v >= 1e7) { return '₹' . $t($v / 1e7) . ' Cr'; }
    if ($v >= 1e5) { return '₹' . $t($v / 1e5) . ' L'; }
    return '₹' . number_format($v);
};
$fmtValue = static fn($v, string $f) => $f === 'money' ? $inr($v) : ($f === 'percent' ? round((float) $v, 1) . '%' : number_format((float) $v));

$hour = (int) date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$username = Yii::$app->user->isGuest ? 'Guest' : Yii::$app->user->identity->username;

$att = $d['attendance'];
$attSum = (int) $att['present'] + (int) $att['absent'] + (int) $att['late'];
if ($attSum > 0) {
    $pPct = round($att['present'] / $attSum * 100, 1);
    $aPct = round($att['absent'] / $attSum * 100, 1);
    $donut = sprintf('conic-gradient(var(--dx-ok) 0 %1$s%%, var(--dx-bad) %1$s%% %2$s%%, var(--dx-warn) %2$s%% 100%%)', $pPct, $pPct + $aPct);
} else {
    $pPct = 0.0;
    $donut = '#e2e8f0';
}

$months = $d['feeTrend']['months'] ?? [];
$chartMax = $months ? max(1, max(array_map(static fn($m) => max($m['billed'], $m['collected']), $months))) : 1;
$rate = ($d['feeTrend']['summary']['billed'] ?? 0) > 0
    ? round($d['feeTrend']['summary']['collected'] / $d['feeTrend']['summary']['billed'] * 100)
    : 0;

$funnelMax = max(1, (int) ($d['funnel'][0]['count'] ?? 1));
$courseMax = max(1, max(array_column($d['courses'], 'students') ?: [1]));

$quick = [
    ['New admission', 'user-plus', ['/admission/application/index']],
    ['Collect fee', 'indian-rupee-sign', ['/fees/default/index']],
    ['Mark attendance', 'user-check', ['/academic/attendance/index']],
    ['Create exam', 'file-pen', ['/exam/exam/index']],
];
?>

<style>
.dx{--dx-pri:#5b3fd9;--dx-pri-d:#4a31b8;--dx-ink:#1b1b3a;--dx-sub:#6b6a80;--dx-line:#e8e6f0;--dx-soft:#faf8f4;--dx-cream:#fffdf8;--dx-ok:#0e9f6e;--dx-ok-s:#e6f7ef;--dx-warn:#d97706;--dx-warn-s:#fef3e2;--dx-bad:#e11d48;--dx-bad-s:#ffe9ee;--dx-sky:#0284c7;--dx-sky-s:#e6f4fb;--dx-pri-s:#f1eeff;--dx-r:20px;--dx-shadow:0 4px 20px rgba(85,68,48,.05),0 1px 3px rgba(27,27,58,.04);color:var(--dx-ink);font-feature-settings:"tnum" 1}
.dx *{box-sizing:border-box}.dx a{text-decoration:none;color:inherit}.dx h1,.dx h3,.dx p,.dx ol,.dx ul{margin:0;padding:0}
.dx *:focus-visible{outline:2px solid var(--dx-pri);outline-offset:2px}
.dx-hero{position:relative;overflow:hidden;border-radius:var(--dx-r);margin-bottom:22px;color:var(--dx-ink);background:radial-gradient(720px 260px at 92% -15%,rgba(251,191,36,.16),transparent 62%),radial-gradient(560px 240px at 5% 115%,rgba(91,63,217,.10),transparent 60%),linear-gradient(135deg,var(--dx-cream) 0%,#f5f2ff 60%,#eef8ff 100%);border:1px solid #e6e1f2;box-shadow:var(--dx-shadow)}
.dx-hero::after{content:"";position:absolute;inset:0;background-image:radial-gradient(rgba(91,63,217,.10) 1px,transparent 1.3px);background-size:20px 20px;mask-image:linear-gradient(110deg,transparent 30%,#000);-webkit-mask-image:linear-gradient(110deg,transparent 30%,#000);pointer-events:none}
.dx-hero-in{position:relative;z-index:1;display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:22px;padding:26px 28px}
.dx-eyebrow{display:inline-flex;align-items:center;gap:8px;font-size:11.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--dx-pri);background:#fff;border:1px solid #e6e1f2;padding:4px 11px;border-radius:999px}
.dx-eyebrow::before{content:"";width:7px;height:7px;border-radius:50%;background:var(--dx-ok);box-shadow:0 0 0 3px rgba(14,159,110,.20)}
.dx-hero h1{margin:10px 0 6px;font-size:26px;font-weight:700;letter-spacing:-.025em;line-height:1.2;color:var(--dx-ink)}
.dx-hero p{font-size:13.5px;color:var(--dx-sub);font-weight:500}
.dx-quick{display:flex;flex-wrap:wrap;gap:9px}
.dx-quick a{display:inline-flex;align-items:center;gap:8px;padding:10px 15px;border-radius:12px;font-size:13px;font-weight:600;color:var(--dx-ink);background:#fff;border:1px solid var(--dx-line);box-shadow:0 1px 2px rgba(27,27,58,.04);transition:all .18s ease}
.dx-quick a i{color:var(--dx-pri)}
.dx-quick a:hover{background:var(--dx-pri);color:#fff;border-color:var(--dx-pri);transform:translateY(-2px);box-shadow:0 8px 18px rgba(91,63,217,.22)}
.dx-quick a:hover i{color:#fff}
.dx-card{background:#fff;border:1px solid var(--dx-line);border-radius:var(--dx-r);padding:20px;box-shadow:var(--dx-shadow);animation:dxIn .45s ease both}
.dx-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(235px,1fr));gap:16px;margin-bottom:20px}
.dx-kpi{position:relative;overflow:hidden;display:block;transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease}
a.dx-kpi:hover{transform:translateY(-3px);border-color:#d9d2ff;box-shadow:0 12px 28px rgba(27,27,58,.09)}
.dx-kpi-top{display:flex;justify-content:space-between;align-items:center}
.dx-kpi-arrow{color:var(--dx-sub);font-size:12px;opacity:0;transform:translateX(-4px);transition:all .18s ease}
a.dx-kpi:hover .dx-kpi-arrow{opacity:1;transform:translateX(0);color:var(--dx-pri)}
.dx-ico{width:42px;height:42px;border-radius:12px;display:grid;place-items:center;font-size:17px;flex-shrink:0}
.dx-ico.sm{width:36px;height:36px;border-radius:10px;font-size:14px}
.dx-ico.indigo{background:var(--dx-pri-s);color:var(--dx-pri)}.dx-ico.green{background:var(--dx-ok-s);color:var(--dx-ok)}.dx-ico.amber{background:var(--dx-warn-s);color:var(--dx-warn)}.dx-ico.rose{background:var(--dx-bad-s);color:var(--dx-bad)}.dx-ico.sky{background:var(--dx-sky-s);color:var(--dx-sky)}
.dx-kpi-v{margin-top:16px;font-size:29px;font-weight:700;letter-spacing:-.025em;line-height:1}
.dx-kpi-l{margin-top:6px;font-size:13px;color:var(--dx-sub);font-weight:600}
.dx-kpi-f{margin-top:12px;padding-top:10px;border-top:1px dashed var(--dx-line);font-size:12px;color:var(--dx-sub)}
.dx-grid{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:20px}
.dx-grid>.c4,.dx-grid>.c8{grid-column:span 12}
@media(min-width:768px){.dx-grid>.c4{grid-column:span 6}}
@media(min-width:1200px){.dx-grid>.c4{grid-column:span 4}.dx-grid>.c8{grid-column:span 8}}
.dx-ph{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:16px}
.dx-ph h3{font-size:15.5px;font-weight:700;letter-spacing:-.01em}
.dx-sub{font-size:12px;color:var(--dx-sub)}
.dx-link{display:inline-flex;align-items:center;gap:5px;font-size:12.5px;font-weight:600;color:var(--dx-pri);padding:5px 11px;border-radius:9px;background:var(--dx-pri-s);transition:background .15s}.dx-link:hover{background:#e0e7ff}
.dx-legend{display:flex;gap:14px;font-size:12px;color:var(--dx-sub)}.dx-legend i{display:inline-block;width:10px;height:10px;border-radius:3px;margin-right:6px}
.dx-leg-billed{background:#c7d2fe}.dx-leg-col{background:#4f46e5}.dx-leg-ok{background:var(--dx-ok)}.dx-leg-bad{background:var(--dx-bad)}.dx-leg-warn{background:var(--dx-warn)}
.dx-summary{display:flex;flex-wrap:wrap;gap:12px 28px;margin-bottom:18px;padding:12px 16px;border-radius:12px;background:var(--dx-soft);border:1px solid var(--dx-line)}
.dx-summary b{display:block;font-size:21px;letter-spacing:-.02em}.dx-summary small{font-size:11.5px;color:var(--dx-sub);font-weight:600}.dx-ok{color:var(--dx-ok)}
.dx-bars{display:grid;grid-auto-flow:column;grid-auto-columns:1fr;gap:10px;height:220px;padding-top:6px;background:repeating-linear-gradient(to bottom,transparent 0,transparent calc(25% - 1px),var(--dx-line) calc(25% - 1px),var(--dx-line) 25%);background-size:100% calc(100% - 26px);background-repeat:no-repeat}
.dx-bcol{display:flex;flex-direction:column;justify-content:flex-end;align-items:center;min-width:0}
.dx-bpair{display:flex;align-items:flex-end;justify-content:center;gap:5px;width:100%;height:calc(100% - 26px)}
.dx-bpair i{display:block;width:min(24px,38%);border-radius:999px 999px 4px 4px;transform-origin:bottom;animation:dxGrow .7s cubic-bezier(.2,.8,.2,1) both;transition:filter .15s}
.dx-bpair i:hover{filter:brightness(1.1)}
.dx-bpair .b1{background:#c7d2fe}.dx-bpair .b2{background:linear-gradient(180deg,#6366f1,#4338ca);animation-delay:.08s}
.dx-bcol span{height:26px;line-height:26px;font-size:12px;color:var(--dx-sub);font-weight:600}
.dx-donut-wrap{display:flex;align-items:center;gap:22px;flex-wrap:wrap}
.dx-donut{width:132px;height:132px;border-radius:50%;display:grid;place-items:center;flex-shrink:0;box-shadow:inset 0 0 0 1px rgba(27,27,58,.04)}
.dx-donut>div{width:96px;height:96px;border-radius:50%;background:#fff;display:grid;place-content:center;text-align:center;box-shadow:0 2px 8px rgba(27,27,58,.06)}
.dx-donut b{font-size:23px;letter-spacing:-.02em;line-height:1}.dx-donut small{font-size:11px;color:var(--dx-sub);font-weight:600}
.dx-dl{list-style:none;flex:1;min-width:130px}
.dx-dl li{display:flex;align-items:center;gap:9px;padding:7px 0;font-size:13px;color:var(--dx-sub)}
.dx-dl li+li{border-top:1px solid var(--dx-line)}.dx-dl i{width:9px;height:9px;border-radius:3px}.dx-dl b{margin-left:auto;color:var(--dx-ink)}
.dx-mini{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:18px}
.dx-mini div{padding:12px;border-radius:12px;background:var(--dx-soft);border:1px solid var(--dx-line);font-size:12px;color:var(--dx-sub);display:flex;flex-direction:column;gap:2px}
.dx-mini i{color:var(--dx-pri);margin-bottom:4px}.dx-mini b{font-size:20px;color:var(--dx-ink)}
.dx-frow+.dx-frow,.dx-rrow+.dx-rrow{margin-top:15px}
.dx-frow .t,.dx-rrow .t{display:flex;justify-content:space-between;gap:10px;margin-bottom:7px;font-size:13px}.dx-frow small{display:block;margin-top:5px;font-size:11.5px;color:var(--dx-sub)}
.dx-track{height:9px;border-radius:99px;background:#eef0f7;overflow:hidden}
.dx-track i{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,#6366f1,#4338ca);transform-origin:left;animation:dxGrowX .8s cubic-bezier(.2,.8,.2,1) both}
.dx-arow{display:flex;align-items:center;gap:12px;padding:11px 12px;margin:0 -12px;border-radius:12px;transition:background .15s}
.dx-arow:hover{background:var(--dx-soft)}.dx-arow+.dx-arow{margin-top:2px}
.dx-arow .grow{flex:1;min-width:0}.dx-arow b{display:block;font-size:13.5px}.dx-arow small{display:block;font-size:12px;color:var(--dx-sub)}
.dx-count{min-width:34px;padding:3px 10px;border-radius:999px;text-align:center;font-size:12.5px;font-weight:700}
.dx-count.indigo{background:var(--dx-pri-s);color:var(--dx-pri)}.dx-count.green{background:var(--dx-ok-s);color:var(--dx-ok)}.dx-count.amber{background:var(--dx-warn-s);color:var(--dx-warn)}.dx-count.rose{background:var(--dx-bad-s);color:var(--dx-bad)}.dx-count.sky{background:var(--dx-sky-s);color:var(--dx-sky)}
.dx-scroll{overflow-x:auto;margin:0 -20px;padding:0 20px}.dx-tbl{width:100%;border-collapse:collapse;font-size:13px}
.dx-tbl th{padding:10px 10px;background:var(--dx-soft);border-top:1px solid var(--dx-line);border-bottom:1px solid var(--dx-line);font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--dx-sub);text-align:left;white-space:nowrap}
.dx-tbl td{padding:12px 10px;border-bottom:1px solid var(--dx-line);vertical-align:middle;white-space:nowrap}
.dx-tbl tbody tr:last-child td{border-bottom:0}
.dx-tbl tbody tr:hover td{background:#faf9ff}.dx-tbl .r{text-align:right}.dx-tbl small{display:block;color:var(--dx-sub);font-size:11.5px}.dx-tbl .mono{font-family:ui-monospace,Menlo,monospace;font-weight:600;color:var(--dx-pri)}.dx-tbl .muted{color:var(--dx-sub)}
.dx-pill{display:inline-flex;align-items:center;gap:6px;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;background:#f1f5f9;color:#475569}
.dx-pill.ok{background:var(--dx-ok-s);color:var(--dx-ok)}.dx-pill.warn{background:var(--dx-warn-s);color:var(--dx-warn)}.dx-pill.bad{background:var(--dx-bad-s);color:var(--dx-bad)}.dx-pill .dot{width:6px;height:6px;border-radius:50%;background:currentColor}
.dx-feed{list-style:none;position:relative}
.dx-feed li{display:flex;gap:12px;position:relative;padding-bottom:18px}
.dx-feed li:last-child{padding-bottom:0}
.dx-feed li:not(:last-child)::before{content:"";position:absolute;left:17px;top:38px;bottom:2px;width:2px;background:var(--dx-line)}
.dx-feed p{font-size:13px;line-height:1.45}.dx-feed small{font-size:11.5px;color:var(--dx-sub)}
.dx-empty{padding:28px 12px;text-align:center;color:var(--dx-sub);font-size:13px}
@keyframes dxIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
@keyframes dxGrow{from{transform:scaleY(0)}to{transform:scaleY(1)}}
@keyframes dxGrowX{from{transform:scaleX(0)}to{transform:scaleX(1)}}
.dx-kpi:nth-child(2){animation-delay:.05s}.dx-kpi:nth-child(3){animation-delay:.1s}.dx-kpi:nth-child(4){animation-delay:.15s}
@media(prefers-reduced-motion:reduce){.dx *{animation:none!important;transition:none!important}}
@media(max-width:575.98px){.dx-hero-in{padding:22px 20px}.dx-hero h1{font-size:22px}.dx-quick{width:100%}.dx-quick a{flex:1 1 calc(50% - 10px);justify-content:center;padding:10px}.dx-kpis{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.dx-kpi{padding:14px}.dx-kpi-v{font-size:22px}.dx-card{padding:16px}}
</style>

<div class="dx">

    <!-- HERO -->
    <header class="dx-hero">
        <div class="dx-hero-in">
            <div>
                <div class="dx-eyebrow"><?= Html::encode($greeting) ?> · <?= date('l, d M Y') ?></div>
                <h1><?= Html::encode($username) ?>, here’s your campus today</h1>
                <p><?= Html::encode(Yii::$app->name) ?> · <?= (int) $att['classesRunning'] ?> classes scheduled today · <?= (int) $att['examsToday'] ?> active exam(s) today</p>
            </div>
            <nav class="dx-quick" aria-label="Quick actions">
                <?php foreach ($quick as [$label, $icon, $route]): ?>
                    <?php if ($can($route)): ?>
                        <a href="<?= Url::to($route) ?>"><i class="fa-solid fa-<?= $icon ?>"></i><span><?= Html::encode($label) ?></span></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <!-- KPIs -->
    <section class="dx-kpis">
        <?php foreach ($d['kpis'] as $k): ?>
            <?php $tag = !empty($k['route']) && $can($k['route']) ? 'a' : 'div'; ?>
            <<?= $tag ?> class="dx-card dx-kpi" <?= $tag === 'a' ? 'href="' . Html::encode(Url::to($k['route'])) . '"' : '' ?>>
                <div class="dx-kpi-top">
                    <span class="dx-ico <?= Html::encode($k['tone']) ?>"><i class="fa-solid fa-<?= Html::encode($k['icon']) ?>" aria-hidden="true"></i></span>
                    <?php if ($tag === 'a'): ?><i class="fa-solid fa-arrow-right dx-kpi-arrow" aria-hidden="true"></i><?php endif; ?>
                </div>
                <div class="dx-kpi-v"><?= Html::encode($fmtValue($k['value'], $k['format'])) ?></div>
                <div class="dx-kpi-l"><?= Html::encode($k['label']) ?></div>
                <?php if (!empty($k['foot'])): ?><div class="dx-kpi-f"><?= Html::encode($k['foot']) ?></div><?php endif; ?>
            </<?= $tag ?>>
        <?php endforeach; ?>
    </section>

    <div class="dx-grid">

        <!-- FEE COLLECTION -->
        <section class="dx-card c8">
            <div class="dx-ph">
                <div>
                    <h3>Fee collection</h3>
                    <span class="dx-sub">Billed vs collected · last <?= count($months) ?> months</span>
                </div>
                <div class="dx-legend"><span><i class="dx-leg-billed"></i>Billed</span><span><i class="dx-leg-col"></i>Collected</span></div>
            </div>
            <div class="dx-summary">
                <div><b><?= Html::encode($inr($d['feeTrend']['summary']['collected'] ?? 0)) ?></b><small>Collected</small></div>
                <div><b><?= Html::encode($inr($d['feeTrend']['summary']['billed'] ?? 0)) ?></b><small>Billed</small></div>
                <div><b class="dx-ok"><?= (int) $rate ?>%</b><small>Collection rate</small></div>
            </div>
            <div class="dx-bars">
                <?php foreach ($months as $m): ?>
                    <div class="dx-bcol">
                        <div class="dx-bpair">
                            <i class="b1" style="height:<?= round($m['billed'] / $chartMax * 100, 1) ?>%" title="Billed <?= Html::encode($inr($m['billed'])) ?>"></i>
                            <i class="b2" style="height:<?= round($m['collected'] / $chartMax * 100, 1) ?>%" title="Collected <?= Html::encode($inr($m['collected'])) ?>"></i>
                        </div>
                        <span><?= Html::encode($m['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ATTENDANCE TODAY -->
        <section class="dx-card c4">
            <div class="dx-ph"><div><h3>Today’s attendance</h3><span class="dx-sub">All sections · <?= number_format($attSum) ?> marked today</span></div></div>
            <div class="dx-donut-wrap">
                <div class="dx-donut" style="background:<?= $donut ?>"><div><b><?= $pPct ?>%</b><small>present</small></div></div>
                <ul class="dx-dl">
                    <li><i class="dx-leg-ok"></i>Present<b><?= number_format((int) $att['present']) ?></b></li>
                    <li><i class="dx-leg-bad"></i>Absent<b><?= number_format((int) $att['absent']) ?></b></li>
                    <li><i class="dx-leg-warn"></i>Late / Excused<b><?= number_format((int) $att['late']) ?></b></li>
                </ul>
            </div>
            <div class="dx-mini">
                <div><i class="fa-solid fa-chalkboard"></i><b><?= (int) $att['classesRunning'] ?></b>classes scheduled</div>
                <div><i class="fa-solid fa-file-pen"></i><b><?= (int) $att['examsToday'] ?></b>exams active today</div>
            </div>
        </section>

        <!-- ADMISSIONS FUNNEL -->
        <section class="dx-card c4">
            <div class="dx-ph"><div><h3>Admissions pipeline</h3><span class="dx-sub">All enquiries &amp; applications</span></div>
                <?php if ($can(['/admission/application/index'])): ?><a class="dx-link" href="<?= Url::to(['/admission/application/index']) ?>">Open</a><?php endif; ?>
            </div>
            <div class="dx-funnel">
                <?php foreach ($d['funnel'] as $i => $f): ?>
                    <?php $prev = $i > 0 && (int) $d['funnel'][$i - 1]['count'] > 0 ? (int) $d['funnel'][$i - 1]['count'] : null; ?>
                    <div class="dx-frow">
                        <div class="t"><span><?= Html::encode($f['label']) ?></span><b><?= number_format((int) $f['count']) ?></b></div>
                        <div class="dx-track"><i style="width:<?= round($f['count'] / $funnelMax * 100, 1) ?>%;opacity:<?= 1 - $i * 0.22 ?>"></i></div>
                        <?php if ($prev): ?><small><?= round($f['count'] / $prev * 100) ?>% of previous stage</small><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- ENROLMENT BY COURSE -->
        <section class="dx-card c4">
            <div class="dx-ph"><div><h3>Enrolment by course</h3><span class="dx-sub">Active students</span></div></div>
            <?php if (empty($d['courses'])): ?>
                <div class="dx-empty">No courses created yet.</div>
            <?php else: ?>
                <div class="dx-rank">
                    <?php foreach (array_slice($d['courses'], 0, 6) as $c): ?>
                        <div class="dx-rrow">
                            <div class="t"><span><?= Html::encode($c['name']) ?></span><b><?= number_format((int) $c['students']) ?></b></div>
                            <div class="dx-track"><i style="width:<?= round($c['students'] / $courseMax * 100, 1) ?>%"></i></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- NEEDS ATTENTION -->
        <section class="dx-card c4">
            <div class="dx-ph"><div><h3>Needs attention</h3><span class="dx-sub"><?= count($d['attention']) ?> tracked queues</span></div></div>
            <div class="dx-att">
                <?php foreach ($d['attention'] as $a): ?>
                    <a class="dx-arow" href="<?= Url::to($a['route']) ?>">
                        <span class="dx-ico sm <?= Html::encode($a['tone']) ?>"><i class="fa-solid fa-<?= Html::encode($a['icon']) ?>"></i></span>
                        <span class="grow"><b><?= Html::encode($a['title']) ?></b><small><?= Html::encode($a['sub']) ?></small></span>
                        <span class="dx-count <?= Html::encode($a['tone']) ?>"><?= (int) $a['count'] ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- RECENT PAYMENTS -->
        <section class="dx-card c8">
            <div class="dx-ph"><div><h3>Recent payments</h3><span class="dx-sub">Latest fee receipts</span></div>
                <?php if ($can(['/fees/default/index'])): ?><a class="dx-link" href="<?= Url::to(['/fees/default/index']) ?>">View all</a><?php endif; ?>
            </div>
            <?php if (empty($d['payments'])): ?>
                <div class="dx-empty">No fee payments recorded yet.</div>
            <?php else: ?>
                <div class="dx-scroll">
                    <table class="dx-tbl">
                        <thead><tr><th>Receipt</th><th>Student</th><th>Mode</th><th>When</th><th class="r">Amount</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($d['payments'] as $p): ?>
                                <?php $st = ['paid' => ['ok', 'Paid'], 'pending' => ['warn', 'Pending'], 'failed' => ['bad', 'Failed']][$p['status']] ?? ['', $p['status']]; ?>
                                <tr>
                                    <td class="mono"><?= Html::encode($p['receipt']) ?></td>
                                    <td><b><?= Html::encode($p['student']) ?></b><small><?= Html::encode($p['course']) ?></small></td>
                                    <td><?= Html::encode($p['mode']) ?></td>
                                    <td class="muted"><?= Html::encode($p['date']) ?></td>
                                    <td class="r"><b><?= Html::encode($inr($p['amount'])) ?></b></td>
                                    <td><span class="dx-pill <?= $st[0] ?>"><span class="dot"></span><?= Html::encode($st[1]) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <!-- ACTIVITY -->
        <section class="dx-card c4">
            <div class="dx-ph"><div><h3>Recent activity</h3><span class="dx-sub">Across all modules</span></div></div>
            <?php if (empty($d['activity'])): ?>
                <div class="dx-empty">No recent activity recorded yet.</div>
            <?php else: ?>
                <ol class="dx-feed">
                    <?php foreach ($d['activity'] as $a): ?>
                        <li>
                            <span class="dx-ico sm <?= Html::encode($a['tone']) ?>"><i class="fa-solid fa-<?= Html::encode($a['icon']) ?>"></i></span>
                            <div><p><b><?= Html::encode($a['who']) ?></b> <?= Html::encode($a['what']) ?></p><small><?= Html::encode($a['time']) ?></small></div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
        </section>
    </div>
</div>
