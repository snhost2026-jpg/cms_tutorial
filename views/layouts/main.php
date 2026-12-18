<?php

use app\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\helpers\Html;
use yii\helpers\Url;

AppAsset::register($this);

$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css');
$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', ['depends' => [\yii\web\JqueryAsset::class]]);

$currentRoute = Yii::$app->controller ? Yii::$app->controller->route : '';
$companyLogo = Yii::$app->params['companyLogo'] ?? '/uploads/logo.png';

// Helper to check route access matching CMS route permissions
if (!function_exists('canAccessRoute')) {
    function canAccessRoute($route) {
        if (Yii::$app->user->isGuest) return false;
        if (Yii::$app->user->can('SuperAdmin') || Yii::$app->user->can('admin')) return true;
        return \app\components\AccessHelper::checkRoute($route);
    }
}

if (!function_exists('isMenuActive')) {
    function isMenuActive($routes = [])
    {
        $currentRoute = Yii::$app->controller ? Yii::$app->controller->route : '';
        foreach ((array)$routes as $route) {
            if ($currentRoute === ltrim($route, '/')) {
                return 'active';
            }
        }
        return '';
    }
}

$canAccessUsers = !Yii::$app->user->isGuest && (
    Yii::$app->user->can('SuperAdmin') ||
    Yii::$app->user->can('admin') ||
    Yii::$app->user->can('manageRbac') ||
    canAccessRoute('/users/*') ||
    canAccessRoute('/users/user/index') ||
    canAccessRoute('/user/index')
);

$canAccessRights = !Yii::$app->user->isGuest && (
    Yii::$app->user->can('SuperAdmin') ||
    Yii::$app->user->can('admin') ||
    Yii::$app->user->can('manageRbac') ||
    canAccessRoute('/rights/*') ||
    canAccessRoute('/rights/assignment') ||
    canAccessRoute('/rights/role') ||
    canAccessRoute('/rights/permission') ||
    canAccessRoute('/rights/route')
);

$canAccessUsersAndRights = $canAccessUsers || $canAccessRights;

$canAccessCourse = !Yii::$app->user->isGuest && (
    Yii::$app->user->can('SuperAdmin') ||
    Yii::$app->user->can('admin') ||
    Yii::$app->user->can('manageCourse') ||
    Yii::$app->user->can('manageAcademic') ||
    Yii::$app->user->can('manageRbac') ||
    canAccessRoute('/course/*') ||
    canAccessRoute('/academic/directory/*') ||
    canAccessRoute('/course')
);

$canAccessAttendance = !Yii::$app->user->isGuest && (
    Yii::$app->user->can('SuperAdmin') ||
    Yii::$app->user->can('admin') ||
    Yii::$app->user->can('manageAcademic') ||
    Yii::$app->user->can('manageStudent') ||
    Yii::$app->user->can('manageRbac') ||
    canAccessRoute('/academic/attendance/*') ||
    canAccessRoute('/academic/subject-assign/*') ||
    canAccessRoute('/attendance')
);

$canAccessHoliday = !Yii::$app->user->isGuest && (
    $canAccessAttendance ||
    Yii::$app->user->can('employee') ||
    Yii::$app->user->can('Student') ||
    canAccessRoute('/academic/holiday/*') ||
    canAccessRoute('/academic/holiday/index')
);

$canAccessTimetable = !Yii::$app->user->isGuest && (
    Yii::$app->user->can('SuperAdmin') ||
    Yii::$app->user->can('admin') ||
    Yii::$app->user->can('manageTimetable') ||
    Yii::$app->user->can('manageAcademic') ||
    Yii::$app->user->can('manageRbac') ||
    canAccessRoute('/timetable/*') ||
    canAccessRoute('/timetable/timetable/index') ||
    canAccessRoute('/timetable')
);

$canAccessEmployee = !Yii::$app->user->isGuest && (
    Yii::$app->user->can('SuperAdmin') ||
    Yii::$app->user->can('admin') ||
    Yii::$app->user->can('manageEmployee') ||
    Yii::$app->user->can('manageRbac') ||
    canAccessRoute('/employee/*') ||
    canAccessRoute('/employee/index')
);

$canAccessStudent = !Yii::$app->user->isGuest && (
    Yii::$app->user->can('SuperAdmin') ||
    Yii::$app->user->can('admin') ||
    Yii::$app->user->can('manageStudent') ||
    Yii::$app->user->can('manageRbac') ||
    canAccessRoute('/student/*') ||
    canAccessRoute('/student/stu-master/index') ||
    canAccessRoute('/student')
);

$canAccessFees = !Yii::$app->user->isGuest && (
    Yii::$app->user->can('SuperAdmin') ||
    Yii::$app->user->can('admin') ||
    Yii::$app->user->can('manageFees') ||
    Yii::$app->user->can('manageFinancialRecords') ||
    Yii::$app->user->can('manageRbac') ||
    canAccessRoute('/fees/*') ||
    canAccessRoute('/fees/default/index') ||
    canAccessRoute('/fees')
);

$canManageExam = !Yii::$app->user->isGuest && (
    Yii::$app->user->can('SuperAdmin') ||
    Yii::$app->user->can('admin') ||
    Yii::$app->user->can('manageExam') ||
    Yii::$app->user->can('manageAcademic') ||
    Yii::$app->user->can('manageRbac') ||
    canAccessRoute('/exam/*') ||
    canAccessRoute('/exam/exam/index') ||
    canAccessRoute('/exam')
);

$canTakeExam = !Yii::$app->user->isGuest && (
    $canManageExam ||
    Yii::$app->user->can('Student') ||
    canAccessRoute('/exam/take/*') ||
    canAccessRoute('/exam/take/index') ||
    canAccessRoute('/exam/take')
);

$evalUserId = !Yii::$app->user->isGuest ? (int) Yii::$app->user->id : 0;
$canManageEvaluation = $evalUserId > 0 && (
    \app\modules\evaluation\services\EvaluationPermissionService::isAdmin($evalUserId) ||
    canAccessRoute('/evaluation/exam/*') ||
    canAccessRoute('/evaluation/exam/index')
);
$canViewEvaluationPapers = $evalUserId > 0 &&
    \app\modules\evaluation\services\EvaluationPermissionService::isTeachingStaffOrAdmin($evalUserId) && (
        $canManageEvaluation ||
        canAccessRoute('/evaluation/paper/*') ||
        canAccessRoute('/evaluation/paper/index')
    );

