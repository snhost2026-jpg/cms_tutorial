# Step 0 — Redesign Audit

Generated on branch `redesign/structure`.

## 1. Current Shell, Layouts, CSS, Config & Modules Summary

### Layouts (`views/layouts/*.php`)
- **`views/layouts/main.php`** (active app shell):
  - Registers `AppAsset`, Bootstrap 5.3.3 CDN CSS/JS, and Font Awesome 6.5.2 CDN CSS.
  - Defines Scholar-aligned CSS variables (`--crm-primary: #5b3fd9`, `--crm-primary-dark: #4a31b8`, `--crm-bg: #f8f7fc`, `--crm-card: #ffffff`, `--crm-text: #1b1b3a`, `--crm-muted: #6b6a80`, `--crm-border: #e8e6f0`, `--crm-sidebar: #1b1b3a`, `--crm-radius: 16px`, `--sidebar-width: 280px`).
  - Left sticky sidebar (`.crm-sidebar`) with mobile slide-over drawer (`#crmSidebar`, `#crmSidebarToggle`, `#crmSidebarBackdrop`).
  - Top bar (`.crm-topbar`) showing logo, app name, user dropdown (username, Change Password `/site/change-password`, Logout `/site/logout`), plus `.crm-page-head` with `$this->title` and `Breadcrumbs` (`$this->params['breadcrumbs']`).
  - Renders `Yii::$app->session->getAllFlashes()` inside `.crm-content` (duplicated in 22 module views).
- **`views/layouts/login.php`** (minimal auth shell):
  - Used for login/OTP pages; renders centered `.login-area` with logo/title card and `$content` without sidebar.
- **`views/layouts/_head.php`, `_header.php`, `_footer.php`**:
  - Legacy Yii2 basic navbar/footer partials (currently unused by `main.php`).

### Global CSS (`web/css/*`)
- `web/css/site.css` (326 lines): Yii2 basic template styles (`main > .container`, `.asc`/`.desc`, `.hint-block`, `.error-summary`, login input-group rules). Loaded via `AppAsset` (`web/css/site.css`).
- `web/css/crm-premium.css` (382 lines): Legacy CRM blue-theme CSS (not registered in `main.php`).

### Config (`config/web.php`) & `Module.php` Files
- `config/web.php`:
  - `as access` (`mdm\admin\components\AccessControl`) allows `site/*`, `login`, `logout`, `enquiry`, `admission/enquiry/public`, `admission/enquiry/success` (plus `debug/*`, `gii/*` in dev).
  - Modules configured: `rights` (`mdm\admin\Module` with `viewPath => '@app/views/rights'`), `users`, `academic`, `timetable`, `course`, `employee`, `exam`, `fees`, `admission`, `student` (`StudentModule`).
  - Pretty URLs enabled (`urlManager`).
- `Module.php` files:
  - `academic`: `defaultRoute = 'attendance/index'`
  - `admission`: `defaultRoute = 'application/index'`, `resolveAcademicLists()`
  - `course`: `defaultRoute = 'directory/index'`
  - `employee`: `defaultRoute = 'employee/index'`
  - `exam`: `defaultRoute = 'exam/index'`, `resolveAcademicLists()`
  - `fees`: `defaultRoute = 'default/index'`, `resolveFeeLists()`
  - `student` (`StudentModule.php`): `defaultRoute = 'stu-master/index'`, `createLogin = true`, `classLists` closures
  - `timetable`: `defaultRoute = 'timetable/index'`, `resolvePlacementLists()`
  - `users`: `defaultRoute = 'user'`

