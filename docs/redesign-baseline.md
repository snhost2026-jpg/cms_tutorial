# Step 0 — Behavior Baseline

Generated on branch `redesign/structure` prior to any structural redesign edits.

## 1. Reachable Routes Inventory

### Sidebar & Topbar (`views/layouts/main.php`)
- **Site / Dashboards**: `/site/index`, `/site/student-dashboard`, `/site/student-profile`, `/site/my-receipt`, `/site/employee-dashboard`, `/site/employee-profile`, `/site/change-password`, `/site/login`, `/site/logout`
- **Course Management**: `/course` (`/course/directory/index`), `/course/directory/records?entity={courses|subjects|batches|sections}`, `/course/directory/create?entity=...`, `/course/directory/view`, `/course/directory/update`, `/course/directory/delete`
- **Academic**: `/academic/attendance/index`, `/academic/attendance/history`, `/academic/attendance/view`, `/academic/subject-assign/index`, `/academic/subject-assign/delete`
- **Timetable**: `/timetable/timetable/index`, `/timetable/timetable/builder`, `/timetable/timetable/create`, `/timetable/timetable/list`, `/timetable/timetable/view`, `/timetable/timetable/update`, `/timetable/timetable/delete`, `/timetable/timetable/toggle-status`
- **Employee**: `/employee` (`/employee/employee/index`), `/employee/employee/create`, `/employee/employee/view`, `/employee/employee/update`, `/employee/employee/delete`
- **Student**: `/student/stu-master/index`, `/student/stu-master/create`, `/student/stu-master/view`, `/student/stu-master/update`, `/student/stu-master/trash`, `/student/stu-master/restore`, `/student/stu-master/export`
- **Admission**: `/admission/application/index`, `/admission/application/create`, `/admission/application/view`, `/admission/application/update`, `/admission/application/delete`, `/admission/application/set-status`, `/admission/enquiry/index`, `/admission/enquiry/create`, `/admission/enquiry/view`, `/admission/enquiry/delete`, `/admission/enquiry/public`, `/admission/enquiry/success`
- **Fees**: `/fees/default/index`, `/fees/default/collections`, `/fees/default/defaulters`, `/fees/default/notifications`, `/fees/default/queue-reminder`, `/fees/default/queue-bulk-reminders`, `/fees/default/mark-notification`, `/fees/account/index`, `/fees/account/create`, `/fees/account/view`, `/fees/account/generate-monthly`, `/fees/account/generate-account-month`, `/fees/account/cancel-demand`, `/fees/payment/index`, `/fees/payment/collect`, `/fees/payment/allocate`, `/fees/payment/confirm`, `/fees/payment/reverse`, `/fees/payment/receipt`, `/fees/payment/adjustments`, `/fees/payment/adjustment-approve`, `/fees/payment/adjustment-reject`, `/fees/payment/refunds`, `/fees/payment/refund-create`, `/fees/payment/refund-status`, `/fees/setup/structures`, `/fees/setup/structure-create`, `/fees/setup/structure-update`, `/fees/setup/structure-view`, `/fees/setup/template-delete`, `/fees/setup/item-delete`, `/fees/setup/heads`, `/fees/setup/head-toggle`
- **Online Exams**: `/exam/exam/index`, `/exam/exam/create`, `/exam/exam/update`, `/exam/exam/view`, `/exam/exam/delete`, `/exam/exam/set-status`, `/exam/exam/questions`, `/exam/exam/results`, `/exam/exam/attempt-view`, `/exam/exam/export-results`, `/exam/question/index`, `/exam/question/create`, `/exam/question/update`, `/exam/question/delete`, `/exam/take/index`, `/exam/take/instructions`, `/exam/take/start`, `/exam/take/paper`, `/exam/take/save-answer`, `/exam/take/submit`, `/exam/take/result`
- **Users & Rights**: `/users/user/index`, `/users/user/create`, `/users/user/update`, `/users/user/reset-password`, `/users/user/toggle-status`, `/users/user/check-username`, `/users/user/login-history`, `/users/auth-assignment/index`, `/users/auth-assignment/roles`, `/users/auth-assignment/role`, `/users/auth-assignment/user`, `/users/auth-assignment/create`, `/users/auth-assignment/view`, `/users/auth-assignment/delete`, `/users/auth-assignment/sync-routes`, `/users/auth-assignment/create-role`, `/users/auth-assignment/assign`, `/users/auth-assignment/revoke`, `/users/auth-assignment/assign-role`, `/users/auth-assignment/revoke-role`, `/rights/assignment`, `/rights/assignment/view`, `/rights/assignment/assign`, `/rights/assignment/revoke`, `/rights/role`, `/rights/permission`, `/rights/route`