$noticeUserId = !Yii::$app->user->isGuest ? (int) Yii::$app->user->id : 0;
$canAddNotice = $noticeUserId > 0 && \app\modules\notice\models\Notice::canAddNotice($noticeUserId);
$canAccessNotice = $noticeUserId > 0 && (
    \app\modules\notice\models\Notice::isNoticeAdmin($noticeUserId) ||
    $canAddNotice ||
    Yii::$app->user->can('employee') ||
    Yii::$app->user->can('Student') ||
    canAccessRoute('/notice/notice/index') ||
    canAccessRoute('/notice/*')
);

$canAccessAdmission = !Yii::$app->user->isGuest && (
    Yii::$app->user->can('SuperAdmin') ||
    Yii::$app->user->can('admin') ||
    Yii::$app->user->can('manageAdmission') ||
    Yii::$app->user->can('manageStudent') ||
    Yii::$app->user->can('manageRbac') ||
    canAccessRoute('/admission/*') ||
    canAccessRoute('/admission/application/index') ||
    canAccessRoute('/admission')
);

$isPublicMinimal = Yii::$app->user->isGuest && in_array($currentRoute, [
    'site/login',
    'admission/enquiry/public',
    'admission/enquiry/success',
], true);

$flashIcons = [
    'success' => 'fa-circle-check',
    'danger' => 'fa-circle-exclamation',
    'warning' => 'fa-triangle-exclamation',
    'info' => 'fa-circle-info',
];

$hasQuickActions = $canAccessStudent || $canAccessFees || $canManageExam || $canAccessAttendance || $canAccessAdmission || $canAccessEmployee;
?>



<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title ?: Yii::$app->name) ?></title>
    <?php $this->head() ?>
    <style>
:root {
    color-scheme: light;
    --bs-body-bg: #f8f7fc;
    --bs-body-color: #1b1b3a;
    --bs-emphasis-color: #1b1b3a;
    --bs-secondary-color: #6b6a80;
    --bs-border-color: #e8e6f0;
    --bs-table-color: #1b1b3a;
    --bs-table-bg: transparent;
    --bs-table-hover-color: #1b1b3a;
    --fx-ink: #1b1b3a;
    --fx-muted: #6b6a80;
    --fx-line: #e8e6f0;
    --fx-bg: #f8f7fc;
    --fx-surface: #ffffff;
    --fx-brand: #5b3fd9;
    --fx-brand-dark: #4a31b8;
    --fx-brand-soft: #f1eeff;
    --fx-brand-line: #d9d2ff;
    --fx-ok: #0e9f6e;   --fx-ok-soft: #e6f7ef;   --fx-ok-ink: #046c4e;
    --fx-warn: #d97706; --fx-warn-soft: #fef3e2; --fx-warn-ink: #92400e;
    --fx-bad: #e11d48;  --fx-bad-soft: #ffe9ee;  --fx-bad-ink: #9f1239;
    --fx-info: #0284c7; --fx-info-soft: #e6f4fb; --fx-info-ink: #075985;
    --fx-shadow: 0 1px 2px rgba(27, 27, 58, .04);
    --crm-primary: var(--fx-brand);
    --crm-primary-dark: var(--fx-brand-dark);
    --crm-primary-soft: var(--fx-brand-soft);
    --crm-bg: var(--fx-bg);
    --crm-card: var(--fx-surface);
    --crm-text: var(--fx-ink);
    --crm-muted: var(--fx-muted);
    --crm-border: var(--fx-line);
    --crm-sidebar: var(--fx-surface);
    --crm-sidebar-soft: #f3f1fb;
    --crm-sidebar-text: #343354;
    --crm-sidebar-muted: var(--fx-muted);
    --crm-shadow: var(--fx-shadow);
    --crm-radius: 18px;
    --sidebar-width: 268px;
}

* { box-sizing: border-box; }

html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}

body.crm-body {
    margin: 0;
    padding: 0;
    background: var(--crm-bg);
    color: var(--crm-text);
    font-family: 'Plus Jakarta Sans', system-ui, -apple-system, "Segoe UI", sans-serif;
    font-size: .95rem;
    line-height: 1.6;
    overflow-x: hidden;
}

body.crm-body *:focus-visible {
    outline: 2px solid var(--crm-primary);
    outline-offset: 2px;
}

body.crm-body .form-control,
body.crm-body .form-select,
body.crm-body input.form-control,
body.crm-body select.form-select,
body.crm-body textarea.form-control {
    background-color: var(--fx-surface);
    color: var(--fx-ink);
    border: 1px solid var(--fx-line);
    border-radius: 12px;
}
body.crm-body .form-control::placeholder {
    color: var(--fx-muted);
    opacity: .85;
}
body.crm-body .form-control:focus,
body.crm-body .form-select:focus {
    background-color: var(--fx-surface);
    color: var(--fx-ink);
    border-color: var(--fx-brand);
    box-shadow: 0 0 0 3px var(--fx-brand-soft);
}
body.crm-body .form-control:disabled,
body.crm-body .form-select:disabled {
    background-color: #f3f2f8;
    color: var(--fx-muted);
}

body.crm-body .table,
body.crm-body .fx-table {
    --bs-table-color: var(--fx-ink);
    --bs-table-color-state: var(--fx-ink);
    --bs-table-bg: transparent;
    --bs-table-hover-color: var(--fx-ink);
    --bs-table-striped-color: var(--fx-ink);
    color: var(--fx-ink);
}
body.crm-body .table tbody td,
body.crm-body .fx-table tbody td {
    color: var(--fx-ink);
}