### Current Navigation Items & Permission Conditions (`views/layouts/main.php`)
- **Dashboard**: `/site/index` (always visible when authenticated)
- **Student Dashboard**: `/site/student-dashboard` (`$canAccessStudent`: `SuperAdmin`, `admin`, `manageStudent`, `manageRbac`, or route `/student/*`, `/student/stu-master/index`, `/student`)
- **Employee Dashboard**: `/site/employee-dashboard` (`$canAccessEmployee`: `SuperAdmin`, `admin`, `manageEmployee`, `manageRbac`, or route `/employee/*`, `/employee/index`)
- **Course Management** (`/course`, Courses/Subjects/Batches/Sections): `$canAccessCourse` (`SuperAdmin`, `admin`, `manageCourse`, `manageAcademic`, `manageRbac`, or `/course/*`, `/academic/directory/*`, `/course`)
- **Academic** (Take Attendance, History, Subject Assign Teacher): `$canAccessAttendance` (`SuperAdmin`, `admin`, `manageAcademic`, `manageStudent`, `manageRbac`, or `/academic/attendance/*`, `/academic/subject-assign/*`, `/attendance`)
- **Timetable** (Weekly Timetable, Builder, Add Class Slot, All Slots): `$canAccessTimetable` (`SuperAdmin`, `admin`, `manageTimetable`, `manageAcademic`, `manageRbac`, or `/timetable/*`, `/timetable/timetable/index`, `/timetable`)
- **Employee Management** (All Employees, Add Employee): `$canAccessEmployee`
- **Student Management** (All Students, Add Student, Trash / Deleted): `$canAccessStudent`
- **Admissions** (Applications, New Admission, Enquiries, Public Enquiry Page): `$canAccessAdmission` (`SuperAdmin`, `admin`, `manageAdmission`, `manageStudent`, `manageRbac`, or `/admission/*`, `/admission/application/index`, `/admission`)
- **Fee Management** (Overview, Student Accounts, Collect Fee, Receipts & Payments, Concessions, Refunds, Defaulters & Reports, Fee Setup): `$canAccessFees` (`SuperAdmin`, `admin`, `manageFees`, `manageFinancialRecords`, `manageRbac`, or `/fees/*`, `/fees/default/index`, `/fees`)
- **Online Exams** (Manage Exams, Question Bank under `$canManageExam`; My Exams under `$canTakeExam`)
- **Users & Access** (All Users, Add User, Login History, plus Assignments/Roles/Permissions/Routes under `$canAccessUsersAndRights` and per-item `canAccessRoute('/rights/...')`)
- **Guest links**: Admission Enquiry (`/admission/enquiry/public`), Login (`/site/login`)

## 2. Module Views Audit (`modules/*/views`)