## 2. Forms, Input Names & IDs

- **`academic/attendance/index.php`**: GET `section_id`, `subject_id`, `date`; POST `section_id`, `subject_id`, `attendance_date`, `attendance[<stu_master_id>]`
- **`academic/attendance/history.php`**: `StudentAttendanceSearch` (`#section_id`, `#subject_id`, `#date_from`, `#date_to`)
- **`academic/subject-assign/index.php`**: `SubjectAssign` (`#subjectassign-course_id`, `#subjectassign-batch_id`, `#subjectassign-section_id`, `#subjectassign-subject_code`, `employ_master_id`); `SubjectAssignSearch` (`q`, `course_id`, `employ_master_id`)
- **`admission/application/_form.php`**: `first_name`, `middle_name`, `last_name`, `gender`, `dob`, `phone`, `whatsapp_no`, `email`, `admission_date`, `status`, `course_id`, `batch_id`, `section_id`, `father_name`, `father_mobile`, `mother_name`, `guardian_name`, `address_line`, `city`, `state`, `pincode`, `prev_school_name`, `prev_class`, `remarks`
- **`admission/application/index.php`**: `q`, `course_id`, `batch_id`, `status`
- **`admission/enquiry/create.php`**: `student_name`, `phone`, `email`, `guardian_name`, `course_id`, `previous_school`, `follow_up_date`, `message`
- **`admission/enquiry/public.php`**: `student_name`, `phone`, `email`, `guardian_name`, `course_id`, `previous_school`, `message`
- **`admission/enquiry/view.php`**: `status`, `follow_up_date`, `staff_remarks`
- **`admission/enquiry/index.php`**: `q`, `course_id`, `status`
- **`course/directory/form.php`**: dynamic `$definition['fields']` (`#section-course_id`, `#section-batch_id` for `sections`)
- **`course/directory/records.php`**: `entity`, `q`, `course_id`, `batch_id`, `active`
- **`employee/employee/_form.php`**: `employee_code`, `emp_application_no`, `employee_type`, `designation`, `department`, `emp_joining_date`, `is_status`, `emp_title`, `emp_first_name`, `emp_middle_name`, `emp_last_name`, `emp_gender`, `emp_dob`, `emp_birthplace`, `emp_religion`, `emp_aadhaar`, `emp_mobile_no`, `emp_whatsapp_no`, `emp_email_id`, `address_line`, `city`, `state`, `pincode`, `emp_father_*`, `emp_mother_*`, `emp_guardian_*`, `previous_employer_name`, `previous_designation`, `emergency_contact_name`, `emergency_contact_phone`
- **`employee/employee/index.php`**: `EmployeeSearch` (`#employee-search`, `#employee-type`, `#employee-status`)
- **`exam/exam/_form.php`**: `title`, `status`, `description`, `course_id`, `batch_id`, `section_id`, `subject_id`, `start_time`, `end_time`, `duration_minutes`, `pass_percentage`, `shuffle_questions`, `show_result`
- **`exam/exam/index.php`**: `q`, `course_id`, `batch_id`, `status`
- **`exam/exam/questions.php`**: `action_type`, `course_id`, `subject_id`, `difficulty`, `question_ids[]`
- **`exam/question/_form.php`**: `course_id`, `subject_id`, `marks`, `difficulty`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`
- **`exam/question/index.php`**: `q`, `course_id`, `subject_id`, `difficulty`
- **`fees/account/create.php`**: `student_id`, `fee_structure_id`, `course_id`, `batch_id`, `academic_session_id`, `enrollment_date`, `installment_mode`, `billing_day`, `remarks`, `custom_installments[idx][fee_head_id|demand_name|amount|due_date]`
- **`fees/account/generate-monthly.php`**: `month`, `course_id`, `batch_id`
- **`fees/account/index.php`**: `q`, `student_id`, `course_id`, `status`
- **`fees/account/view.php`**: `month`, ad-hoc demand inputs, adjustment inputs (`#chk-adj-approve`)
- **`fees/default/collections.php`**: `date`, `payment_mode`, `payment_status`
- **`fees/default/defaulters.php`**: `channel`, `course_id`, `batch_id`
- **`fees/payment/collect.php`**: `account_id`, `amount_paid`, `payment_mode`, `payment_status`, `payment_date`, `transaction_reference`, `payment_gateway`, `gateway_payment_id`, `remarks`, `#mode-auto`, `#mode-manual`, `#mode-none`
- **`fees/payment/allocate.php`**: `#al-auto`, `#al-manual`
- **`fees/payment/index.php`**: `q`, `payment_status`, `payment_mode`, `date`
- **`fees/payment/refund-create.php`**: `refund_reference`, `refund_amount`, `refund_mode`, `reason`, `#chk-rfd-complete`
- **`fees/setup/heads.php`**: `fee_head_code`, `fee_head_name`, `description`, `is_recurring`, `is_refundable`, `status`
- **`fees/setup/structure-form.php`**: `structure_name`, `fee_model`, `currency_code`, `academic_session_id`, `course_id`, `batch_id`, `branch_id`, `effective_from`, `effective_to`, `status`
- **`fees/setup/structures.php`**: `q`, `course_id`, `fee_model`
- **`student/stu-master/_form.php`**: `StuMaster` + `StuInfo` fields + `profileImageFile`
- **`timetable/timetable/_form.php`**: `academic_session_id`, `course_id`, `batch_id`, `section_id`, `subject_id`, `employee_id`, `day_of_week`, `start_time`, `end_time`, `class_type`, `room_id`, `effective_from`, `effective_to`, `status`, `#tt-day-N`
- **`timetable/timetable/builder.php`**: `academic_session_id`, `course_id`, `batch_id`, `section_id`, `context[...]`, `deleted_ids`, `slots[key][id|day_of_week|start_time|end_time|subject_id|employee_id|class_type|room_id|status]`
- **`timetable/timetable/index.php`**: `academic_session_id`, `course_id`, `batch_id`, `section_id`, `class_type`, `employee_id`, `room_id`, `effective_on`, `status`
- **`users/user/create.php`**: `username`, `email`, `password`, `role`
- **`users/user/update.php`**: `#user-update-form`, `#updateform-username`, `email`
- **`users/user/reset-password.php`**: `new_password`, `confirm_password`
- **`users/user/index.php`**: `q`, `status`, `#edit-username-modal-form` (`#modal-user-id`, `#modal-username-input`, `#modal-email-input`)
- **`users/user/login-history.php`**: `q`, `is_active`, `date_from`, `date_to`
- **`users/auth-assignment/_form.php`**: `#auth-assignment-form`, `user_id`, `item_name`, `AuthAssignment[item_names][]` (`#auth-item-selector`)
- **`users/auth-assignment/_search.php`**: `item_name`, `user_id`
- **`views/rights/item/_form.php`**: `#item-form`, `name`, `description`, `ruleName` (`#rule_name`), `data`
- **`views/site/login.php`**: `login_step`, `username`, `password`, `rememberMe`, `otp`
- **`views/site/change-password.php`**: `current_password`, `new_password`, `confirm_password`