.crm-skip {
    position: absolute;
    left: -9999px;
    top: 8px;
    z-index: 2000;
    background: var(--crm-primary);
    color: #fff;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}
.crm-skip:focus { left: 12px; color: #fff; }

.crm-shell {
    min-height: 100vh;
    display: flex;
    align-items: stretch;
    background: var(--crm-bg);
    position: relative;
}

/* SIDEBAR */
.crm-sidebar {
    width: var(--sidebar-width);
    min-width: var(--sidebar-width);
    background: var(--crm-sidebar) none;
    color: var(--crm-sidebar-text);
    padding: 16px 12px;
    display: flex;
    flex-direction: column;
    position: sticky;
    top: 0;
    height: 100vh;
    overflow-y: auto;
    border-right: 1px solid var(--crm-border);
    box-shadow: 1px 0 6px rgba(27, 27, 58, 0.03);
    z-index: 1040;
    transition: transform .25s ease;
}

.brand-block {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 6px 8px 14px;
    margin-bottom: 10px;
    border-bottom: 1px solid var(--crm-border);
}

.brand-logo {
    width: 40px;
    height: 40px;
    background: var(--crm-primary-soft);
    border: 1px solid #e2dcff;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}

.sidebar-logo { width: 100%; height: 100%; object-fit: contain; }
.brand-title { color: var(--crm-text); font-size: 15px; font-weight: 700; line-height: 1.2; }
.brand-subtitle { color: var(--crm-sidebar-muted); font-size: 11.5px; margin-top: 2px; }

.crm-nav-section {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: var(--crm-sidebar-muted);
    padding: 10px 10px 4px;
}

.crm-menu {
    gap: 3px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.crm-menu .nav-link,
.crm-menu .nav-item > .nav-link,
.crm-menu .nav-item > a.nav-link {
    color: var(--crm-sidebar-text);
    border-radius: 12px;
    padding: 9px 12px;
    font-size: 13.5px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: background .15s ease, color .15s ease;
    text-decoration: none;
    position: relative;
}

.crm-menu .nav-link i {
    width: 16px;
    text-align: center;
    font-size: 13px;
    opacity: .85;
}

.crm-menu .nav-link:hover,
.crm-menu .nav-item > a.nav-link:hover {
    background: var(--crm-sidebar-soft);
    color: var(--crm-primary);
}

.crm-menu .nav-link.active,
.crm-menu .nav-item > a.nav-link.active {
    background: var(--crm-primary);
    color: #fff;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(91, 63, 217, 0.22);
}

.crm-menu .nav-item { list-style: none; margin: 0; padding: 0; }
.crm-menu-dropdown { position: relative; }

.crm-group-btn {
    width: 100%;
    background: transparent;
    border: 0;
    color: var(--crm-sidebar-text);
    border-radius: 12px;
    padding: 9px 12px;
    font-size: 13.5px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    text-align: left;
    cursor: pointer;
    transition: background .15s ease, color .15s ease;
}
.crm-group-btn:hover { background: var(--crm-sidebar-soft); color: var(--crm-primary); }
.crm-group-btn.is-active { background: var(--crm-primary-soft); color: var(--crm-primary); font-weight: 600; }
.crm-group-btn .crm-g-ico { width: 16px; text-align: center; font-size: 13px; opacity: .85; }
.crm-group-btn .crm-g-caret { margin-left: auto; font-size: 11px; opacity: .65; transition: transform .2s ease; }
.crm-group-btn:not(.collapsed) .crm-g-caret { transform: rotate(180deg); }

.crm-submenu {
    margin: 3px 0 6px 14px;
    padding-left: 10px;
    border-left: 1px solid var(--crm-border);
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.crm-submenu .nav-link {
    font-size: 12.8px !important;
    padding: 7px 10px !important;
    border-radius: 8px !important;
    color: var(--crm-muted) !important;
    gap: 8px !important;
}
.crm-submenu .nav-link:hover {
    color: var(--crm-primary) !important;
    background: var(--crm-sidebar-soft) !important;
}
.crm-submenu .nav-link.active {
    background: var(--crm-primary) !important;
    color: #fff !important;
    font-weight: 600 !important;
}

.crm-sidebar-foot {
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid var(--crm-border);
}

/* MAIN AREA */
.crm-main {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    padding: 16px 22px 28px;
    overflow-x: hidden;
}

.crm-topbar {
    width: 100%;
    background: var(--crm-card);
    border: 1px solid var(--crm-border);
    border-radius: var(--crm-radius);
    box-shadow: var(--crm-shadow);
    padding: 10px 16px;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.crm-topbar-left {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 0;
    flex: 1;
}

.crm-breadcrumb {
    margin: 0;
    font-size: 13px;
}
.crm-breadcrumb .breadcrumb-item a {
    color: var(--crm-muted);
    text-decoration: none;
    font-weight: 500;
}
.crm-breadcrumb .breadcrumb-item a:hover { color: var(--crm-primary); }
.crm-breadcrumb .breadcrumb-item.active { color: var(--crm-text); font-weight: 600; }

.crm-topbar-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.crm-top-btn {
    border: 1px solid var(--crm-border);
    background: #fff;
    border-radius: 12px;
    padding: 7px 12px;
    color: var(--crm-text);
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    text-decoration: none;
    white-space: nowrap;
}
.crm-top-btn:hover {
    background: var(--crm-primary-soft);
    border-color: #d9d2ff;
    color: var(--crm-primary);
}
.crm-top-btn-pri {
    background: var(--crm-primary);
    border-color: var(--crm-primary);
    color: #fff;
}
.crm-top-btn-pri:hover {
    background: var(--crm-primary-dark);
    border-color: var(--crm-primary-dark);
    color: #fff;
}

.crm-content {
    width: 100%;
    max-width: 1440px;
    margin: 0 auto;
    flex: 1;
}

/* SCHOLAR FLASH ALERTS (Single source of truth) */
.fx-flash {
    display: flex;
    align-items: center;
    gap: .75rem;
    margin-bottom: 1rem;
    padding: .75rem 1rem;
    border: 1px solid;
    border-radius: 12px;
    box-shadow: none;
    font-size: .9rem;
}
.fx-flash.alert-dismissible { padding-right: 1rem; }
.fx-flash .btn-close { position: static; margin-left: auto; padding: .5rem; }
.fx-flash-success { background: #e6f7ef; border-color: #b7e6d1; color: #046c4e; }
.fx-flash-danger  { background: #ffe9ee; border-color: #fbc3d0; color: #9f1239; }
.fx-flash-warning { background: #fef3e2; border-color: #f8d9a8; color: #92400e; }
.fx-flash-info    { background: #e6f4fb; border-color: #b5dcf0; color: #075985; }

/* PUBLIC / GUEST MINIMAL SHELL */
.crm-public-bar {
    background: var(--crm-card);
    border-bottom: 1px solid var(--crm-border);
    padding: 12px 20px;
}
.crm-public-in {
    max-width: 1040px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.crm-public-main {
    max-width: 1040px;
    margin: 0 auto;
    padding: 24px 16px 40px;
}
.crm-public-logo { height: 34px; width: auto; }
.crm-public-name { color: var(--crm-text); font-weight: 700; }
.crm-user-ico { color: var(--crm-primary); }
.crm-topbar-right .dropdown-menu { border-radius: 14px; border: 1px solid var(--crm-border); box-shadow: 0 10px 26px rgba(27, 27, 58, .08); }
@media (prefers-reduced-motion: reduce) {
    .crm-sidebar, .crm-sidebar-backdrop, .crm-menu .nav-link, .crm-group-btn, .crm-group-btn .crm-g-caret { transition: none !important; }
}

/* MOBILE TOGGLE */
.crm-mobile-toggle {
    width: 38px;
    height: 38px;
    border: 1px solid var(--crm-border);
    background: #fff;
    border-radius: 10px;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    color: var(--crm-text);
    flex-shrink: 0;
    padding: 0;
}

.crm-sidebar-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(27, 27, 58, 0.45);
    z-index: 1035;
    opacity: 0;
    visibility: hidden;
    transition: all .25s ease;
}

@media (max-width: 991.98px) {
    html, body { overflow-x: hidden !important; }
    .crm-shell { display: block !important; }
    .crm-sidebar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        bottom: 0 !important;
        height: 100vh !important;
        width: var(--sidebar-width) !important;
        max-width: 82vw !important;
        min-width: unset !important;
        transform: translateX(-100%) !important;
        z-index: 1055 !important;
    }
    body.sidebar-open .crm-sidebar { transform: translateX(0) !important; }
    .crm-sidebar-backdrop { z-index: 1050 !important; }
    body.sidebar-open .crm-sidebar-backdrop { opacity: 1; visibility: visible; }
    .crm-main { width: 100% !important; padding: 12px !important; }
    .crm-mobile-toggle { display: inline-flex !important; }
}
</style>
</head>
<body class="crm-body">
<?php $this->beginBody() ?>

<a class="crm-skip" href="#main-content">Skip to content</a>

<?php if ($isPublicMinimal): ?>
    <header class="crm-public-bar">
        <div class="crm-public-in">
            <div class="d-flex align-items-center gap-2">
                <img src="<?= Html::encode($companyLogo) ?>" alt="<?= Html::encode(Yii::$app->name) ?> logo" class="crm-public-logo" onerror="this.style.display='none'">
                <span class="crm-public-name"><?= Html::encode(Yii::$app->name) ?></span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <?= Html::a('Admission Enquiry', ['/admission/enquiry/public'], ['class' => 'crm-top-btn']) ?>
                <?= Html::a('<i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Login', ['/site/login'], ['class' => 'crm-top-btn crm-top-btn-pri']) ?>
            </div>
        </div>
    </header>
    <main id="main-content" class="crm-public-main">
        <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
            <?php $tone = $type === 'error' ? 'danger' : (isset($flashIcons[$type]) ? $type : 'info'); ?>
            <div class="alert alert-dismissible fade show fx-flash fx-flash-<?= $tone ?>" role="alert">
                <i class="fa-solid <?= $flashIcons[$tone] ?>" aria-hidden="true"></i>
                <span><?= Html::encode($message) ?></span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endforeach; ?>
        <?= $content ?>
    </main>
<?php else: ?>
<div class="crm-sidebar-backdrop" id="crmSidebarBackdrop"></div>

<div class="crm-shell">
    <!-- SIDEBAR -->
    <aside class="crm-sidebar" id="crmSidebar" aria-label="Primary navigation">
        <div class="brand-block">
            <div class="brand-logo">
                <img src="<?= Html::encode($companyLogo) ?>" alt="<?= Html::encode(Yii::$app->name) ?> logo" class="sidebar-logo" onerror="this.style.display='none'">
            </div>
            <div>
                <div class="brand-title"><?= Html::encode(Yii::$app->name) ?></div>
                <div class="brand-subtitle">Scholar Workspace</div>
            </div>
        </div>

        <nav class="nav flex-column crm-menu">
            <div class="crm-nav-section">Workspace</div>
            <a class="nav-link <?= isMenuActive(['/site/index', '']) ?>"
               <?= isMenuActive(['/site/index', '']) ? 'aria-current="page"' : '' ?>
               href="<?= Url::to(['/site/index']) ?>">
                <i class="fa-solid fa-house" aria-hidden="true"></i> Home
            </a>
            <?php if ($canAccessStudent): ?>
                <?php $stuDashActive = isMenuActive(['/site/student-dashboard', '/site/student-profile', '/site/my-receipt']); ?>
                <a class="nav-link <?= $stuDashActive ?>"
                   <?= $stuDashActive ? 'aria-current="page"' : '' ?>
                   href="<?= Url::to(['/site/student-dashboard']) ?>">
                    <i class="fa-solid fa-chalkboard" aria-hidden="true"></i> Student Dashboard
                </a>
            <?php endif; ?>
            <?php if ($canAccessEmployee): ?>
                <?php $empDashActive = isMenuActive(['/site/employee-dashboard', '/site/employee-profile']); ?>
                <a class="nav-link <?= $empDashActive ?>"
                   <?= $empDashActive ? 'aria-current="page"' : '' ?>
                   href="<?= Url::to(['/site/employee-dashboard']) ?>">
                    <i class="fa-solid fa-briefcase" aria-hidden="true"></i> Employee Dashboard
                </a>
            <?php endif; ?>

            <?php if ($canAccessAdmission): ?>
                <?php $isAdmissionActive = strpos($currentRoute, 'admission/') === 0; ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isAdmissionActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#admissionSubmenu"
                            aria-expanded="<?= $isAdmissionActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-user-check crm-g-ico" aria-hidden="true"></i>
                        <span>Admissions</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isAdmissionActive ? 'show' : '' ?> crm-submenu" id="admissionSubmenu">
                        <a class="nav-link <?= isMenuActive(['/admission/enquiry/index', '/admission/enquiry/view', '/admission/enquiry/create']) ?>" href="<?= Url::to(['/admission/enquiry/index']) ?>">
                            <i class="fa-solid fa-inbox" aria-hidden="true"></i> Enquiries
                        </a>
                        <a class="nav-link <?= isMenuActive(['/admission/application/index', '/admission/application/view', '/admission/application/update']) ?>" href="<?= Url::to(['/admission/application/index']) ?>">
                            <i class="fa-solid fa-folder-open" aria-hidden="true"></i> Applications
                        </a>
                        <a class="nav-link <?= isMenuActive(['/admission/application/create']) ?>" href="<?= Url::to(['/admission/application/create']) ?>">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i> New Admission
                        </a>
                        <a class="nav-link <?= isMenuActive(['/admission/enquiry/public', '/admission/enquiry/success']) ?>" href="<?= Url::to(['/admission/enquiry/public']) ?>">
                            <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Public Enquiry Page
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($canAccessStudent): ?>
                <?php $isStudentActive = strpos($currentRoute, 'student/') === 0; ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isStudentActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#studentSubmenu"
                            aria-expanded="<?= $isStudentActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-user-graduate crm-g-ico" aria-hidden="true"></i>
                        <span>Students</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isStudentActive ? 'show' : '' ?> crm-submenu" id="studentSubmenu">
                        <a class="nav-link <?= isMenuActive(['/student/stu-master/index', '/student/stu-master/view', '/student/stu-master/update']) ?>" href="<?= Url::to(['/student/stu-master/index']) ?>">
                            <i class="fa-solid fa-users" aria-hidden="true"></i> All Students
                        </a>
                        <a class="nav-link <?= isMenuActive(['/student/stu-master/create']) ?>" href="<?= Url::to(['/student/stu-master/create']) ?>">
                            <i class="fa-solid fa-user-plus" aria-hidden="true"></i> Add Student
                        </a>
                        <a class="nav-link <?= isMenuActive(['/student/stu-master/trash']) ?>" href="<?= Url::to(['/student/stu-master/trash']) ?>">
                            <i class="fa-solid fa-trash-can" aria-hidden="true"></i> Trash / Deleted
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($canAccessCourse): ?>
                <?php
                $isCourseActive = strpos($currentRoute, 'course/') === 0;
                $currentCourseEntity = Yii::$app->request->get('entity', '');
                ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isCourseActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#courseSubmenu"
                            aria-expanded="<?= $isCourseActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-book-open crm-g-ico" aria-hidden="true"></i>
                        <span>Courses</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isCourseActive ? 'show' : '' ?> crm-submenu" id="courseSubmenu">
                        <a class="nav-link <?= $currentRoute === 'course/directory/index' ? 'active' : '' ?>" href="<?= Url::to(['/course']) ?>">
                            <i class="fa-solid fa-house" aria-hidden="true"></i> Course Directory
                        </a>
                        <a class="nav-link <?= $currentCourseEntity === 'courses' ? 'active' : '' ?>" href="<?= Url::to(['/course/directory/records', 'entity' => 'courses']) ?>">
                            <i class="fa-solid fa-book-open" aria-hidden="true"></i> Courses
                        </a>
                        <a class="nav-link <?= $currentCourseEntity === 'subjects' ? 'active' : '' ?>" href="<?= Url::to(['/course/directory/records', 'entity' => 'subjects']) ?>">
                            <i class="fa-solid fa-book" aria-hidden="true"></i> Subjects
                        </a>
                        <a class="nav-link <?= $currentCourseEntity === 'batches' ? 'active' : '' ?>" href="<?= Url::to(['/course/directory/records', 'entity' => 'batches']) ?>">
                            <i class="fa-solid fa-layer-group" aria-hidden="true"></i> Batches
                        </a>
                        <a class="nav-link <?= $currentCourseEntity === 'sections' ? 'active' : '' ?>" href="<?= Url::to(['/course/directory/records', 'entity' => 'sections']) ?>">
                            <i class="fa-solid fa-list" aria-hidden="true"></i> Sections
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($canAccessAttendance || $canAccessHoliday): ?>
                <?php $isAcademicActive = strpos($currentRoute, 'academic/') === 0; ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isAcademicActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#academicSubmenu"
                            aria-expanded="<?= $isAcademicActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-graduation-cap crm-g-ico" aria-hidden="true"></i>
                        <span>Academic</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isAcademicActive ? 'show' : '' ?> crm-submenu" id="academicSubmenu">
                        <?php if ($canAccessAttendance): ?>
                            <a class="nav-link <?= isMenuActive(['/academic/subject-assign/index']) ?>" href="<?= Url::to(['/academic/subject-assign/index']) ?>">
                                <i class="fa-solid fa-user-check" aria-hidden="true"></i> Subject Assignment
                            </a>
                            <a class="nav-link <?= isMenuActive(['/academic/attendance/index']) ?>" href="<?= Url::to(['/academic/attendance/index']) ?>">
                                <i class="fa-solid fa-clipboard-check" aria-hidden="true"></i> Take Attendance
                            </a>
                            <a class="nav-link <?= isMenuActive(['/academic/attendance/history', '/academic/attendance/view']) ?>" href="<?= Url::to(['/academic/attendance/history']) ?>">
                                <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Attendance History
                            </a>
                        <?php endif; ?>
                        <?php if ($canAccessHoliday): ?>
                            <a class="nav-link <?= isMenuActive(['/academic/holiday/index', '/academic/holiday/create', '/academic/holiday/update']) ?>" href="<?= Url::to(['/academic/holiday/index']) ?>">
                                <i class="fa-solid fa-calendar-check" aria-hidden="true"></i> Holidays
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($canAccessTimetable): ?>
                <?php $isTimetableActive = strpos($currentRoute, 'timetable/') === 0; ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isTimetableActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#timetableSubmenu"
                            aria-expanded="<?= $isTimetableActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-calendar-days crm-g-ico" aria-hidden="true"></i>
                        <span>Timetable</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isTimetableActive ? 'show' : '' ?> crm-submenu" id="timetableSubmenu">
                        <a class="nav-link <?= isMenuActive(['/timetable/timetable/index']) ?>" href="<?= Url::to(['/timetable/timetable/index']) ?>">
                            <i class="fa-solid fa-table-cells" aria-hidden="true"></i> Weekly Timetable
                        </a>
                        <a class="nav-link <?= isMenuActive(['/timetable/timetable/builder']) ?>" href="<?= Url::to(['/timetable/timetable/builder']) ?>">
                            <i class="fa-solid fa-calendar-week" aria-hidden="true"></i> Weekly Builder
                        </a>
                        <a class="nav-link <?= isMenuActive(['/timetable/timetable/create']) ?>" href="<?= Url::to(['/timetable/timetable/create']) ?>">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i> Add Class Slot
                        </a>
                        <a class="nav-link <?= isMenuActive(['/timetable/timetable/list', '/timetable/timetable/update', '/timetable/timetable/view']) ?>" href="<?= Url::to(['/timetable/timetable/list']) ?>">
                            <i class="fa-solid fa-table-list" aria-hidden="true"></i> All Slots
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($canAccessNotice): ?>
                <?php $isNoticeActive = strpos($currentRoute, 'notice/') === 0; ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isNoticeActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#noticeSubmenu"
                            aria-expanded="<?= $isNoticeActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-bullhorn crm-g-ico" aria-hidden="true"></i>
                        <span>Notices</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isNoticeActive ? 'show' : '' ?> crm-submenu" id="noticeSubmenu">
                        <a class="nav-link <?= isMenuActive(['/notice/notice/index', '/notice/notice/view', '/notice/notice/update']) ?>" href="<?= Url::to(['/notice/notice/index']) ?>">
                            <i class="fa-solid fa-clipboard-list" aria-hidden="true"></i> Notice Board
                        </a>
                        <?php if ($canAddNotice): ?>
                            <a class="nav-link <?= isMenuActive(['/notice/notice/create']) ?>" href="<?= Url::to(['/notice/notice/create']) ?>">
                                <i class="fa-solid fa-plus" aria-hidden="true"></i> Post Notice
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($canManageExam || $canTakeExam): ?>
                <?php $isExamActive = strpos($currentRoute, 'exam/') === 0; ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isExamActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#examSubmenu"
                            aria-expanded="<?= $isExamActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-laptop-file crm-g-ico" aria-hidden="true"></i>
                        <span>Online Exams</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isExamActive ? 'show' : '' ?> crm-submenu" id="examSubmenu">
                        <?php if ($canManageExam): ?>
                            <a class="nav-link <?= isMenuActive(['/exam/exam/index', '/exam/exam/create', '/exam/exam/update', '/exam/exam/view', '/exam/exam/questions', '/exam/exam/results', '/exam/exam/attempt-view']) ?>" href="<?= Url::to(['/exam/exam/index']) ?>">
                                <i class="fa-solid fa-list-check" aria-hidden="true"></i> Manage Exams
                            </a>
                            <a class="nav-link <?= isMenuActive(['/exam/question/index', '/exam/question/create', '/exam/question/update']) ?>" href="<?= Url::to(['/exam/question/index']) ?>">
                                <i class="fa-solid fa-circle-question" aria-hidden="true"></i> Question Bank
                            </a>
                        <?php endif; ?>
                        <?php if ($canTakeExam): ?>
                            <a class="nav-link <?= isMenuActive(['/exam/take/index', '/exam/take/instructions', '/exam/take/paper', '/exam/take/result']) ?>" href="<?= Url::to(['/exam/take/index']) ?>">
                                <i class="fa-solid fa-laptop-file" aria-hidden="true"></i> My Exams
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($canManageEvaluation || $canViewEvaluationPapers): ?>
                <?php $isEvaluationActive = strpos($currentRoute, 'evaluation/') === 0; ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isEvaluationActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#evaluationSubmenu"
                            aria-expanded="<?= $isEvaluationActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-clipboard-check crm-g-ico" aria-hidden="true"></i>
                        <span>Evaluation</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isEvaluationActive ? 'show' : '' ?> crm-submenu" id="evaluationSubmenu">
                        <?php if ($canManageEvaluation): ?>
                            <a class="nav-link <?= isMenuActive(['/evaluation/exam/index', '/evaluation/exam/create', '/evaluation/exam/update', '/evaluation/exam/view', '/evaluation/exam/verify', '/evaluation/exam/print-results']) ?>" href="<?= Url::to(['/evaluation/exam/index']) ?>">
                                <i class="fa-solid fa-file-pen" aria-hidden="true"></i> Offline Exams
                            </a>
                        <?php endif; ?>
                        <?php if ($canViewEvaluationPapers): ?>
                            <a class="nav-link <?= isMenuActive(['/evaluation/paper/index', '/evaluation/marks/entry']) ?>" href="<?= Url::to(['/evaluation/paper/index']) ?>">
                                <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> My Papers
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($canAccessFees): ?>
                <?php $isFeesActive = strpos($currentRoute, 'fees/') === 0; ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isFeesActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#feesSubmenu"
                            aria-expanded="<?= $isFeesActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-indian-rupee-sign crm-g-ico" aria-hidden="true"></i>
                        <span>Fees</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isFeesActive ? 'show' : '' ?> crm-submenu" id="feesSubmenu">
                        <a class="nav-link <?= isMenuActive(['/fees/default/index']) ?>" href="<?= Url::to(['/fees/default/index']) ?>">
                            <i class="fa-solid fa-chart-pie" aria-hidden="true"></i> Overview
                        </a>
                        <a class="nav-link <?= isMenuActive(['/fees/payment/collect']) ?>" href="<?= Url::to(['/fees/payment/collect']) ?>">
                            <i class="fa-solid fa-hand-holding-dollar" aria-hidden="true"></i> Collect
                        </a>
                        <a class="nav-link <?= isMenuActive(['/fees/payment/index', '/fees/payment/receipt', '/fees/payment/allocate']) ?>" href="<?= Url::to(['/fees/payment/index']) ?>">
                            <i class="fa-solid fa-receipt" aria-hidden="true"></i> Receipts
                        </a>
                        <a class="nav-link <?= isMenuActive(['/fees/account/index', '/fees/account/create', '/fees/account/view', '/fees/account/generate-monthly']) ?>" href="<?= Url::to(['/fees/account/index']) ?>">
                            <i class="fa-solid fa-id-card" aria-hidden="true"></i> Accounts
                        </a>
                        <a class="nav-link <?= isMenuActive(['/fees/payment/adjustments']) ?>" href="<?= Url::to(['/fees/payment/adjustments']) ?>">
                            <i class="fa-solid fa-percent" aria-hidden="true"></i> Concessions
                        </a>
                        <a class="nav-link <?= isMenuActive(['/fees/payment/refunds', '/fees/payment/refund-create']) ?>" href="<?= Url::to(['/fees/payment/refunds']) ?>">
                            <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Refunds
                        </a>
                        <a class="nav-link <?= isMenuActive(['/fees/default/defaulters', '/fees/default/collections', '/fees/default/notifications']) ?>" href="<?= Url::to(['/fees/default/defaulters']) ?>">
                            <i class="fa-solid fa-chart-line" aria-hidden="true"></i> Reports
                        </a>
                        <a class="nav-link <?= isMenuActive(['/fees/setup/structures', '/fees/setup/structure-create', '/fees/setup/structure-update', '/fees/setup/structure-view', '/fees/setup/heads']) ?>" href="<?= Url::to(['/fees/setup/structures']) ?>">
                            <i class="fa-solid fa-sliders" aria-hidden="true"></i> Setup
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($canAccessEmployee): ?>
                <?php $isEmployeeActive = strpos($currentRoute, 'employee/') === 0; ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isEmployeeActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#employeeSubmenu"
                            aria-expanded="<?= $isEmployeeActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-user-tie crm-g-ico" aria-hidden="true"></i>
                        <span>Employees</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isEmployeeActive ? 'show' : '' ?> crm-submenu" id="employeeSubmenu">
                        <a class="nav-link <?= isMenuActive(['/employee/employee/index', '/employee/employee/view', '/employee/employee/update']) ?>" href="<?= Url::to(['/employee']) ?>">
                            <i class="fa-solid fa-users" aria-hidden="true"></i> Employees
                        </a>
                        <a class="nav-link <?= isMenuActive(['/employee/employee/create']) ?>" href="<?= Url::to(['/employee/employee/create']) ?>">
                            <i class="fa-solid fa-user-plus" aria-hidden="true"></i> Add Employee
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($canAccessUsers): ?>
                <?php $isUsersActive = strpos($currentRoute, 'users/') === 0 || strpos($currentRoute, 'user/') === 0; ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isUsersActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#usersSubmenu"
                            aria-expanded="<?= $isUsersActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-users-gear crm-g-ico" aria-hidden="true"></i>
                        <span>Users</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isUsersActive ? 'show' : '' ?> crm-submenu" id="usersSubmenu">
                        <a class="nav-link <?= isMenuActive(['/users/user/index', '/users/user/update', '/user/index', '/user/update']) ?>" href="<?= Url::to(['/users/user/index']) ?>">
                            <i class="fa-solid fa-users" aria-hidden="true"></i> Users
                        </a>
                        <a class="nav-link <?= isMenuActive(['/users/user/create', '/user/create']) ?>" href="<?= Url::to(['/users/user/create']) ?>">
                            <i class="fa-solid fa-user-plus" aria-hidden="true"></i> Add User
                        </a>
                        <a class="nav-link <?= isMenuActive(['/users/user/login-history', '/user/login-history']) ?>" href="<?= Url::to(['/users/user/login-history']) ?>">
                            <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Login History
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($canAccessRights): ?>
                <?php $isRightsActive = strpos($currentRoute, 'rights') === 0; ?>
                <div class="nav-item crm-menu-dropdown">
                    <button type="button"
                            class="crm-group-btn <?= $isRightsActive ? 'is-active' : 'collapsed' ?>"
                            data-bs-toggle="collapse" data-bs-target="#rightsSubmenu"
                            aria-expanded="<?= $isRightsActive ? 'true' : 'false' ?>">
                        <i class="fa-solid fa-shield-halved crm-g-ico" aria-hidden="true"></i>
                        <span>Roles &amp; Rights</span>
                        <i class="fa-solid fa-chevron-down crm-g-caret" aria-hidden="true"></i>
                    </button>
                    <div class="collapse <?= $isRightsActive ? 'show' : '' ?> crm-submenu" id="rightsSubmenu">
                        <?php if (Yii::$app->user->can('SuperAdmin') || Yii::$app->user->can('admin') || canAccessRoute('/rights/*') || canAccessRoute('/rights/assignment')): ?>
                            <a class="nav-link <?= isMenuActive(['/rights/assignment/index', '/rights/assignment/view', '/rights/assignment']) ?>" href="<?= Url::to(['/rights/assignment']) ?>">
                                <i class="fa-solid fa-user-shield" aria-hidden="true"></i> Assignments
                            </a>
                        <?php endif; ?>
                        <?php if (Yii::$app->user->can('SuperAdmin') || Yii::$app->user->can('admin') || canAccessRoute('/rights/*') || canAccessRoute('/rights/role')): ?>
                            <a class="nav-link <?= isMenuActive(['/rights/role/index', '/rights/role/view', '/rights/role/create', '/rights/role/update', '/rights/role']) ?>" href="<?= Url::to(['/rights/role']) ?>">
                                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Roles
                            </a>
                        <?php endif; ?>
                        <?php if (Yii::$app->user->can('SuperAdmin') || Yii::$app->user->can('admin') || canAccessRoute('/rights/*') || canAccessRoute('/rights/permission')): ?>
                            <a class="nav-link <?= isMenuActive(['/rights/permission/index', '/rights/permission/view', '/rights/permission/create', '/rights/permission/update', '/rights/permission']) ?>" href="<?= Url::to(['/rights/permission']) ?>">
                                <i class="fa-solid fa-key" aria-hidden="true"></i> Permissions
                            </a>
                        <?php endif; ?>
                        <?php if (Yii::$app->user->can('SuperAdmin') || Yii::$app->user->can('admin') || canAccessRoute('/rights/*') || canAccessRoute('/rights/route')): ?>
                            <a class="nav-link <?= isMenuActive(['/rights/route/index', '/rights/route/create', '/rights/route']) ?>" href="<?= Url::to(['/rights/route']) ?>">
                                <i class="fa-solid fa-route" aria-hidden="true"></i> Routes
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (Yii::$app->user->isGuest): ?>
                <a class="nav-link <?= isMenuActive(['/admission/enquiry/public', '/admission/enquiry/success']) ?>" href="<?= Url::to(['/admission/enquiry/public']) ?>">
                    <i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Admission Enquiry
                </a>
            <?php endif; ?>

            <div class="crm-sidebar-foot">
                <?php if (!Yii::$app->user->isGuest): ?>
                    <a class="nav-link text-danger" href="<?= Url::to(['/site/logout']) ?>" data-method="post">
                        <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Logout
                    </a>
                <?php else: ?>
                    <a class="nav-link" href="<?= Url::to(['/site/login']) ?>">
                        <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Login
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="crm-main" id="main-content">
        <header class="crm-topbar">
            <div class="crm-topbar-left">
                <button class="crm-mobile-toggle" type="button" id="crmSidebarToggle" aria-label="Toggle navigation">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                </button>

                <?php if (!empty($this->params['breadcrumbs'])): ?>
                    <?= Breadcrumbs::widget([
                        'links' => $this->params['breadcrumbs'],
                        'options' => ['class' => 'breadcrumb crm-breadcrumb'],
                    ]) ?>
                <?php else: ?>
                    <span class="fw-semibold small text-muted"><?= Html::encode($this->title ?: 'Dashboard') ?></span>
                <?php endif; ?>
            </div>

            <div class="crm-topbar-right">
                <?php if ($hasQuickActions): ?>
                    <div class="dropdown">
                        <button type="button" class="crm-top-btn crm-top-btn-pri dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i> Quick Actions
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                            <?php if ($canAccessStudent): ?>
                                <li><?= Html::a('<i class="fa-solid fa-user-plus me-2" aria-hidden="true"></i> Add Student', ['/student/stu-master/create'], ['class' => 'dropdown-item']) ?></li>
                            <?php endif; ?>
                            <?php if ($canAccessAdmission): ?>
                                <li><?= Html::a('<i class="fa-solid fa-file-circle-plus me-2" aria-hidden="true"></i> New Admission', ['/admission/application/create'], ['class' => 'dropdown-item']) ?></li>
                            <?php endif; ?>
                            <?php if ($canAccessFees): ?>
                                <li><?= Html::a('<i class="fa-solid fa-indian-rupee-sign me-2" aria-hidden="true"></i> Collect Fee', ['/fees/payment/collect'], ['class' => 'dropdown-item']) ?></li>
                            <?php endif; ?>
                            <?php if ($canAccessAttendance): ?>
                                <li><?= Html::a('<i class="fa-solid fa-clipboard-check me-2" aria-hidden="true"></i> Take Attendance', ['/academic/attendance/index'], ['class' => 'dropdown-item']) ?></li>
                            <?php endif; ?>
                            <?php if ($canManageExam): ?>
                                <li><?= Html::a('<i class="fa-solid fa-file-signature me-2" aria-hidden="true"></i> New Exam', ['/exam/exam/create'], ['class' => 'dropdown-item']) ?></li>
                            <?php endif; ?>
                            <?php if ($canAccessEmployee): ?>
                                <li><?= Html::a('<i class="fa-solid fa-user-tie me-2" aria-hidden="true"></i> Add Employee', ['/employee/employee/create'], ['class' => 'dropdown-item']) ?></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="dropdown crm-user-area">
                    <?php if (!Yii::$app->user->isGuest): ?>
                        <a href="#" class="dropdown-toggle crm-top-btn" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-circle-user crm-user-ico" aria-hidden="true"></i>
                            <span><?= Html::encode(Yii::$app->user->identity->username ?? 'Account') ?></span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                            <li>
                                <div class="px-3 py-1 text-muted small">
                                    Signed in as <strong><?= Html::encode(Yii::$app->user->identity->username) ?></strong>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <?= Html::a('<i class="fa-solid fa-key me-2" aria-hidden="true"></i> Change Password', ['/site/change-password'], ['class' => 'dropdown-item']) ?>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <?= Html::a('<i class="fa-solid fa-right-from-bracket me-2 text-danger" aria-hidden="true"></i> Logout', ['/site/logout'], [
                                    'data-method' => 'post',
                                    'class' => 'dropdown-item text-danger'
                                ]) ?>
                            </li>
                        </ul>
                    <?php else: ?>
                        <?= Html::a('<i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> Login', ['/site/login'], ['class' => 'crm-top-btn crm-top-btn-pri']) ?>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <div class="crm-content container-fluid px-0">
            <?php foreach (Yii::$app->session->getAllFlashes() as $type => $message): ?>
                <?php
                $tone = $type === 'error' ? 'danger' : (isset($flashIcons[$type]) ? $type : 'info');
                ?>
                <div class="alert alert-dismissible fade show fx-flash fx-flash-<?= $tone ?>" role="alert">
                    <i class="fa-solid <?= $flashIcons[$tone] ?>" aria-hidden="true"></i>
                    <span><?= Html::encode($message) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endforeach; ?>

            <?= $content ?>
        </div>
    </main>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const sidebarToggle = document.getElementById('crmSidebarToggle');
    const sidebarBackdrop = document.getElementById('crmSidebarBackdrop');
    const sidebar = document.getElementById('crmSidebar');

    function closeSidebar() {
        body.classList.remove('sidebar-open');
    }

    function openSidebar() {
        body.classList.add('sidebar-open');
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            if (body.classList.contains('sidebar-open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });
    }

    if (sidebarBackdrop) {
        sidebarBackdrop.addEventListener('click', closeSidebar);
    }

    if (sidebar) {
        sidebar.querySelectorAll('a.nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    closeSidebar();
                }
            });
        });
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) {
            closeSidebar();
        }
    });
});
</script>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