| File | Category | Page Type | Inline `style=""` | Stray Hex | Duplicated Flash |
|---|---|---|---:|---:|:---:|
| `modules/academic/views/attendance/history.php` | MIGRATED | list | 0 | 0 | no |
| `modules/academic/views/attendance/index.php` | MIGRATED | workflow | 0 | 0 | yes |
| `modules/academic/views/attendance/view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/academic/views/subject-assign/index.php` | MIGRATED | workflow | 0 | 0 | yes |
| `modules/admission/views/application/_form.php` | PARTIAL | form | 3 | 0 | no |
| `modules/admission/views/application/create.php` | PARTIAL | form | 0 | 2 | no |
| `modules/admission/views/application/index.php` | PARTIAL | list | 3 | 4 | no |
| `modules/admission/views/application/update.php` | PARTIAL | form | 0 | 2 | no |
| `modules/admission/views/application/view.php` | PARTIAL | detail | 4 | 4 | no |
| `modules/admission/views/enquiry/create.php` | PARTIAL | form | 0 | 2 | no |
| `modules/admission/views/enquiry/index.php` | PARTIAL | list | 3 | 4 | no |
| `modules/admission/views/enquiry/public.php` | PARTIAL | public | 0 | 2 | no |
| `modules/admission/views/enquiry/success.php` | PARTIAL | public | 1 | 0 | no |
| `modules/admission/views/enquiry/view.php` | PARTIAL | detail | 2 | 2 | no |
| `modules/course/views/directory/form.php` | MIGRATED | form | 0 | 0 | no |
| `modules/course/views/directory/index.php` | MIGRATED | list | 0 | 0 | no |
| `modules/course/views/directory/records.php` | MIGRATED | list | 0 | 0 | yes |
| `modules/course/views/directory/view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/employee/views/employee/_form.php` | MIGRATED | form | 0 | 0 | no |
| `modules/employee/views/employee/_profile.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/employee/views/employee/create.php` | MIGRATED | form | 0 | 0 | no |
| `modules/employee/views/employee/index.php` | MIGRATED | list | 0 | 0 | yes |
| `modules/employee/views/employee/update.php` | MIGRATED | form | 0 | 0 | no |
| `modules/employee/views/employee/view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/exam/views/exam/_form.php` | PARTIAL | form | 3 | 0 | no |
| `modules/exam/views/exam/attempt-view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/exam/views/exam/create.php` | PARTIAL | form | 0 | 2 | no |
| `modules/exam/views/exam/index.php` | PARTIAL | list | 0 | 16 | yes |
| `modules/exam/views/exam/questions.php` | PARTIAL | workflow | 1 | 16 | yes |
| `modules/exam/views/exam/results.php` | PARTIAL | dashboard | 2 | 2 | no |
| `modules/exam/views/exam/update.php` | PARTIAL | form | 0 | 2 | no |
| `modules/exam/views/exam/view.php` | PARTIAL | detail | 5 | 15 | yes |
| `modules/exam/views/question/_form.php` | PARTIAL | form | 1 | 0 | no |
| `modules/exam/views/question/create.php` | PARTIAL | form | 0 | 14 | yes |
| `modules/exam/views/question/index.php` | PARTIAL | list | 0 | 16 | yes |
| `modules/exam/views/question/update.php` | PARTIAL | form | 0 | 2 | no |
| `modules/exam/views/take/index.php` | PARTIAL | list | 2 | 14 | yes |
| `modules/exam/views/take/instructions.php` | PARTIAL | workflow | 2 | 2 | yes |
| `modules/exam/views/take/paper.php` | PARTIAL | workflow | 11 | 6 | no |
| `modules/exam/views/take/result.php` | PARTIAL | workflow | 4 | 12 | yes |
| `modules/fees/views/_nav.php` | PARTIAL | nav | 0 | 12 | yes |
| `modules/fees/views/account/create.php` | PARTIAL | form | 0 | 2 | no |
| `modules/fees/views/account/generate-monthly.php` | PARTIAL | workflow | 0 | 2 | no |
| `modules/fees/views/account/index.php` | PARTIAL | list | 2 | 4 | no |
| `modules/fees/views/account/view.php` | PARTIAL | detail | 12 | 4 | no |
| `modules/fees/views/default/collections.php` | PARTIAL | dashboard | 0 | 4 | no |
| `modules/fees/views/default/defaulters.php` | PARTIAL | dashboard | 0 | 4 | no |
| `modules/fees/views/default/index.php` | PARTIAL | dashboard | 1 | 5 | no |
| `modules/fees/views/default/notifications.php` | PARTIAL | dashboard | 0 | 2 | no |
| `modules/fees/views/payment/adjustments.php` | PARTIAL | list | 0 | 4 | no |
| `modules/fees/views/payment/allocate.php` | PARTIAL | workflow | 0 | 4 | no |
| `modules/fees/views/payment/collect.php` | PARTIAL | workflow | 4 | 4 | no |
| `modules/fees/views/payment/index.php` | PARTIAL | list | 0 | 4 | no |
| `modules/fees/views/payment/receipt.php` | PARTIAL | print | 6 | 5 | no |
| `modules/fees/views/payment/refund-create.php` | PARTIAL | form | 1 | 4 | no |
| `modules/fees/views/payment/refunds.php` | PARTIAL | list | 0 | 4 | no |
| `modules/fees/views/setup/heads.php` | PARTIAL | list | 0 | 4 | no |
| `modules/fees/views/setup/structure-form.php` | PARTIAL | form | 0 | 2 | no |
| `modules/fees/views/setup/structures.php` | PARTIAL | list | 0 | 4 | no |
| `modules/fees/views/setup/structure-view.php` | PARTIAL | detail | 0 | 5 | no |
| `modules/student/views/stu-master/_form.php` | PARTIAL | form | 8 | 0 | no |
| `modules/student/views/stu-master/_profile.php` | PARTIAL | detail | 4 | 2 | no |
| `modules/student/views/stu-master/create.php` | PARTIAL | form | 0 | 14 | yes |
| `modules/student/views/stu-master/index.php` | PARTIAL | list | 0 | 16 | yes |
| `modules/student/views/stu-master/trash.php` | PARTIAL | list | 0 | 14 | yes |
| `modules/student/views/stu-master/update.php` | PARTIAL | form | 0 | 14 | yes |
| `modules/student/views/stu-master/view.php` | PARTIAL | detail | 0 | 12 | yes |
| `modules/timetable/views/timetable/_form.php` | PARTIAL | form | 3 | 0 | no |
| `modules/timetable/views/timetable/builder.php` | MIGRATED | workflow | 0 | 0 | yes |
| `modules/timetable/views/timetable/create.php` | PARTIAL | form | 0 | 2 | no |
| `modules/timetable/views/timetable/index.php` | PARTIAL | list | 2 | 1 | yes |
| `modules/timetable/views/timetable/list.php` | PARTIAL | list | 0 | 14 | yes |
| `modules/timetable/views/timetable/update.php` | PARTIAL | form | 0 | 2 | no |
| `modules/timetable/views/timetable/view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/users/views/auth-assignment/_form.php` | PARTIAL | form | 0 | 0 | no |
| `modules/users/views/auth-assignment/_search.php` | LEGACY | list | 0 | 0 | no |
| `modules/users/views/auth-assignment/create.php` | MIGRATED | form | 0 | 0 | no |
| `modules/users/views/auth-assignment/index.php` | MIGRATED | list | 0 | 0 | no |
| `modules/users/views/auth-assignment/role.php` | MIGRATED | workflow | 0 | 0 | no |
| `modules/users/views/auth-assignment/roles.php` | MIGRATED | list | 0 | 0 | no |
| `modules/users/views/auth-assignment/user.php` | MIGRATED | workflow | 0 | 0 | no |
| `modules/users/views/auth-assignment/view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/users/views/user/create.php` | MIGRATED | form | 0 | 0 | no |
| `modules/users/views/user/index.php` | MIGRATED | list | 0 | 0 | yes |
| `modules/users/views/user/login-history.php` | MIGRATED | list | 0 | 0 | no |
| `modules/users/views/user/reset-password.php` | MIGRATED | form | 0 | 0 | no |
| `modules/users/views/user/update.php` | MIGRATED | form | 0 | 0 | no |
| `modules/academic/views/attendance/history.php` | MIGRATED | list | 0 | 0 | no |
| `modules/academic/views/attendance/index.php` | MIGRATED | workflow | 0 | 0 | yes |
| `modules/academic/views/attendance/view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/academic/views/subject-assign/index.php` | MIGRATED | workflow | 0 | 0 | yes |
| `modules/admission/views/application/_form.php` | PARTIAL | form | 3 | 0 | no |
| `modules/admission/views/application/create.php` | PARTIAL | form | 0 | 2 | no |
| `modules/admission/views/application/index.php` | PARTIAL | list | 3 | 4 | no |
| `modules/admission/views/application/update.php` | PARTIAL | form | 0 | 2 | no |
| `modules/admission/views/application/view.php` | PARTIAL | detail | 4 | 4 | no |
| `modules/admission/views/enquiry/create.php` | PARTIAL | form | 0 | 2 | no |
| `modules/admission/views/enquiry/index.php` | PARTIAL | list | 3 | 4 | no |
| `modules/admission/views/enquiry/public.php` | PARTIAL | public | 0 | 2 | no |
| `modules/admission/views/enquiry/success.php` | PARTIAL | public | 1 | 0 | no |
| `modules/admission/views/enquiry/view.php` | PARTIAL | detail | 2 | 2 | no |
| `modules/course/views/directory/form.php` | MIGRATED | form | 0 | 0 | no |
| `modules/course/views/directory/index.php` | MIGRATED | list | 0 | 0 | no |
| `modules/course/views/directory/records.php` | MIGRATED | list | 0 | 0 | yes |
| `modules/course/views/directory/view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/employee/views/employee/_form.php` | MIGRATED | form | 0 | 0 | no |
| `modules/employee/views/employee/_profile.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/employee/views/employee/create.php` | MIGRATED | form | 0 | 0 | no |
| `modules/employee/views/employee/index.php` | MIGRATED | list | 0 | 0 | yes |
| `modules/employee/views/employee/update.php` | MIGRATED | form | 0 | 0 | no |
| `modules/employee/views/employee/view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/exam/views/exam/_form.php` | PARTIAL | form | 3 | 0 | no |
| `modules/exam/views/exam/attempt-view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/exam/views/exam/create.php` | PARTIAL | form | 0 | 2 | no |
| `modules/exam/views/exam/index.php` | PARTIAL | list | 0 | 16 | yes |
| `modules/exam/views/exam/questions.php` | PARTIAL | workflow | 1 | 16 | yes |
| `modules/exam/views/exam/results.php` | PARTIAL | dashboard | 2 | 2 | no |
| `modules/exam/views/exam/update.php` | PARTIAL | form | 0 | 2 | no |
| `modules/exam/views/exam/view.php` | PARTIAL | detail | 5 | 15 | yes |
| `modules/exam/views/question/_form.php` | PARTIAL | form | 1 | 0 | no |
| `modules/exam/views/question/create.php` | PARTIAL | form | 0 | 14 | yes |
| `modules/exam/views/question/index.php` | PARTIAL | list | 0 | 16 | yes |
| `modules/exam/views/question/update.php` | PARTIAL | form | 0 | 2 | no |
| `modules/exam/views/take/index.php` | PARTIAL | list | 2 | 14 | yes |
| `modules/exam/views/take/instructions.php` | PARTIAL | workflow | 2 | 2 | yes |
| `modules/exam/views/take/paper.php` | PARTIAL | workflow | 11 | 6 | no |
| `modules/exam/views/take/result.php` | PARTIAL | workflow | 4 | 12 | yes |
| `modules/fees/views/_nav.php` | PARTIAL | nav | 0 | 12 | yes |
| `modules/fees/views/account/create.php` | PARTIAL | form | 0 | 2 | no |
| `modules/fees/views/account/generate-monthly.php` | PARTIAL | workflow | 0 | 2 | no |
| `modules/fees/views/account/index.php` | PARTIAL | list | 2 | 4 | no |
| `modules/fees/views/account/view.php` | PARTIAL | detail | 12 | 4 | no |
| `modules/fees/views/default/collections.php` | PARTIAL | dashboard | 0 | 4 | no |
| `modules/fees/views/default/defaulters.php` | PARTIAL | dashboard | 0 | 4 | no |
| `modules/fees/views/default/index.php` | PARTIAL | dashboard | 1 | 5 | no |
| `modules/fees/views/default/notifications.php` | PARTIAL | dashboard | 0 | 2 | no |
| `modules/fees/views/payment/adjustments.php` | PARTIAL | list | 0 | 4 | no |
| `modules/fees/views/payment/allocate.php` | PARTIAL | workflow | 0 | 4 | no |
| `modules/fees/views/payment/collect.php` | PARTIAL | workflow | 4 | 4 | no |
| `modules/fees/views/payment/index.php` | PARTIAL | list | 0 | 4 | no |
| `modules/fees/views/payment/receipt.php` | PARTIAL | print | 6 | 5 | no |
| `modules/fees/views/payment/refund-create.php` | PARTIAL | form | 1 | 4 | no |
| `modules/fees/views/payment/refunds.php` | PARTIAL | list | 0 | 4 | no |
| `modules/fees/views/setup/heads.php` | PARTIAL | list | 0 | 4 | no |
| `modules/fees/views/setup/structure-form.php` | PARTIAL | form | 0 | 2 | no |
| `modules/fees/views/setup/structures.php` | PARTIAL | list | 0 | 4 | no |
| `modules/fees/views/setup/structure-view.php` | PARTIAL | detail | 0 | 5 | no |
| `modules/student/views/stu-master/_form.php` | PARTIAL | form | 8 | 0 | no |
| `modules/student/views/stu-master/_profile.php` | PARTIAL | detail | 4 | 2 | no |
| `modules/student/views/stu-master/create.php` | PARTIAL | form | 0 | 14 | yes |
| `modules/student/views/stu-master/index.php` | PARTIAL | list | 0 | 16 | yes |
| `modules/student/views/stu-master/trash.php` | PARTIAL | list | 0 | 14 | yes |
| `modules/student/views/stu-master/update.php` | PARTIAL | form | 0 | 14 | yes |
| `modules/student/views/stu-master/view.php` | PARTIAL | detail | 0 | 12 | yes |
| `modules/timetable/views/timetable/_form.php` | PARTIAL | form | 3 | 0 | no |
| `modules/timetable/views/timetable/builder.php` | MIGRATED | workflow | 0 | 0 | yes |
| `modules/timetable/views/timetable/create.php` | PARTIAL | form | 0 | 2 | no |
| `modules/timetable/views/timetable/index.php` | PARTIAL | list | 2 | 1 | yes |
| `modules/timetable/views/timetable/list.php` | PARTIAL | list | 0 | 14 | yes |
| `modules/timetable/views/timetable/update.php` | PARTIAL | form | 0 | 2 | no |
| `modules/timetable/views/timetable/view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/users/views/auth-assignment/_form.php` | PARTIAL | form | 0 | 0 | no |
| `modules/users/views/auth-assignment/_search.php` | LEGACY | list | 0 | 0 | no |
| `modules/users/views/auth-assignment/create.php` | MIGRATED | form | 0 | 0 | no |
| `modules/users/views/auth-assignment/index.php` | MIGRATED | list | 0 | 0 | no |
| `modules/users/views/auth-assignment/role.php` | MIGRATED | workflow | 0 | 0 | no |
| `modules/users/views/auth-assignment/roles.php` | MIGRATED | list | 0 | 0 | no |
| `modules/users/views/auth-assignment/user.php` | MIGRATED | workflow | 0 | 0 | no |
| `modules/users/views/auth-assignment/view.php` | MIGRATED | detail | 0 | 0 | no |
| `modules/users/views/user/create.php` | MIGRATED | form | 0 | 0 | no |
| `modules/users/views/user/index.php` | MIGRATED | list | 0 | 0 | yes |
| `modules/users/views/user/login-history.php` | MIGRATED | list | 0 | 0 | no |
| `modules/users/views/user/reset-password.php` | MIGRATED | form | 0 | 0 | no |
| `modules/users/views/user/update.php` | MIGRATED | form | 0 | 0 | no |

**Totals (87 files):** 28 MIGRATED, 58 PARTIAL, 1 LEGACY; 90 inline style attributes; 315 stray hex occurrences; 22 duplicated flash blocks.
