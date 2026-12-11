# Step 0 — Full-Site UI Audit (`redesign/full-site`)

## Summary
- **Branch**: `redesign/full-site`
- **Total UI files audited**: 112 (`views/layouts/*`, `views/site/*`, `views/rights/*`, `mail/layouts/*`, `widgets/*`, `modules/*/views/**`)
- **Classification against Friendly Scholar Spec** (`Plus Jakarta Sans`, `12px`/`18px` radii, `.fx` tokens, 0 inline `style=`, 0 stray hex, single layout flash, no raw Bootstrap defaults):
  - `MIGRATED`: 0
  - `PARTIAL`: 106
  - `LEGACY`: 6
- **Third-party UI widgets**: `0` active usages (`Select2`, `DatePicker`, `kartik` not used in any view; only an `@author` docblock in `widgets/Alert.php`).
- **Print views / print-only CSS**: `modules/fees/views/_nav.php`, `modules/fees/views/payment/receipt.php`, `modules/timetable/views/timetable/index.php`, `views/site/my-receipt.php`
- **Legacy unused/partial layout fragments**: `views/layouts/_head.php`, `views/layouts/_header.php`, `views/layouts/_footer.php` (referenced only if rendered explicitly; main shell uses `views/layouts/main.php` and guest auth uses `views/layouts/login.php`).

## File Inventory