## 3. GridViews (Columns, Filters, Sorts)
- `academic/attendance/history.php`: `SerialColumn`, `section_name`, `subject_name`, `attendance_date`, `total_count`, `present_count`, `absent_count`, `late_count`, `excused_count`, Details action
- `admission/application/index.php`: `application_no`, `fullName`, `phone`, `course_id`, `batch_id`, `admission_date`, `status`, `ActionColumn`
- `admission/enquiry/index.php`: `enquiry_no`, `student_name`, `phone`, `course_id`, `follow_up_date`, `status`, `created_at`, `ActionColumn`
- `course/directory/index.php`: `SerialColumn`, `label`, `description`, `count`, `ActionColumn` (`{open} {add}`)
- `course/directory/records.php`: `id`, dynamic `$definition['fields']`, Actions (`View`, `Edit`, `Delete`)
- `employee/employee/index.php`: `emp_master_id`, `info.employee_code`, `Full Name`, `Employee Type`, `info.designation`, `info.department`, `Email`, `info.emp_mobile_no`, `is_status`, `ActionColumn`
- `exam/exam/index.php`: `title`, `course_id`, `subject_id`, `total_marks`, `duration_minutes`, `status`, `ActionColumn`
- `exam/question/index.php`: `question_text`, `course_id`, `subject_id`, `difficulty`, `marks`, `correct_option`, `ActionColumn`
- `fees/default/notifications.php`: `id`, `account`, `channel`, `recipient`, `status`, `created_at`, `ActionColumn`
- `fees/payment/adjustments.php`: `id`, `account`, `demand`, `adjustment_type`, `amount`, `status`, `ActionColumn`
- `fees/payment/index.php`: `receipt_no`, `account`, `payment_date`, `payment_mode`, `amount_paid`, `payment_status`, `ActionColumn`
- `fees/payment/refunds.php`: `refund_reference`, `account`, `refund_amount`, `refund_mode`, `refund_status`, `ActionColumn`
- `student/stu-master/index.php`: `stu_unique_id`, `fullName`, `course`, `batch`, `section`, `mobile`, `email`, `status`, `ActionColumn`
- `student/stu-master/trash.php`: `stu_unique_id`, `fullName`, `deleted_at`, `ActionColumn` (`restore`)
- `timetable/timetable/list.php`: `day_of_week`, `time`, `subject`, `teacher`, `course/batch`, `class_type`, `status`, `ActionColumn`
- `users/auth-assignment/index.php`: `SerialColumn`, `item_name` (filter), `user_id` (filter), `created_at`, `ActionColumn` (`{user} {view} {delete}`)
- `views/rights/assignment/index.php`: `Pjax #pjax-assignment-list`, `SerialColumn`, `$usernameField` (filter), `Assigned Roles`, `Direct Route / Permission Overrides`, `ActionColumn` (`{view}`)
- `views/rights/item/index.php`: `SerialColumn`, `name` (filter), `description` (filter), `Children & Routes`, `Assigned Users`, `ActionColumn` (`{view} {update} {delete}`)

## 4. Key Element IDs, `data-*` Attributes, JS Hooks & Print Classes

### Critical JS Hooks & IDs
- **Layout**: `#crmSidebarBackdrop`, `#crmSidebar`, `#crmSidebarToggle`, `#courseSubmenu`, `#attendanceSubmenu`, `#timetableSubmenu`, `#employeeSubmenu`, `#studentSubmenu`, `#admissionSubmenu`, `#feesSubmenu`, `#examSubmenu`, `#usersSubmenu`
- **Dashboards (`views/site/{employee,student}-dashboard.php`)**: `#hx-today`, `#hx-assigned`, `#hx-week`, `#hx-att`, `#hx-exams`, `#hx-fees`, `#hxCalTitle`, `#hxCalPrev`, `#hxCalToday`, `#hxCalNext`, `#hxCalGrid`, `data-v`
- **Profiles**: `#empProfileTabs`, `#empProfileTabsContent`, `#tab-personal`, `#tab-employment`, `#tab-contact`, `#tab-family`, `#tab-safety`; `#stuProfileTabs`, `#stuProfileTabsContent`, `#stu-tab-personal`, `#stu-tab-academic`, `#stu-tab-guardians`, `#stu-tab-address`, `#stu-tab-fees`, `#stu-tab-attendance`
- **Exam Paper (`exam/take/paper.php`)**: `#saveStatus`, `#examTimer`, `#questionPalette`, `#countAnswered`, `#countReview`, `#countUnanswered`, `#submitExamModal`, `#submitSummaryText`, `data-index`, `data-qid`, `data-review`
- **Exam Questions (`exam/exam/questions.php`)**: `#selectedCountBadge`, `#quickAddPanel`, `#toggleAllQuestions`
- **Fees**: `#acc-structure-preview`, `#acc-structure-preview-body`, `#custom-installments-wrap`, `#btn-add-custom-inst`, `#custom-inst-rows`, `#chk-adj-approve`, `#al-auto`, `#al-manual`, `#mode-auto`, `#mode-manual`, `#mode-none`, `#btn-preset-excess`, `#btn-preset-full`, `#chk-rfd-complete`, `data-excess`, `data-full`, `data-max-alloc`
- **Timetable**: `#tt-filter-course`, `#tt-filter-batch`, `#tt-filter-section`, `#ttViewTabs`, `#matrix-tab`, `#daycards-tab`, `#tt-matrix-pane`, `#tt-daycards-pane`, `#builder-course-id`, `#builder-batch-id`, `#builder-section-id`, `#weekly-builder-form`, `#builder-deleted-ids`, `#builder-row-template`, `#day-count-N`, `#builder-rows-day-N`, `#builder-empty-N`, `data-day`, `data-from-day`, `data-to-day`, `data-row-index`
- **Users & Rights**: `#page-ajax-flash`, `#page-ajax-flash-message`, `#user-row-ID`, `#user-name-ID`, `#user-email-ID`, `#editUsernameModal`, `#edit-username-modal-form`, `#modal-user-id`, `#modal-global-alert`, `#modal-username-input`, `#modal-username-error`, `#modal-username-hint`, `#modal-email-input`, `#modal-full-edit-link`, `#modal-save-btn`, `#username-live-hint`, `#username-live-error`, `#btn-save-user`, `#createRoleModal`, `#role-name-input`, `#role-desc-input`, `#count-available`, `#count-assigned`, `#spin-assign`, `#spin-revoke`, `#pjax-assignment-list`, `#available-count`, `#assigned-count`, `#inp-route`, `#btn-new`, `#btn-refresh`, `#list-users`, `data-id`, `data-username`, `data-email`, `data-target`, `data-action`