| File | Category | Page Type | Inline `style=` | Stray Hex | Flash Block | Raw BS | Plus Jakarta Sans |
|---|---|---|---:|---:|---|---|---|
| `mail/layouts/html.php` | LEGACY | email | 0 | 0 | No | No | No |
| `mail/layouts/text.php` | LEGACY | email | 0 | 0 | No | No | No |
| `modules/academic/views/attendance/history.php` | PARTIAL | list | 0 | 2 | No | No | No |
| `modules/academic/views/attendance/index.php` | PARTIAL | workflow | 0 | 1 | No | No | No |
| `modules/academic/views/attendance/view.php` | PARTIAL | detail | 0 | 1 | No | No | No |
| `modules/academic/views/subject-assign/index.php` | PARTIAL | list | 0 | 2 | No | No | No |
| `modules/admission/views/application/_form.php` | PARTIAL | form | 0 | 7 | No | No | No |
| `modules/admission/views/application/create.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/admission/views/application/index.php` | PARTIAL | list | 4 | 4 | No | No | No |
| `modules/admission/views/application/update.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/admission/views/application/view.php` | PARTIAL | detail | 4 | 4 | No | No | No |
| `modules/admission/views/enquiry/create.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/admission/views/enquiry/index.php` | PARTIAL | list | 1 | 6 | No | No | No |
| `modules/admission/views/enquiry/public.php` | PARTIAL | public | 0 | 1 | No | No | No |
| `modules/admission/views/enquiry/success.php` | PARTIAL | public | 1 | 1 | No | No | No |
| `modules/admission/views/enquiry/view.php` | PARTIAL | detail | 2 | 3 | No | No | No |
| `modules/course/views/directory/form.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/course/views/directory/index.php` | PARTIAL | list | 0 | 1 | No | No | No |
| `modules/course/views/directory/records.php` | PARTIAL | list | 0 | 3 | No | No | No |
| `modules/course/views/directory/view.php` | PARTIAL | detail | 0 | 1 | No | No | No |
| `modules/employee/views/employee/_form.php` | PARTIAL | form | 0 | 13 | No | No | No |
| `modules/employee/views/employee/_profile.php` | PARTIAL | detail | 0 | 1 | No | No | No |
| `modules/employee/views/employee/create.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/employee/views/employee/index.php` | PARTIAL | list | 0 | 2 | No | No | No |
| `modules/employee/views/employee/update.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/employee/views/employee/view.php` | PARTIAL | detail | 0 | 1 | No | No | No |
| `modules/exam/views/exam/_form.php` | PARTIAL | form | 0 | 8 | No | No | No |
| `modules/exam/views/exam/attempt-view.php` | PARTIAL | detail | 0 | 5 | No | No | No |
| `modules/exam/views/exam/create.php` | PARTIAL | form | 0 | 2 | No | No | No |
| `modules/exam/views/exam/index.php` | PARTIAL | list | 0 | 5 | No | No | No |
| `modules/exam/views/exam/questions.php` | PARTIAL | workflow | 1 | 3 | No | No | No |
| `modules/exam/views/exam/results.php` | PARTIAL | detail | 2 | 3 | No | No | No |
| `modules/exam/views/exam/update.php` | PARTIAL | form | 0 | 2 | No | No | No |
| `modules/exam/views/exam/view.php` | PARTIAL | detail | 5 | 2 | No | No | No |
| `modules/exam/views/question/_form.php` | PARTIAL | form | 0 | 0 | No | No | No |
| `modules/exam/views/question/create.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/exam/views/question/index.php` | PARTIAL | list | 0 | 5 | No | No | No |
| `modules/exam/views/question/update.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/exam/views/take/index.php` | PARTIAL | list | 2 | 3 | No | No | No |
| `modules/exam/views/take/instructions.php` | PARTIAL | workflow | 2 | 3 | No | No | No |
| `modules/exam/views/take/paper.php` | PARTIAL | workflow | 11 | 8 | No | No | No |
| `modules/exam/views/take/result.php` | PARTIAL | detail | 4 | 6 | No | No | No |
| `modules/fees/views/_nav.php` | PARTIAL | list | 0 | 1 | No | No | No |
| `modules/fees/views/account/create.php` | PARTIAL | form | 0 | 2 | No | No | No |
| `modules/fees/views/account/generate-monthly.php` | PARTIAL | workflow | 0 | 1 | No | No | No |
| `modules/fees/views/account/index.php` | PARTIAL | list | 2 | 6 | No | No | No |
| `modules/fees/views/account/view.php` | PARTIAL | detail | 12 | 3 | No | No | No |
| `modules/fees/views/default/collections.php` | PARTIAL | list | 0 | 5 | No | No | No |
| `modules/fees/views/default/defaulters.php` | PARTIAL | list | 0 | 2 | No | No | No |
| `modules/fees/views/default/index.php` | PARTIAL | dashboard | 1 | 3 | No | No | No |
| `modules/fees/views/default/notifications.php` | PARTIAL | list | 0 | 4 | No | No | No |
| `modules/fees/views/payment/adjustments.php` | PARTIAL | list | 0 | 4 | No | No | No |
| `modules/fees/views/payment/allocate.php` | PARTIAL | workflow | 0 | 2 | No | No | No |
| `modules/fees/views/payment/collect.php` | PARTIAL | workflow | 4 | 3 | No | No | No |
| `modules/fees/views/payment/index.php` | PARTIAL | list | 0 | 5 | No | No | No |
| `modules/fees/views/payment/receipt.php` | PARTIAL | print | 5 | 3 | No | No | No |
| `modules/fees/views/payment/refund-create.php` | PARTIAL | form | 1 | 2 | No | Yes | No |
| `modules/fees/views/payment/refunds.php` | PARTIAL | list | 0 | 4 | No | No | No |
| `modules/fees/views/setup/heads.php` | PARTIAL | list | 0 | 3 | No | No | No |
| `modules/fees/views/setup/structure-form.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/fees/views/setup/structure-view.php` | PARTIAL | detail | 0 | 4 | No | No | No |
| `modules/fees/views/setup/structures.php` | PARTIAL | list | 0 | 4 | No | No | No |
| `modules/student/views/stu-master/_form.php` | PARTIAL | form | 0 | 8 | No | No | No |
| `modules/student/views/stu-master/_profile.php` | PARTIAL | detail | 4 | 11 | No | No | No |
| `modules/student/views/stu-master/create.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/student/views/stu-master/index.php` | PARTIAL | list | 0 | 6 | No | No | No |
| `modules/student/views/stu-master/trash.php` | PARTIAL | list | 0 | 4 | No | No | No |
| `modules/student/views/stu-master/update.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/student/views/stu-master/view.php` | PARTIAL | detail | 0 | 0 | No | No | No |
| `modules/timetable/views/timetable/_form.php` | PARTIAL | form | 3 | 0 | No | No | No |
| `modules/timetable/views/timetable/builder.php` | PARTIAL | workflow | 0 | 1 | No | No | No |
| `modules/timetable/views/timetable/create.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/timetable/views/timetable/index.php` | PARTIAL | list | 2 | 2 | No | No | No |
| `modules/timetable/views/timetable/list.php` | PARTIAL | list | 0 | 4 | No | No | No |
| `modules/timetable/views/timetable/update.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/timetable/views/timetable/view.php` | PARTIAL | detail | 0 | 3 | No | No | No |
| `modules/users/views/auth-assignment/_form.php` | PARTIAL | form | 0 | 5 | No | No | No |
| `modules/users/views/auth-assignment/_search.php` | PARTIAL | list | 0 | 1 | No | No | No |
| `modules/users/views/auth-assignment/create.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/users/views/auth-assignment/index.php` | PARTIAL | list | 0 | 2 | No | No | No |
| `modules/users/views/auth-assignment/role.php` | PARTIAL | detail | 0 | 1 | No | No | No |
| `modules/users/views/auth-assignment/roles.php` | PARTIAL | list | 0 | 1 | No | No | No |
| `modules/users/views/auth-assignment/user.php` | PARTIAL | detail | 0 | 1 | No | No | No |
| `modules/users/views/auth-assignment/view.php` | PARTIAL | detail | 0 | 1 | No | No | No |
| `modules/users/views/user/create.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/users/views/user/index.php` | PARTIAL | list | 0 | 3 | No | No | No |
| `modules/users/views/user/login-history.php` | PARTIAL | list | 0 | 2 | No | No | No |
| `modules/users/views/user/reset-password.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `modules/users/views/user/update.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `views/layouts/_footer.php` | LEGACY | layout | 0 | 0 | No | No | No |
| `views/layouts/_head.php` | LEGACY | layout | 0 | 0 | No | No | No |
| `views/layouts/_header.php` | LEGACY | layout | 0 | 1 | No | No | No |
| `views/layouts/login.php` | PARTIAL | layout | 0 | 3 | No | No | No |
| `views/layouts/main.php` | PARTIAL | layout | 3 | 22 | Yes | No | No |
| `views/rights/assignment/index.php` | PARTIAL | list | 0 | 2 | No | No | No |
| `views/rights/assignment/view.php` | PARTIAL | detail | 1 | 2 | No | No | No |
| `views/rights/item/_form.php` | PARTIAL | form | 0 | 9 | No | No | No |
| `views/rights/item/create.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `views/rights/item/index.php` | PARTIAL | list | 0 | 2 | No | No | No |
| `views/rights/item/update.php` | PARTIAL | form | 0 | 1 | No | No | No |
| `views/rights/item/view.php` | PARTIAL | detail | 0 | 3 | No | No | No |
| `views/rights/route/index.php` | PARTIAL | list | 0 | 1 | No | No | No |
| `views/site/change-password.php` | PARTIAL | form | 0 | 1 | Yes | No | No |
| `views/site/employee-dashboard.php` | PARTIAL | dashboard | 1 | 29 | No | No | No |
| `views/site/employee-profile.php` | PARTIAL | detail | 0 | 1 | No | No | No |
| `views/site/error.php` | PARTIAL | error | 0 | 1 | No | No | No |
| `views/site/index.php` | PARTIAL | dashboard | 5 | 25 | No | No | No |
| `views/site/login.php` | PARTIAL | public | 0 | 1 | Yes | No | No |
| `views/site/my-receipt.php` | PARTIAL | print | 0 | 2 | No | No | No |
| `views/site/student-dashboard.php` | PARTIAL | dashboard | 4 | 29 | No | No | No |
| `views/site/student-profile.php` | PARTIAL | detail | 0 | 1 | No | No | No |
| `widgets/Alert.php` | LEGACY | widget | 0 | 0 | No | No | No |