### Print-Specific Classes
- `fee-no-print` (`modules/fees/views/_nav.php`, `modules/fees/views/payment/receipt.php`)
- `tt-no-print` (`modules/timetable/views/timetable/index.php`)
- `my-receipt-no-print` (`views/site/my-receipt.php`)

## 5. Baseline Test Results

### Codeception (`php vendor/bin/codecept run Unit`)
- `AlertTest`: **14/14 passed**
- Pre-existing environment/template failures (8 errors, 1 failure, 1 skipped): `LogoutTest`, `LoginFormTest`, `UserTest` fail because test database `yii2basic_test` does not exist (`SQLSTATE[HY000] [1049]`); `ContactFormTest` and `LoginTest` (`htmlLayout`) are leftover template tests.

### Route Smoke Script (`php tests/smoke_routes.php`)
- **224 checks** across `guest`, `SuperAdmin` (ID 1), `employee` (ID 2), and `Student` (ID 3).
- **221 passed** (`200`, `302`, or `403`).
- **3 pre-existing backend failures** under `SuperAdmin` (logged in `docs/redesign-needs-approval.md`):
  1. `fees/payment/adjustments` — `Error: Class "app\modules\fees\controllers\ActiveDataProvider" not found`
  2. `fees/payment/refunds` — `Error: Class "app\modules\fees\controllers\ActiveDataProvider" not found`
  3. `fees/setup/structures` — `UnknownMethodException: Calling unknown method: app\modules\fees\models\FeeStructureSearch::modelOptions()`

## 6. Full-Site Branch Verification (`redesign/full-site`)

### `config/web.php` Shell & Access Summary
- **Global access filter**: `mdm\admin\components\AccessControl` with `allowActions`: `site/*`, `login`, `logout`, `enquiry`, `admission/enquiry/public`, `admission/enquiry/success` (plus `debug/*`, `gii/*` in `YII_ENV_DEV`).
- **Mailer**: `yii\symfonymailer\Mailer` (`viewPath => '@app/mail'`, `mail/layouts/html.php`, `mail/layouts/text.php`).
- **Error action**: `site/error` (`views/site/error.php`).
- **Layout permission flags in `views/layouts/main.php`**: `$canAccessUsersAndRights`, `$canAccessCourse`, `$canAccessAttendance`, `$canAccessTimetable`, `$canAccessEmployee`, `$canAccessStudent`, `$canAccessFees`, `$canManageExam`, `$canTakeExam`, `$canAccessAdmission`, `$isPublicMinimal`.
- **Legacy CSS files in `web/css/`**: `site.css`, `crm-premium.css` (left untouched per no-global-CSS rule).

### Baseline Test Runs (before `redesign/full-site` edits)
- **Codeception Unit (`php vendor/bin/codecept run Unit widgets/AlertTest`)**: `OK (14 tests, 84 assertions)`.
- **Smoke Script (`php tests/smoke_routes.php`)**: `224 checks, 3 failures` (221 pass; 3 pre-existing controller/model errors in `fees/payment/adjustments`, `fees/payment/refunds`, `fees/setup/structures` logged in `docs/redesign-needs-approval.md`). Saved to `docs/smoke_baseline_output.txt`.
