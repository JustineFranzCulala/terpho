

# Hello, groupmates! ðŸ‘‹ Hereâ€™s o
## New navigation on mobile

On phones, tap **Menu** to open the sidebar and choose a screen. It closes after a selection. Tap **your username** in the header for Dashboard, Change password, User guide, and Sign out. Administrators also find **User logins** inside that account menu. The same account menu is available on desktop; the desktop sidebar stays visible. Reload the page after updating to load the responsive layout.
ur step-by-step guide on how to use the website.
Open README.md in VS Code, then press Ctrl + Shift + V to view the formatted instructions.

Credentials are not documented in this guide. Obtain login details through the administrator and keep SMTP credentials in protected local configuration.

------------------------------------
------------------------------------


# Terpho HRIS - How to run the website

> UPDATED GROUP GUIDE - October 16, 2026. This file includes account creation, separate admin/employee instructions, attendance, leave, holidays, payslips, email, and installation steps.

## Quick tutorial - Create an employee account

1. Start Apache and MySQL in XAMPP and open http://localhost/terpho_hris/.
2. Sign in as an administrator.
3. Click Employee records, then + Add record.
4. Enter a unique Employee_ID such as EMP1001 and the employee's details, then click Save record.
5. Click User logins in the top header.
6. Enter a unique username, a private password of at least 10 characters, and the same Employee ID (EMP1001 in this example).
7. Click Save user login.
8. Sign out, then sign in with the employee's new username and password.
9. Confirm My employee workspace shows the correct Employee ID.
10. For attendance, the employee must enroll their own real face under Face enrollment. The employee then uses Time in / time out and follows the camera prompts.

**For an existing login:** Admin opens User logins, clicks Edit login, enters the Employee ID, leaves Password blank to preserve it, and saves.

Continue with the detailed employee account tutorial and the Employee User / Administrator and HR guides below. Passwords are managed separately from this documentation; changing text in README does not change a website password.

## Find instructions quickly

- [How to create an employee account: full example](#how-to-create-an-employee-account---start-here)

- [Start here: account types](#start-here---which-account-type-are-you-using)
- [Employee user instructions E1-E9](#employee-user-guide---read-this-when-using-an-employee-account)
- [Administrator / HR instructions A1-A14](#administrator-and-hr-guide---read-this-when-using-an-admin-account)
- [Group learning walkthrough](#group-learning-walkthrough---try-the-roles-in-order)

- [Run the website on this computer](#run-manually-on-this-computer)
- [Every function: admin and employee user manual](#complete-function-by-function-user-manual)
- [Role permissions](#function-access-by-role)
- [Create and link employee logins](#function-5---create-a-new-employee-login-admin)
- [Camera attendance / time in](#function-9---record-time-in-employee)
- [Time out versus Sign out](#function-10---record-time-out-and-sign-out-correctly-employee)
- [Manual attendance deletion](#function-12---manually-delete-attendance-using-phpmyadmin)
- [Troubleshooting messages](#function-26---troubleshoot-common-messages)
- [Set up another groupmate's computer](#complete-step-by-step-setup-for-your-groupmate)
- [Installed software, packages, and files](#installed-software-packages-and-files)
- [Folders and file organization](#project-organization)

## How to create an employee account - Start here

**Who performs this:** An administrator. The employee cannot register their own account on the sign-in page.

### Part 1 - Create the employee profile

1. Open http://localhost/terpho_hris/ and sign in using an administrator account.
2. Click Employee records in the sidebar.
3. Click + Add record.
4. Enter the employee's details. For a practice demonstration only, you could use:

   | Field | Example |
   | --- | --- |
   | Employee_ID | EMPDEMO01 |
   | First_Name | Demo |
   | Last_Name | Employee |
   | Company_Email or Personal_Email | The employee's real address if email verification will be tested |

5. Use an Employee_ID that is not already assigned. Fill required fields and applicable actual details; do not invent salary amounts.
6. Click Save record.
7. Confirm the new employee appears in the list and note the exact Employee_ID.

**What you have now:** An employee profile. This alone does not allow the person to sign in.

### Part 2 - Create and link their website login

1. While still signed in as admin, click User logins in the top header.
2. Find the Create user login form. If another login is loaded for editing, click New user first.
3. Enter a unique username, for example employee_demo01 if it is not already used.
4. Enter a private password with at least 10 characters.
5. In Employee ID, enter exactly EMPDEMO01, or the actual ID saved in Part 1.
6. Click Save user login.
7. Confirm the username appears in Existing user logins with the correct Employee ID.
8. Give that employee their username and password privately.

**What you have now:** A linked employee login that can sign in and view only its own records. Use User logins for this task, not the legacy User table under Other HR records.

### Part 3 - Test the employee account

1. Click Sign out to end the administrator session.
2. On the sign-in page, enter the new employee username and password.
3. Click Sign in.
4. Confirm My employee workspace appears with the correct Employee ID.
5. Expand My records and open My profile to check the linked details.

If Link your account to an employee profile first appears, sign back in as admin, open User logins, click Edit login beside that username, enter the existing Employee ID, leave Password blank to preserve it, and save. Then sign in again as the employee.

### Part 4 - Enable their attendance

1. Sign in with the employee account and open Face enrollment.
2. Select the new employee, confirm their identity and consent, then open the camera.
3. Capture and enroll the actual employee's face.
4. Ensure Work schedule contains the actual company shift and workdays.
5. Have the employee sign in, open Time in / time out, and complete the live-camera prompts.

Creating the account does not enroll a face automatically. An account can sign in before face enrollment, but attendance needs a linked profile, an enrollment, and successful verification.

### Other common tasks - Exact instructions

| What you want to do | Where to read |
| --- | --- |
| Link an existing account or reset its password | [A3 - Manage employee logins](#a3---create-link-edit-unlink-or-reset-an-employee-login) |
| Edit an employee's details | [A2 - Employee profiles](#a2---create-and-maintain-an-employee-profile) |
| Enroll or replace a face | [A5 - Face enrollment](#a5---enroll-replace-or-remove-employee-faces) |
| Record time in | [E3 - Time in](#e3---record-your-time-in) |
| Record time out | [E4 - Time out and sign out](#e4---record-time-out-then-sign-out) |
| Delete attendance manually | [Function 12 - Attendance deletion](#function-12---manually-delete-attendance-using-phpmyadmin) |
| Submit leave | [E6 - Leave notice](#e6---submit-leave-and-check-the-decision) |
| Approve or reject leave | [A8 - Leave review](#a8---review-leave-notices) |
| Set workdays and shift times | [A4 - Work schedule](#a4---set-the-actual-company-work-schedule) |
| Add holidays | [A9 - Holiday calendar](#a9---maintain-holidays) |
| Prepare payslips | [A10 - Payslip records](#a10---prepare-payslips-without-automatic-salary-computation) |
| Verify an employee email | [E8 - Email verification](#e8---verify-your-email-for-payslip-delivery) |
| Configure email sending | [A11 - SMTP and verification](#a11---configure-email-and-verify-employee-addresses) |
| Send a payslip | [A12 - Payslip distribution](#a12---send-payslips-and-monitor-delivery) |
| Change your own password | [E9 - Change password](#e9---change-your-password-or-ask-for-help) |

## Run manually on this computer

1. Open XAMPP Control Panel from the Start menu, or double-click C:\xampp\xampp-control.exe.
2. Click Start beside Apache.
3. Click Start beside MySQL. Both should show Running in green. Keep XAMPP open while using the website.
4. Open Google Chrome or Microsoft Edge.
5. Type this into the browser address bar:

       http://localhost/terpho_hris/

6. Sign in with your existing administrator or employee account. The initial usernames are admin and user; use the passwords supplied during setup, or your updated passwords.
7. To create an employee login, sign in as admin, add an Employee record, then open User logins and enter a username, password, and the matching Employee_ID.

Do not double-click index.html or open it with file://. The PHP backend needs Apache. Use a regular browser for the website rather than the editor's file preview. There is no npm install, npm run dev, or Python server command needed for normal use; Apache runs PHP, and the application starts its local workers when needed.

## If you see a blank page

- Open http://localhost/terpho_hris/index.html?v=study-ui-20261016 directly in Chrome or Edge.
- Press Ctrl + Shift + R to reload without the old cached page.
- Confirm Apache and MySQL are running.
- Confirm index.html is inside C:\xampp\htdocs\terpho_hris, not another nested terpho_hris folder.

If Apache uses port 8080 instead of port 80, use http://localhost:8080/terpho_hris/. Use the port shown by your XAMPP Apache configuration. Existing legacy account-page links assume the standard localhost URL; update config/core.php and app/app.js if changing the base URL or folder name.

## What is already installed

This computer already has the project database db_terpho, administrator/user logins, the workflow tables, and the local face-recognition runtime. You do not need to run setup scripts every time you open the website. Reorganizing project files did not reset account passwords or business records.

## Start here - Which account type are you using?

This system has **two login roles: Administrator and Employee User**. In this README, user means the employee login. An employee profile is the person's stored HR information; it is not a third login role. A profile and a login must be linked before personal attendance works.

| Your job in the group demonstration | Read this guide first | What you can do |
| --- | --- | --- |
| Act as the employee | Employee user guide below | Own attendance, leave notice, email verification, profile and payslip viewing |
| Act as the HR administrator | Administrator and HR guide below | Employee profiles, user logins, enrollment, schedule, holiday/leave review, payroll records and email |
| Install the project on another computer | Complete step-by-step setup for your groupmate | XAMPP, database import, dependencies, and migrations |

**Three identifiers to understand:** Employee_ID identifies an employee, username identifies a login, and a database record id identifies one row such as an attendance session or payslip. They are not interchangeable. For example, EMP1001 can be an Employee_ID while employee_demo is its username. Examples in this guide do not create records automatically.

## Employee user guide - Read this when using an employee account

### E1 - Prepare your employee access

Before starting, ask admin to create your employee profile and link your employee login. Ask admin for your username and password privately. Then sign in and enroll your own real face with consent from the employee screens.

**Expected result:** You have a linked Employee_ID and an enrolled-face status. If you see Link your account to an employee profile first, admin must complete A3 below.

### E2 - Sign in and open your workspace

1. Make sure Apache and MySQL are running on the local server.
2. Open http://localhost/terpho_hris/ in Chrome or Edge.
3. Enter your employee username and password, then click Sign in.
4. Read your personal overview, Employee ID, enrollment/email status, and Philippine time display.
5. Use Overview or Dashboard to return here later.

**Expected result:** My employee workspace appears. This username/password sign-in does not record attendance.

### E3 - Record your time in

1. Click Time in / time out in the sidebar.
2. Allow camera permission.
3. Keep one face in good lighting and click Verify and time in.
4. Step 1: look straight and hold still.
5. Step 2: turn your own head slightly toward the large YOUR LEFT or YOUR RIGHT arrow. The preview is mirrored. Keep both eyes visible.
6. When Position found or Good appears, hold that position.
7. Step 3: look straight again and follow the centering feedback.
8. Wait for Time in recorded with the Philippine internet timestamp.

**Expected result:** Your attendance session opens. If any check fails, read the error and start a fresh attempt; no time-in is recorded on a failed check. Phone/printed-image presentations and incomplete movement checks are blocked when detected. You cannot time in twice on the same day or while another session is open.

### E4 - Record time out, then sign out

1. At the end of the shift, open Time in / time out.
2. Click Verify and time out.
3. Complete the same three camera steps and wait for Time out recorded.
4. Then click Sign out in the header when you want to end your account session.

**Expected result:** Time out closes the attendance session. **Sign out alone does not record time out.** If an entry is over 24 hours old, ask HR to correct it; do not create a second session to work around it.

### E5 - Read your attendance rows and summary

1. Expand My records and select My attendance for individual entries.
2. Use Search and Previous / Next to find records.
3. Open My attendance summary for totals.
4. Set From and To dates, then click View totals.
5. Ask HR about incorrect entries; employees cannot edit or delete attendance.

**Expected result:** You see only records linked to your Employee_ID. Present counts dates, late is part of present, and incomplete entries need review. Salary is not calculated here. For deletion, request admin assistance with the manual attendance-deletion instructions.

### E6 - Submit leave and check the decision

1. Open Leave notice.
2. Choose From and To dates.
3. Enter your reason, then click Submit leave notice.
4. Confirm Pending appears in the list.
5. Reopen Leave notice later to see Approved or Rejected.

**Expected result:** HR receives a notice belonging to your account. Only approved leave affects the absence summary. An overlapping Pending/Approved range is rejected. There is no employee edit/cancel button for submitted notices.

### E7 - Read your profile, payslips, and holiday calendar

1. Expand My records and open My profile to view your stored details.
2. Open My payslips from the dashboard or My records to view HR-entered payslip records.
3. Use Search or pagination if needed.
4. Open Holiday calendar to view national/company dates and their types.
5. Request HR corrections rather than editing another person's records or creating your own payroll amounts.

**Expected result:** Profile/payslip access is restricted to your linked employee. Holiday dates are shared read-only information for employees.

### E8 - Verify your email for payslip delivery

1. Ask HR to save the correct Company_Email or Personal_Email in your employee profile. Company_Email takes priority when both are filled.
2. Open Overview and click Verify my email.
3. Ask HR to process the queued message if delivery is not scheduled.
4. Open the received email and sign in as the intended employee.
5. Follow its verification link within 24 hours.
6. Wait for confirmation and check the status on Overview.

**Expected result:** Your current profile email is verified and HR can distribute your payslip to it. A queued message is not yet delivered. An expired, reused, wrong-account, or old-address link is rejected. Request a fresh link if necessary.

### E9 - Change your password or ask for help

1. Click Change password in the header.
2. Enter your current password and a new password of at least 10 characters.
3. Click Update password.
4. If you forgot the current password, ask admin to reset your employee login under User logins.
5. For camera problems, use the troubleshooting table in the detailed reference below. Refresh with Ctrl + Shift + R after updates.

**Expected result:** Future sign-ins use the new password. Do not share your password or use the MySQL database password as a substitute for your website credentials.

## Administrator and HR guide - Read this when using an admin account

### A1 - Sign in and understand the admin menu

1. Start Apache and MySQL, then open http://localhost/terpho_hris/.
2. Sign in with the administrator credentials.
3. Confirm HR operations overview appears.
4. Use the sidebar for operational functions and User logins in the header for account management.
5. Expand Other HR records for additional database modules.

**Expected result:** Administrative controls are available. Use a linked employee-role login when demonstrating personal attendance; admin access does not automatically identify an employee for camera attendance.

### A2 - Create and maintain an employee profile

1. Open Employee records and click + Add record.
2. Enter a unique, short Employee_ID, such as EMP1001, and the person's actual details.
3. Supply a correct email address for later email verification.
4. Save Date_Hired in YYYY-MM-DD format when available and fill required fields.
5. Click Save record and confirm the row appears.
6. To correct details, search for the employee, click Edit, update the fields, and save.

**Expected result:** The employee HR profile exists. It does not yet create a login or face template. Avoid renaming an Employee_ID after related records exist because this does not migrate historical rows automatically.

### A3 - Create, link, edit, unlink, or reset an employee login

To create a login:

1. Open User logins in the header.
2. Enter a unique username (3-50 letters, numbers, dots, hyphens, or underscores).
3. Enter a password with at least 10 characters.
4. Enter the exact Employee ID created in A2.
5. Click Save user login and give the employee their credentials privately.

To edit an existing login:

1. Find it in Existing user logins and click Edit login.
2. Change the username or Employee ID as needed.
3. Leave Password blank to preserve it, or enter a new one to reset it.
4. Clear Employee ID only when intentionally unlinking the login.
5. Save and ask the employee to sign out/sign in again.
6. Click New user to clear the form before creating another login.

**Expected result:** The account is linked to exactly one unique employee profile. An already-linked employee cannot be assigned to another login. This screen creates employee-role logins, not administrators; the legacy User data module is not the website login manager.

### A4 - Set the actual company work schedule

1. Open Work schedule.
2. Set Shift start and Shift end in Philippine time.
3. Enter workdays using 1=Monday through 7=Sunday, separated by commas.
4. Enter the actual grace period (0-120 minutes).
5. Click Save schedule and review Attendance summary.

**Expected result:** Late/absence totals can be interpreted using this company-wide schedule. Example values in the form are not a supplied company policy. Multiple rotating employee schedules and historical schedule versions are not implemented.

### A5 - Enroll, replace, or remove employee faces

1. Sign in with the employee's linked account and open Face enrollment. The page enrolls the signed-in employee only.
2. Confirm their identity and consent.
3. Click Open camera and enroll.
4. Put the actual employee in the camera view, allow permission, and click Capture and enroll.
5. Wait for confirmation before asking the employee to try attendance.
6. To replace a template, ask HR to remove the current one, then enroll again from the employee account.
7. To remove a template, HR opens Face management, selects the employee, and clicks Remove face enrollment.

**Expected result:** A protected numerical face template is available for attendance. Enrollment applies passive anti-spoof checks; use the actual employee, not a phone or printed photo. Removing enrollment does not remove the employee or their attendance history. Back up the matching storage/face.key with the database.

### A6 - Review attendance and correct an open session

1. Open Attendance summary.
2. Select an employee and From / To dates.
3. Click View totals and review present, late, absent, leave, holidays, and incomplete counts.
4. If an open entry needs correction, enter its actual time-out and a reason.
5. Click Save attendance correction.

**Expected result:** The open session closes and the correction is audited. Time-out must be after time-in, within 24 hours of it, and not in the future. This correction form does not edit every historical attendance field. Use the detailed reference to understand tally definitions and manual deletion.

### A7 - Delete attendance manually when required

1. Export the affected data first if it must be recoverable.
2. In phpMyAdmin, select db_terpho and search tbl_attendance for the correct employee/date.
3. Note the selected attendance row's id.
4. Find the app_clock row whose attendance_id matches that id and whose employee_id matches the employee.
5. Delete the matching clock row, then the selected attendance row.
6. Refresh the website and confirm the intended session is gone.

**Expected result:** The attendance session and its clock status are both removed. A generic attendance Delete button only removes its one database row. Do not use Empty on an entire table. Direct phpMyAdmin actions do not automatically create application audit entries; record maintenance separately. See Function 12 below for deleting all attendance for one employee.

### A8 - Review leave notices

1. Open Leave review.
2. Read the employee, dates, reason, and request ID.
3. For a Pending request, choose Approve #ID or Reject #ID.
4. Confirm the status changes.
5. Review attendance totals if needed.

**Expected result:** Approved leave is excluded from absence. Reviewed requests cannot be reviewed again through this screen. Operational leave notices are in app_leave; rows entered in the legacy Leave Request module do not automatically become approved workflow requests.

### A9 - Maintain holidays

1. Open Holiday calendar.
2. Enter Date and Holiday name.
3. Choose Regular, Special non-working, Special working, or Company holiday.
4. Enter the proclamation/company reference when applicable and click Save holiday.
5. Save again for the same date to update it.
6. Use Remove a calendar date and confirm when a date must be removed.

**Expected result:** Attendance summaries use the operational calendar. Non-working/company holidays excuse scheduled absences; special working dates do not automatically do so. Maintain future years and local/company proclamations; the seeded baseline is for 2026.

### A10 - Prepare payslips without automatic salary computation

1. Open Payslip distribution and click Open payslip records.
2. Click + Add record or Edit an existing record.
3. Enter Employee_ID, Payroll_ID, and the actual HR-reviewed amounts.
4. Save and verify the row.
5. Note its database id for distribution.

**Expected result:** The employee can view their own stored payslip. HR is responsible for its amounts; automatic salary, tax, benefit, or contribution calculations are excluded by this study's scope. Employee_ID, Payroll_ID, and the payslip database id are different values.

### A11 - Configure email and verify employee addresses

1. Open Email delivery.
2. Enter real SMTP host, credentials, sender, and the provider's correct TLS/port settings.
3. Use STARTTLS with 587 or TLS with 465 as appropriate to the provider.
4. Enter an application URL employees can reach and save.
5. Ensure the employee profile contains the correct email.
6. Select the employee under Verify employee email and click Queue verification email, or let them request it from their overview.
7. Send the queued verification message.
8. Have the employee open the link while signed in to their own account.

**Expected result:** The employee's current address becomes verified after link confirmation. Saving SMTP settings does not send messages automatically. Leave the SMTP password blank when editing to keep its existing value. A localhost email link works only on the computer opening it.

### A12 - Send payslips and monitor delivery

1. Confirm the payslip amounts and the email address saved in the employee profile. Email verification is not required for payslips.
2. Open Payslip distribution and enter the payslip database record ID.
3. Check the HR review box and click Queue individual payslip email.
4. Open Email delivery and inspect Outbox.
5. Click Send next queued email and confirm, or run scripts/send-mail.php from the documented PowerShell command.
6. For a Failed message, fix the error and click Retry email #ID, then process the queue.
7. Investigate an interrupted Sending message before manually retrying it.

**Expected result:** One message is sent to the verified employee address. Queued means waiting; Sent means SMTP accepted it, not proof it reached the inbox. The worker processes oldest queued messages first, so a verification email may be sent before a payslip. Duplicate active/sent payslip queuing is blocked. A scheduled queue task is optional and is not installed automatically.

### A13 - Manage the remaining records, audit history, and backups

1. Expand Other HR records and choose the module.
2. Use Search, + Add record, Edit, Delete, Previous, and Next as appropriate.
3. Enter valid linked IDs and field formats; generic record changes do not coordinate every related table automatically.
4. Read study audit history through phpMyAdmin's app_audit table; there is no dedicated study audit-viewer screen.
5. Export db_terpho with structure/data and preserve the matching encryption key for backups.
6. Use the groupmate setup guide when restoring on another computer.

**Expected result:** Authorized HR records can be maintained and the installation can be restored. See the detailed reference/module catalog for retained modules and the known-legacy-issues link before relying on older endpoints.

### A14 - Change admin password and end the demonstration

1. Use Change password to update your own password while you know the current one.
2. Ask the employee demonstrator to record Time out before ending their shift.
3. Click Sign out to end the admin session.
4. Stop XAMPP Apache/MySQL only when no other local project needs them.

**Expected result:** Login sessions end without being confused with attendance. There is no administrator-password recovery screen in the current interface; initial setup scripts preserve existing account passwords.

## Group learning walkthrough - Try the roles in order

Use agreed demonstration records and do not delete real employee history while practicing.

| Order | Groupmate acting as admin / HR | Groupmate acting as employee | What to verify |
| --- | --- | --- | --- |
| 1 | Create an employee profile and linked login | Receive credentials privately | Correct Employee_ID link |
| 2 | Configure schedule and enroll the employee's real face | Consent and stand in camera view | Enrollment confirmation |
| 3 | Observe the employee's attendance | Sign in and complete Time in | New attendance row, own records only |
| 4 | Review the request and approve/reject | Submit a leave notice | Status and summary behavior |
| 5 | Prepare a reviewed payslip; configure SMTP if available | Request/confirm email verification | Email ownership confirmed before sending |
| 6 | Queue/send the individual payslip | View own payslip and received email | Correct employee/recipient/record ID |
| 7 | Review the resulting attendance | Complete Time out, then Sign out | Closed attendance session versus ended login |
| 8 | Back up and clean agreed test data if needed | Confirm no unrelated data changed | Restore/cleanup steps understood |

If SMTP is not configured, stop at reviewing the queued workflow; do not describe an unsent email as delivered. If camera verification is difficult, follow its mirrored direction prompts and report the actual error. No universal anti-spoof accuracy or automated salary calculation is claimed.

## Complete function-by-function user manual

This section explains the functions currently implemented in the website. The setup instructions and installed-file inventory below are still part of this README. Instructions use the visible button labels; they do not require editing source code for normal operation.

### Function access by role

| Function | Administrator | Employee user |
| --- | --- | --- |
| Sign in, change own password, sign out | Yes | Yes |
| Overview and Philippine internet-time display | HR overview | Personal overview |
| Employee profiles | Create, view, edit, delete | View linked profile only |
| User logins | Create, link, edit, reset employee password | No |
| Face enrollment / removal | Enroll your own face with consent | Ask HR to remove an enrollment |
| Attendance time in / time out | Use a linked employee login | Own attendance after live-face verification |
| Attendance summary | Select an employee | Own totals only |
| Open-entry attendance correction | Yes, with a reason | Ask HR |
| Leave notices | Review and approve/reject | Submit and view own notices |
| Holiday calendar | View, add/update, remove | View |
| Work schedule | Set company schedule | No |
| Payslip records | Create, review, edit, delete | Read own records |
| Payslip email distribution | Review and queue | Receive at verified email |
| Verify profile email | Queue verification for an employee | Request and confirm own verification |
| SMTP, outbox, delivery, failed-email retry | Yes | No |
| Other HR records | Generic record management | Only own profile, attendance, and payslips |
| Manual attendance deletion / database backup | Authorized database operator through phpMyAdmin | Request HR assistance |

### Function 1 - Sign in and understand the two account types

1. Start Apache and MySQL in XAMPP.
2. Open http://localhost/terpho_hris/ in Chrome or Edge.
3. Enter your website username and password.
4. Click Sign in.
5. An administrator sees HR operations overview; an employee sees My employee workspace.

Use the existing account credentials or the password provided when the account was created. MySQL setup credentials are kept outside the source tree. Facial verification is for attendance, not the username/password sign-in page.

### Function 2 - Overview and navigation

1. Click Dashboard in the header, or Overview in the sidebar, to return to the main screen.
2. Administrators can open Employee records, Attendance summary, Leave review, Holiday calendar, Work schedule, Payslip distribution, and Email delivery from the sidebar. Employees open Face enrollment from their own sidebar.
3. Employees can open Time in / time out, My attendance summary, Leave notice, and Holiday calendar.
4. Expand Other HR records as admin, or My records as employee, to see the generic record modules.
5. Use Find a module to filter that module list.

The displayed internet time uses Asia/Manila. If internet synchronization is unavailable, the dashboard labels its server-clock fallback; attendance will not record using that fallback. Employee face/enrollment/email status is shown on the personal overview. Reload the overview after HR changes your profile or enrollment.

### Function 3 - Add an employee profile (admin)

1. Click Employee records.
2. Click + Add record.
3. Enter a unique Employee_ID, such as EMP001. Use a short ID consistently across related records.
4. Fill in the employee's actual name and the other applicable details.
5. Enter Company_Email or Personal_Email if payslip emails will be used. The company email is preferred when both are supplied.
6. Enter Date_Hired in YYYY-MM-DD format when available; valid hire dates affect absence summaries.
7. Fill any fields marked with an asterisk and click Save record.
8. Confirm the new row appears in the list.

A profile does not create a website login. Create/link the login in Function 5. Password and binary attachment fields are excluded from generic forms, so this form does not upload profile photos/resumes or set the website login password. Face attendance enrollment is a separate function.

### Function 4 - Search, edit, paginate, or delete a generic record (admin)

1. Open Employee records or a module under Other HR records.
2. Type a keyword into Search this module and click Search.
3. Use Previous and Next to move through results; pages contain up to 25 records.
4. Click Edit on the chosen row, change the relevant fields, and click Save record.
5. Close the form with Close if you do not want to save.
6. To delete an ordinary record, click its Delete button and confirm the displayed record ID.

Search matches the exposed columns in that module. Auto-generated IDs are not editable. Linked IDs must be entered consistently; generic forms do not automatically create related department/position/employee records. Deleting an employee with a unique Employee_ID also deletes their linked employee login, payslip records, and in-app payslip notifications; shared payroll periods are kept. Other related records are not automatically deleted. For attendance use Function 12 and handle other related records with HR. Changing an existing Employee_ID does not migrate its historical records automatically.

### Function 5 - Create a new employee login (admin)

1. Create the employee profile using Function 3.
2. Click User logins in the header.
3. In Create user login, enter a username containing 3-50 letters, numbers, dots, hyphens, or underscores.
4. Enter a password with at least 10 characters.
5. Enter the exact Employee ID from the profile.
6. Click Save user login.
7. Give the employee their credentials privately.
8. The employee can now sign in using the same website address.

The User logins screen creates employee-role accounts. It does not create another administrator. Existing usernames cannot be reused. A blank Employee ID allows login creation, but that login will not display employee records or record attendance until linked.

### Function 6 - Link, relink, unlink, or reset a user's password (admin)

1. Open User logins and find the username in Existing user logins.
2. Click Edit login.
3. To link/relink it, enter an existing unique Employee ID. An employee already linked to another login cannot be assigned again.
4. To unlink it, clear Employee ID.
5. Leave Password blank to preserve the existing password, or enter a new password of at least 10 characters to reset it.
6. You may also edit the username if it remains valid and unique.
7. Click Save user login.
8. Ask the employee to sign out and sign in again after account changes.
9. Click New user to clear the form when you want to create another login.

If the message says Link your account to an employee profile first, complete this function. User records under the legacy database modules are not the website login store. There is no account-delete button or administrator-password recovery screen in the current User logins interface.

### Function 7 - Change your own password (either role)

1. Click Change password in the header.
2. Enter your current website password.
3. Enter a new password with at least 10 characters.
4. Click Update password, or Cancel to leave it unchanged.
5. Use the new password on your next sign-in.

Employees who forgot their password should ask admin to reset it using Function 6. Never enter the MySQL password into this form unless it coincidentally is your own website password.

### Function 8 - Support employee face enrollment and manage templates

1. Confirm the employee profile exists and the correct login is linked to its Employee ID.
2. The employee signs in to their linked account and opens Face enrollment. Enrollment is restricted to that employee's own profile.
3. The employee confirms their identity and checks the consent box.
4. The employee clicks Open camera and enroll and allows camera permission.
5. The employee stands in front of the camera with one clear face visible.
6. The employee clicks Capture and enroll and waits for confirmation.
7. To replace a template later, remove it from Face management first, then have the employee enroll again.
8. To remove a template, open Face management, select the employee, and click Remove face enrollment.

Enrollment applies the passive anti-spoof models. Phone images and printed pictures should not be used for enrollment. The original camera image is not saved; the encrypted numerical template is stored in app_faces. Removing a template does not delete the employee, login, or attendance history. The employee needs a valid enrollment before attendance.

### Function 9 - Record time in (employee)

1. Sign in with your linked employee account.
2. Open Time in / time out.
3. Allow camera access and keep one face in view with good lighting.
4. Click Verify and time in.
5. Step 1: look straight at the camera and hold still.
6. Step 2: follow the large YOUR LEFT or YOUR RIGHT arrow. Turn your own head slightly, keep both eyes visible, and hold when Position found / Good appears.
7. Step 3: look straight again and follow any small centering instruction.
8. Wait for the confirmation containing the recorded Philippine internet timestamp.

The preview works like a mirror. Make small head turns rather than turning to a full side profile. Do not close the camera before confirmation. If verification fails, no time-in is recorded; read the message and start a fresh check. The server verifies identity, passive anti-spoof classification, movement, nonce/expiry, and a single-use attendance ticket. Sending a picture or a browser-generated success flag alone cannot record attendance.

Only one time-in session per employee/calendar date is supported. A second time-in or an existing open session is rejected. Attendance time is obtained on the server; changing the phone/computer browser clock does not set the record time.

### Function 10 - Record time out and sign out correctly (employee)

1. When finishing work, open Time in / time out.
2. Click Verify and time out.
3. Complete the same three-step live-camera check.
4. Wait for the Time out recorded confirmation.
5. You can then click Sign out in the header to end your website login session.

**Sign out and Time out are different.** Sign out ends your account session and does not create an attendance time-out. Time out must follow an open time-in and requires fresh verification. If the entry is over 24 hours old, ask HR to correct it using Function 11. Recorded work duration is elapsed time; salary, paid breaks, deductions, and overtime pay are not automatically calculated.

### Function 11 - View attendance totals or correct an open entry

For administrators:

1. Open Attendance summary.
2. Select the employee and choose From / To dates.
3. Click View totals.
4. If an open attendance entry is shown, enter its correct historical time-out and the reason for correction.
5. Click Save attendance correction.
6. Confirm the totals refresh. The correction is recorded in the audit log.

A corrected time-out must follow time-in, fall within 24 hours of that time-in, and not be in the future. The correction form closes an open entry; it is not a complete editor for every historical clock field.

For employees:

1. Open My attendance summary.
2. Choose From / To dates and click View totals.
3. You see only your own totals; correction controls are admin-only.
4. For individual rows, expand My records and open My attendance.

| Total | Meaning |
| --- | --- |
| Present | Distinct dates with valid time-in data; duplicate entries on a date do not add another present day |
| Late | Present dates later than the configured start plus grace; a subset of present, not an additional attendance day |
| Absent | Past scheduled workdays without attendance, excluding recognized non-working holidays, approved leave, and dates before a valid hire date |
| Leave | Approved leave on applicable scheduled dates |
| Holidays | Recognized non-working holidays in the past/current portion of the selected range |
| Incomplete | Attendance entries missing time-out or containing invalid/incomplete time-in data |

Today and future dates are not marked absent. Late/absent totals show Set schedule until a start time is configured. The current company-wide schedule is applied to the selected range; historical shift versions/rotating rosters are not implemented. Date ranges are limited to approximately one year. No salary is produced by the summary.

### Function 12 - Manually delete attendance using phpMyAdmin

This is for the authorized local database operator. Export the affected data first if it must be recoverable. The generic attendance Delete button removes only the attendance table row; it does not coordinate removal of the clock entry.

To remove one attendance session:

1. Start Apache and MySQL and open http://localhost/phpmyadmin/.
2. Select db_terpho.
3. Open tbl_attendance and use Search to find the correct Employee_ID and date.
4. Verify the employee/date and note the selected row's id. This is the attendance record ID, not Employee_ID.
5. Open app_clock and use Search to find attendance_id equal to that record ID. Confirm employee_id matches the same employee.
6. Delete only that matching app_clock row, if one exists, and confirm the selection.
7. Return to tbl_attendance and delete only the attendance row whose id you noted.
8. Refresh the HRIS overview and attendance list.

To clear all attendance for one employee:

1. In app_clock, use Search to filter employee_id to that exact Employee ID and delete only those filtered records.
2. In tbl_attendance, use Search to filter Employee_ID to the same exact ID and delete only those filtered records.
3. Refresh the website. Do not use Empty on either entire table; that would affect other employees too.

For example, use JUS001 only when you intend to clear the profile with that exact ID. Deleting these rows resets its attendance/clock state; it does not delete the login, employee profile, face template, leave notices, or already prepared payslips. Existing payslips are not automatically recalculated. Direct phpMyAdmin deletions bypass the website's application audit logging, so keep a record of maintenance performed.

### Function 13 - Submit and view leave notices (employee)

1. Open Leave notice.
2. Enter From and To dates and a reason.
3. Click Submit leave notice.
4. Confirm the request appears with Pending status.
5. Return to the same page to check whether HR approved or rejected it.

Dates must be valid and in order; the range is limited to approximately one year. Overlapping Pending/Approved requests for the same employee are rejected. The request always belongs to the signed-in employee; another employee ID cannot be used to submit for someone else. There is no employee edit/cancel button in the current implementation.

### Function 14 - Approve or reject leave (admin)

1. Open Leave review.
2. Read the employee, dates, reason, and status.
3. For a Pending request, click Approve #ID or Reject #ID for that request's ID.
4. Check the updated status.
5. Review Attendance summary if needed; only Approved leave is excluded from absence.

A request already reviewed cannot be reviewed again through this screen. New workflow notices are stored in app_leave. The older Leave Request database module is legacy data and is not the operational Leave notice screen.

### Function 15 - View, add, update, or remove holidays

Employees open Holiday calendar to view dates and their types. Administrators can also:

1. Open Holiday calendar.
2. Enter Date and Holiday name.
3. Select Regular holiday, Special non-working, Special working, or Company holiday.
4. Enter the source/proclamation or a company reference when applicable.
5. Click Save holiday.
6. Saving another entry on the same date updates that calendar date.
7. To remove a date, enter it under Remove a calendar date, click Remove date, and confirm.

Regular, special non-working, and company holidays are excluded from scheduled absences. Special working dates do not automatically excuse an otherwise scheduled absence. Only one calendar entry per date is stored. The 2026 baseline was seeded; administrators maintain later national/local proclamations and subsequent years. The operational calendar is app_holidays, not the older Holiday generic module.

### Function 16 - Set the company work schedule (admin)

1. Open Work schedule.
2. Enter Shift start and Shift end in local Philippine time.
3. Enter comma-separated workdays: 1=Monday, 2=Tuesday, 3=Wednesday, 4=Thursday, 5=Friday, 6=Saturday, 7=Sunday.
4. For example, 1,2,3,4,5 represents Monday-Friday; use the actual company days.
5. Enter Grace period in minutes (0-120).
6. Click Save schedule.
7. Reopen Attendance summary to review the effect.

For illustration only, a 09:00 start with a 5-minute grace period treats 09:05 as within grace and 09:06 as late. This is not a supplied company policy. The feature supports one company-wide schedule, not employee-specific rotating shifts. Salary rates are not calculated here.

### Function 17 - Prepare or view payslip records

As administrator:

1. Open Payslip distribution and click Open payslip records.
2. Click + Add record, or Edit an existing record.
3. Choose the employee from the Employee_ID list. It loads current employee records; adding an employee does not create a payslip automatically.
4. Enter the Payroll_ID and HR-approved amounts in the applicable fields.
5. Click Save record.
6. Review the saved record and note its database id for email distribution.

For an in-app alert, click Notify employee beside the payslip. If it was already notified, click Resend notification to make the notification unread again. The employee must have a linked login and check the bell in the workspace header. Recent notifications remain in the bell history, and bottom pop-up alerts stay visible until dismissed. This does not send an email. Employees can click My payslips on the personal dashboard, or open My payslips under My records. They can read only their own stored payslips and cannot add/edit/delete them.

Amounts are entered and reviewed by HR. Automatic salary/tax/contribution computation is excluded by the study's scope. Do not treat an entered Net_Pay value as an automatically computed or independently validated amount. There is no implemented payslip PDF upload/download generator; distribution currently creates an individual HTML email from stored fields.

### Function 18 - Configure SMTP email delivery (admin)

1. Open Email delivery.
2. Enter SMTP host, sender email, and provider credentials.
3. Choose port 587 with STARTTLS or port 465 with TLS, according to the provider's actual settings.
4. Enter an Application URL employees can reach.
5. Click Save email settings.
6. When editing later, leave SMTP password blank to keep the existing saved password.

The settings are stored in protected storage/mail.local.json. The form does not show a previously saved password. A localhost application URL works only for links opened on that same computer. Configure a reachable deployed URL for other users. Saving settings does not by itself send an email or install a scheduled task.

### Function 19 - Verify an employee's email address

Prepare the profile first: admin must save an accurate Company_Email or Personal_Email. Company_Email takes precedence if both are set.

Employee request:

1. Open Overview and click Verify my email.
2. The system queues a verification message for your current profile address.
3. Ask HR to process the email queue if delivery is not scheduled.

Admin request:

1. Open Email delivery.
2. Select the employee under Verify employee email.
3. Click Queue verification email.
4. Process the queue.

Employee confirmation:

1. Open the received verification email.
2. Sign in to your own employee account.
3. Open the verification link and wait for the confirmation message.
4. Return to Overview to see the current email status.

The link expires after 24 hours and is single-use. It must match the signed-in employee and the current profile address. Requests are limited to one per minute per employee. Changing the profile email requires verification of the new address before payslip distribution. Queued is not the same as delivered; SMTP configuration and queue processing are required.

### Function 20 - Queue and distribute an individual payslip (admin)

1. Prepare/review the stored payslip using Function 17.
2. Confirm the employee profile contains the correct company or personal email. Payslip distribution does not require email verification.
3. Open Payslip distribution.
4. Enter the payslip's database record ID, not Employee_ID or Payroll_ID.
5. Check the HR review confirmation box.
6. Click Queue individual payslip email.
7. Open Email delivery to see its outbox status.
8. Choose Send next queued email and confirm, or run the CLI queue worker described below.

The email goes individually to the verified employee address. An already Queued, Sending, or Sent payslip is blocked from duplicate queuing. A changed/unverified address blocks delivery. The system sends the stored reviewed fields; it does not recompute payroll during sending.

### Function 21 - Read delivery status, send queued email, or retry a failure (admin)

1. Open Email delivery and scroll to Outbox.
2. Review the employee, recipient, subject, status, and error.
3. Send next queued email processes the oldest queued message, which may be an email-verification message before a payslip.
4. To retry a Failed message, correct the sender/connection problem and click Retry email #ID.
5. Then process the queue again.

| Status | Meaning / next action |
| --- | --- |
| Queued | Waiting for the queue worker or Send next queued email |
| Sending | Claimed for delivery; if interrupted, investigate before manually retrying to avoid duplicates |
| Sent | SMTP accepted the email; this is not confirmation it reached the inbox |
| Failed | Delivery attempt failed; read the error, fix the cause, and use Retry email #ID |
| Cancelled | Recipient/profile/verification was no longer valid; correct and reverify the address before preparing another delivery |

Optional PowerShell queue command, run from the project root:

```powershell
& C:\xampp\php\php.exe scripts\send-mail.php
```

The worker processes up to 20 messages per invocation and may stop on an error/no-send result. It can send real messages. After delivery testing, an operator may schedule that command in Windows Task Scheduler; the application does not create the schedule automatically. Cancelled/unknown interrupted messages do not have a general reset button in the current UI.

### Function 22 - View your own profile, attendance, and payslips (employee)

1. Expand My records.
2. Choose My profile, My attendance, or My payslips.
3. Use Search and Previous / Next if needed.
4. Request corrections from HR; employee Add/Edit/Delete controls are not available.

Your login's linked Employee_ID controls which records are returned. You cannot choose another employee in these screens. For the operational leave requests use Leave notice rather than a legacy data module.

### Function 23 - Use the other HR database modules (admin)

1. Expand Other HR records.
2. Find/select the desired module.
3. Use the generic Search, + Add record, Edit, Delete, and pagination steps from Function 4.
4. Populate actual linked IDs and field formats; prepare related employee/department/position records first when applicable.

The retained modules cover accounts, employees, departments/positions, schedules, attendance, leave, holidays, payroll, benefits/loans, recruitment, performance/training, messages, and audit-related legacy data. They expose stored records, not a complete automatic workflow for every business process. The actual database fields determine each form. Core study workflows use dedicated screens, especially app_leave and app_holidays; entering legacy leave/holiday rows does not automatically apply approval/calendar behavior.

The source-folder catalog of all 78 retained modules appears at the end of this manual. Seven retained legacy PHP implementation files have known syntax errors documented in docs/KNOWN-LEGACY-ISSUES.md; do not assume every old endpoint is fully working just because it is listed. The current workspace uses the separate main API for generic records.

### Function 24 - View audit history (authorized database operator)

There is no dedicated study-workflow audit viewer in the current interface. In phpMyAdmin, open db_terpho, select app_audit, and use Browse/Search to inspect event, actor_id, employee_id, detail, and created_at. The generic legacy audit tables are separate from app_audit. Normal website actions write workflow audit events; direct database edits/deletions do not automatically create them.

### Function 25 - Back up and restore the installation

1. Use phpMyAdmin Export on db_terpho, including structure and data for all tables.
2. Preserve the matching storage/face.key privately with the backup.
3. Preserve any needed local SMTP settings privately; do not publish credentials.
4. Copy the source project, including its .htaccess files. Runtime/models can be copied or reinstalled using the installer.
5. To restore/move to another computer, follow Complete step-by-step setup for your groupmate below and import the database before running migrations.

The biometric encryption key must match the restored face-template records. If it is missing or belongs to another database copy, HR needs to reenroll employees. Database restores also restore saved records/accounts from the backup date; there is no in-app undo for deleted records.

### Function 26 - Troubleshoot common messages

| Message / symptom | What to do |
| --- | --- |
| Blank page / old background | Use Chrome/Edge at the localhost URL and press Ctrl + Shift + R |
| Incorrect username or password | Use the website credentials; ask admin to reset an employee password under User logins |
| Too many login attempts | Wait the displayed cooldown; the current sign-in handler uses a five-minute cooldown after repeated failures |
| Link your account to an employee profile first | Admin links the login to a unique employee profile in User logins |
| No records found | Check the search term and Employee_ID link; records may not have been entered yet |
| Ask HR to enroll your face first | Sign in to your linked employee account and complete Face enrollment |
| Camera unavailable | Allow camera permission, close other webcam apps, and use localhost or HTTPS |
| Step 2 seems stuck | Follow YOUR LEFT/RIGHT arrow in the mirrored preview, make a small turn, keep both eyes visible, then hold still |
| Photo or screen presentation suspected | Use your real face in clear lighting; do not use a phone/print; ask HR to assess false rejections rather than bypass protection |
| Repeated image / expired check | Close camera and start a fresh live-camera check |
| Face did not match | Confirm the correct employee link/enrollment; HR may need to reenroll the actual employee |
| Internet time could not be synchronized | Restore the server internet connection and start another attendance attempt |
| Already recorded time in / open entry | Use Time out, or ask HR to inspect/correct the open session |
| Entry over 24 hours old | HR uses the open-entry correction form in Attendance summary |
| Set schedule | Admin saves actual work schedule settings before interpreting late/absent totals |
| Overlapping leave request | Check the existing Pending/Approved notice before submitting another range |
| Invalid / expired email verification link | Sign in as the intended employee; request a fresh link for the current profile address |
| SMTP not configured / delivery failed | Admin configures the real provider details, checks the outbox error, and retries Failed messages |
| Session expired | Refresh/sign in again, then retry the form |

Camera checks are software defenses, not certified protection against every screen/print/video/injected-camera attack. Physical employee/webcam testing and false-rejection evaluation are still required. Do not claim measured biometric accuracy or automatic payroll calculations from this implementation.

### Function 27 - Sign out and stop the local website

1. Complete attendance Time out first if you are ending your shift.
2. Click Sign out to end the website login session.
3. Close the browser tab.
4. Stop Apache and MySQL in XAMPP only when no other local project needs them.
5. Next time, start both XAMPP services and visit the website again; daily SQL reimport/reinstallation is not required.

### Catalog - All retained API module folders

These are the retained source folders under modules/. For normal use, select the corresponding database module in Other HR records and follow Function 4; this list is not a claim that each folder provides automatic business processing.

| Source module | Folder |
| --- | --- |
| account | modules/account/ |
| account lob | modules/account_lob/ |
| allowance type | modules/allowance_type/ |
| applicant comments | modules/applicant_comments/ |
| applicant info | modules/applicant_info/ |
| attendance | modules/attendance/ |
| attendance pt | modules/attendance_pt/ |
| attendance rfid v1 | modules/attendance_rfid_v1/ |
| audit | modules/audit/ |
| ben de minimis | modules/ben_de_minimis/ |
| card id | modules/card_id/ |
| categories | modules/categories/ |
| department | modules/department/ |
| device id | modules/device_id/ |
| emp allowance | modules/emp_allowance/ |
| emp attend | modules/emp_attend/ |
| emp attend sum | modules/emp_attend_sum/ |
| emp attend sum payroll | modules/emp_attend_sum_payroll/ |
| emp break | modules/emp_break/ |
| emp de minimis | modules/emp_de_minimis/ |
| emp de minimis rank | modules/emp_de_minimis_rank/ |
| emp dept | modules/emp_dept/ |
| emp info | modules/emp_info/ |
| emp type | modules/emp_type/ |
| eval criteria | modules/eval_criteria/ |
| eval item | modules/eval_item/ |
| holiday | modules/holiday/ |
| id | modules/id/ |
| interview ksa | modules/interview_ksa/ |
| job categ | modules/job_categ/ |
| job offering | modules/job_offering/ |
| leave credits | modules/leave_credits/ |
| leave logs | modules/leave_logs/ |
| leave request | modules/leave_request/ |
| leave type | modules/leave_type/ |
| log duration | modules/log_duration/ |
| memo | modules/memo/ |
| message | modules/message/ |
| news | modules/news/ |
| ob logs | modules/ob_logs/ |
| ob request | modules/ob_request/ |
| ot hrs | modules/ot_hrs/ |
| overtime | modules/overtime/ |
| pag loan | modules/pag_loan/ |
| pag loan amort | modules/pag_loan_amort/ |
| pagibig | modules/pagibig/ |
| payroll adjustment | modules/payroll_adjustment/ |
| payroll bonuses | modules/payroll_bonuses/ |
| payroll period | modules/payroll_period/ |
| payslip | modules/payslip/ |
| phil | modules/phil/ |
| position | modules/position/ |
| provinces | modules/provinces/ |
| requirement checklist | modules/requirement_checklist/ |
| requirements | modules/requirements/ |
| schedule | modules/schedule/ |
| schedule daily | modules/schedule_daily/ |
| schedule daily payroll | modules/schedule_daily_payroll/ |
| schedule plot | modules/schedule_plot/ |
| services | modules/services/ |
| sss | modules/sss/ |
| sss loan | modules/sss_loan/ |
| sss loan amort | modules/sss_loan_amort/ |
| supervisor | modules/supervisor/ |
| supervisor dept | modules/supervisor_dept/ |
| tax | modules/tax/ |
| tax semi | modules/tax_semi/ |
| tblaudit | modules/tblaudit/ |
| tblstart | modules/tblstart/ |
| team | modules/team/ |
| team assigned | modules/team_assigned/ |
| thirteenth month | modules/thirteenth_month/ |
| training | modules/training/ |
| user | modules/user/ |
| user type | modules/user_type/ |
| violations | modules/violations/ |
| violations class | modules/violations_class/ |
| violations points | modules/violations_points/ |

## Complete step-by-step setup for your groupmate

Follow these steps in order when running a separate copy on another **Windows 64-bit computer**. If your groupmate only uses an already-hosted website, they need its address and a browser rather than a separate local installation.

### Step 1 - Export the database on the original computer

1. On the computer where this project already works, open XAMPP Control Panel.
2. Start Apache and MySQL.
3. Open http://localhost/phpmyadmin/ in Chrome or Edge.
4. Click the db_terpho database in the left sidebar.
5. Click Export.
6. Select Quick and the SQL format. If using Custom instead, include all tables with both structure and data.
7. Click Export or Go and save the downloaded SQL file as db_terpho.sql.
8. Keep that SQL file outside htdocs, beside the project ZIP for handoff. Share the database and existing account passwords privately with your groupmate.

This export contains the actual database tables, accounts, and records. Copying the project folder alone does not copy the MySQL database. A newly created empty db_terpho database is not enough to run the application.

### Step 2 - Prepare the project folder for sharing

1. Locate C:\xampp\htdocs\terpho_hris.
2. Make a ZIP of the entire terpho_hris folder.
3. Include .htaccess files and the app, backend, config, docs, modules, scripts, tests, and workers folders.
4. To avoid downloading the recognition dependencies again, also include storage/runtime/ and storage/models/ in the ZIP.
5. Include storage/face.key if the exported database contains face enrollments that should continue working. Share this key privately with the database. Without the matching key, employees must be enrolled again.
6. The storage/browser-test/ profile and storage/dashboard-*.png screenshots are optional test artifacts; they are not needed for running the website. A copied storage/internet-time.json is just a cache and will be refreshed.
7. Give your groupmate the project ZIP and db_terpho.sql. Do not publish SMTP credentials or the biometric key in a public repository.

If sharing through Git, storage/ is ignored by this project's .gitignore. A clone therefore needs the runtime installation in Step 8 and a private transfer of the original encryption key if preserving enrollments. Do not assume Git included those files.

### Step 3 - Download and install XAMPP on the groupmate's computer

1. Open the [official XAMPP download page](https://www.apachefriends.org/download.html).
2. Download XAMPP for Windows, 64-bit. This project has been tested locally with PHP 8.2.12.
3. Run the installer and include Apache, MySQL/MariaDB, PHP, and phpMyAdmin.
4. Install into C:\xampp to match the commands in this guide.
5. Finish installation and open XAMPP Control Panel.

### Step 4 - Put the project in the correct folder

1. Extract the shared ZIP.
2. Copy the terpho_hris project folder into C:\xampp\htdocs\.
3. Check that the entry file is located exactly here:

       C:\xampp\htdocs\terpho_hris\index.html

4. It must not be inside an extra nested folder such as terpho_hris\terpho_hris\index.html.
5. Keep db_terpho.sql outside the public htdocs folder; import it in Step 6.

### Step 5 - Start Apache and MySQL

1. In XAMPP Control Panel, click Start beside Apache.
2. Click Start beside MySQL.
3. Confirm both are running in green.
4. Open http://localhost/ to check Apache.
5. Open http://localhost/phpmyadmin/ to check database administration access.

If Apache uses a different port, include it in the address, for example http://localhost:8080/phpmyadmin/. The rest of this guide assumes the default port 80.

### Step 6 - Import the shared database

1. Open http://localhost/phpmyadmin/.
2. Click New in the left sidebar.
3. Enter db_terpho as the database name and click Create. If that database already belongs to another working copy, back it up before importing into it.
4. Select db_terpho in the sidebar.
5. Click Import.
6. Click Choose File and select the shared db_terpho.sql.
7. Keep SQL as the format and click Import or Go.
8. Wait for the success message and confirm the imported tables appear, including tbl_emp_info, tbl_attendance, and tbl_payslip.

If phpMyAdmin reports an upload limit for the SQL file, use the MySQL client from Command Prompt instead:

```bat
C:\xampp\mysql\bin\mysql.exe -u root -p db_terpho < "C:\path\to\db_terpho.sql"
```

Replace the SQL path. Enter the actual MySQL password when prompted; press Enter only if that local account really has a blank password. This redirection example is for Command Prompt, not PowerShell.

### Step 7 - Configure a restricted database account

Do not put MySQL credentials in `config/database.php`. For the first setup on a machine, set `TERPHO_DB_ADMIN_USER` and `TERPHO_DB_ADMIN_PASSWORD` in the current PowerShell session, then run `scripts\setup-app-database.php`. It creates the restricted `terpho_hris_app` account and writes its random password to protected, ignored `storage\database.local.php`. Keep the admin variables available while running schema setup scripts, then remove them from the session. Never commit either credential.

The web application uses only the restricted account for SELECT, INSERT, UPDATE, and DELETE operations.
### Step 8 - Check or install Python, OpenCV, and the face models

Open PowerShell and go to the project folder:

```powershell
Set-Location C:\xampp\htdocs\terpho_hris
```

If storage/runtime/ and storage/models/ were copied completely, first verify them:

```powershell
& .\storage\runtime\python\python.exe --version
& .\storage\runtime\python\python.exe -m pip list
Test-Path .\storage\models\yunet.onnx
Test-Path .\storage\models\sface.onnx
Test-Path .\storage\models\minifasnet-v2.onnx
Test-Path .\storage\models\minifasnet-v1se.onnx
```

The interpreter should run, the package list should contain opencv-python-headless and numpy, and all four model checks should return True. The recorded versions are in the Installed software, packages, and files section below.

If the runtime, packages, or models are missing, run:

```powershell
powershell -ExecutionPolicy Bypass -File scripts\setup-face-runtime.ps1
```

Wait for Local face recognition runtime ready. This downloads Python/OpenCV/NumPy and the YuNet/SFace and MiniFASNet anti-spoofing models into the project, checks the pinned archive/model hashes, and retains model licenses. Internet access is required. It does not install a global Python interpreter or change the permanent PowerShell execution policy. Repeat the verification commands after it finishes.

You do not need to run this installer every time the website is opened.

### Step 9 - Run the initial setup and migration scripts

Still in PowerShell at C:\xampp\htdocs\terpho_hris, run these commands one at a time:

```powershell
& C:\xampp\php\php.exe scripts\setup-app-database.php
& C:\xampp\php\php.exe scripts\setup-local.php
& C:\xampp\php\php.exe scripts\setup-users.php
& C:\xampp\php\php.exe scripts\setup-study.php
& C:\xampp\php\php.exe scripts\seed-holidays-2026.php
Remove-Item Env:TERPHO_DB_ADMIN_USER, Env:TERPHO_DB_ADMIN_PASSWORD
```

The order matters: the initial account table is created before user-role migration. The study setup creates additional workflow tables and creates storage/face.key only if a key is not already present. The holiday import does not overwrite existing date entries.

If accounts were included in the SQL export, their passwords remain unchanged. An Already configured / Already exists message is normal. If a new initial account is created, the script prints its generated username/password; save those privately. These commands do not reset an existing password and are not substitutes for importing the original database.

### Step 10 - Open the website and sign in

1. Keep Apache and MySQL running.
2. Open Chrome or Edge.
3. Visit http://localhost/terpho_hris/.
4. Enter an existing username and password from the exported installation, or the newly generated credentials from Step 9.
5. Click Sign in.
6. Confirm the workspace loads.

If the old blank background appears, open http://localhost/terpho_hris/index.html?v=study-ui-20261016 and press Ctrl + Shift + R. Use the browser URL, not file:// or an editor's file preview.

There is no npm run dev command and no separate Python web server to start. Apache runs PHP, which launches the local Python workers when needed.

### Step 11 - Create and link a new employee user

1. Sign in as administrator.
2. Open Employee records and click Add record.
3. Enter the employee profile, using a short unique Employee_ID such as EMP001, and a valid company or personal email.
4. Save the employee record.
5. Click User logins in the header.
6. Enter a username and a password with at least 10 characters.
7. Enter the exact Employee_ID from the saved profile and save the login.
8. Sign out, then sign in with that employee username/password to confirm access.

An unlinked user can sign in but does not see employee records. The legacy User data module is not the place to create website login credentials; use User logins.

### Step 12 - Configure and test attendance

1. As admin, open Work schedule and save the actual shift start/end, workdays, and grace period.
2. Review Holiday calendar and add company or local holidays as needed.
3. The employee signs in to their linked account and opens Face enrollment.
4. Confirm the employee identity and consent, allow camera permission, and capture a clear image to enroll.
5. Sign in as that employee.
6. Open Time in / time out and allow camera access.
7. Face the camera and choose Verify and time in.
8. Later, choose Verify and time out.
9. Confirm the attendance record appears and HR can see it in Attendance summary.
10. Test a leave notice as the employee, then approve/reject it as admin.

The server needs internet access for attendance timestamps. Camera access works on localhost; using the webcam from another computer requires HTTPS. A copied encryption key must match the database enrollments; otherwise HR must reenroll faces. Attendance now requires two anti-spoofing models plus a server-verified head-turn challenge. Actual webcam/phone/print trials remain necessary; these checks are not a guarantee against every replay or spoof.

### Step 13 - Configure and test email only when needed

1. As admin, open Email delivery.
2. Enter the company's SMTP host, port, TLS mode, sender, username, and password.
3. Set the application URL that the employee can actually reach. A localhost link points to the computer opening the email, not automatically to the sender's computer.
4. Save the settings.
5. Confirm the employee's profile contains their correct email address.
6. Queue a verification email, then send it from the outbox.
7. Have the employee sign in and open the verification link from their received message.
8. Prepare and review a payslip in Payslip records.
9. Use Payslip distribution to queue that individual payslip, confirming HR review.
10. Send the next queued email, or run the optional queue command:

```powershell
& C:\xampp\php\php.exe scripts\send-mail.php
```

This command can send real queued emails using the configured sender. It is not required merely to open the website. Actual delivery needs working company SMTP settings; no sender credentials or scheduled delivery task are supplied automatically. Salary amounts remain entered and reviewed by HR.

### Step 14 - Start the website on later days

After the one-time setup, only:

1. Open XAMPP Control Panel.
2. Start Apache and MySQL.
3. Open http://localhost/terpho_hris/.
4. Sign in.

Do not import the SQL again or rerun installers every day. When finished, stop Apache/MySQL only if no other local project needs them.

### Handoff checklist

- [ ] Project extracted to C:\xampp\htdocs\terpho_hris.
- [ ] Apache and MySQL start successfully.
- [ ] db_terpho.sql imported with all required tables.
- [ ] storage/database.local.php exists and the restricted app database account works.
- [ ] Local Python, OpenCV, NumPy, and all four face models are available.
- [ ] The original face.key was preserved when retaining face enrollments.
- [ ] Setup/migration commands completed without errors.
- [ ] Admin and employee sign-in work.
- [ ] Employee login is linked to the correct Employee_ID.
- [ ] Actual schedule is configured and webcam attendance is tested.
- [ ] SMTP and email verification are tested if email delivery will be used.

## Installed software, packages, and files

Inventory checked on **October 16, 2026 (Asia/Manila)** using the local executables and package metadata. The following software was already provided by XAMPP; the Python runtime, Python packages, and face models were installed inside this project.

### XAMPP software already on this computer

| Component | Verified version | Location / purpose |
| --- | --- | --- |
| Apache | 2.4.58, Windows 64-bit | C:\xampp\apache\bin\httpd.exe; serves the website |
| PHP | 8.2.12 | C:\xampp\php\php.exe; login, API, database access, and setup commands |
| MariaDB command-line client | 10.4.32 | C:\xampp\mysql\bin\mysql.exe; the client bundled with XAMPP, not a query of the running server version |

The application database is db_terpho. Existing PHP extensions include PDO/pdo_mysql for MySQL access and OpenSSL for encryption. PHP and Apache are not installed into the project folder.

### Python runtime and installed packages

The project uses a local **Python 3.12.10, Windows 64-bit embeddable runtime**. It is started by PHP when a worker is needed.

| Installed component | Version | Installed location | Purpose |
| --- | --- | --- | --- |
| Python | 3.12.10 | storage/runtime/python/python.exe | Runs the face, internet-time, and email workers |
| opencv-python-headless | 4.13.0.92 | storage/runtime/python/Lib/site-packages/cv2/ | Face detection, alignment, and matching; imported as cv2 |
| NumPy | 2.5.4 | storage/runtime/python/Lib/site-packages/numpy/ | Image buffers and numerical face vectors |
| pip | 26.2.1 | storage/runtime/python/Lib/site-packages/pip/ | Installs the local Python dependencies |

OpenCV reports its runtime version as 4.13.0; 4.13.0.92 is the Python package build version. Package pins are in [workers/requirements.txt](workers/requirements.txt). Email delivery uses Python's built-in smtplib, ssl, and email modules. Internet-time retrieval uses built-in urllib.request, ssl, email.utils, and time; those modules are included with Python and have no separate pip installation.

The runtime installation also contains:

| File or directory | Purpose |
| --- | --- |
| storage/runtime/python.zip | Downloaded Python embeddable installation archive |
| storage/runtime/get-pip.py | pip bootstrap installer |
| storage/runtime/python/pythonw.exe | Windowless Python executable supplied in the runtime |
| storage/runtime/python/python312.zip | Archived Python standard library |
| storage/runtime/python/python312._pth | Local import paths and site-package configuration |
| storage/runtime/python/python3.dll and python312.dll | Python runtime libraries |
| storage/runtime/python/Lib/site-packages/ | Installed OpenCV, NumPy, pip, package metadata, and dependency libraries |
| storage/runtime/python/Scripts/ | Local pip and NumPy command-line launchers |
| storage/runtime/python/LICENSE.txt | Python license |
| Other .dll and .pyd files under storage/runtime/python/ | Bundled SSL, compression, sockets, SQLite, Windows runtime, and standard-library extension components |

Every installed runtime and model file, including the individual DLL, PYD, package, and metadata files, is listed in the [complete file-by-file inventory](docs/INSTALLED-FILES.txt). Files inside the Python standard-library ZIP are represented by the ZIP itself.

### Facial recognition model files

| Local file | Upstream model | Size in bytes | Purpose |
| --- | --- | --- | --- |
| storage/models/yunet.onnx | face_detection_yunet_2023mar.onnx | 232,589 | YuNet detects the face and its landmarks |
| storage/models/sface.onnx | face_recognition_sface_2021dec.onnx | 38,696,353 | SFace creates face features for one-to-one matching |
| storage/models/YUNET-LICENSE.txt | YuNet MIT license | See file inventory | Model license notice |
| storage/models/SFACE-LICENSE.txt | SFace Apache 2.0 license | See file inventory | Model license notice |
| storage/models/test-face.jpg | OpenCV sample lena.jpg | See file inventory | Recognition test image only; not an employee enrollment |
| storage/models/minifasnet-v2.onnx | MiniFASNetV2 ONNX export | 1,743,581 | Passive phone-screen / printed-photo attack classification at crop scale 2.7 |
| storage/models/minifasnet-v1se.onnx | MiniFASNetV1SE ONNX export | 1,742,335 | Second passive anti-spoof classifier at crop scale 4.0 |
| storage/models/MINIFASNET-LICENSE.txt | Silent-Face-Anti-Spoofing Apache 2.0 license | See file inventory | Upstream model family notice |
| storage/models/MINIFASNET-ONNX-LICENSE.txt | ONNX export Apache 2.0 license | See file inventory | Exporter license notice |

The browser sends a camera image to PHP. The server runs workers/face_worker.py, detects one face with YuNet, aligns it, and uses SFace to compare it with the authenticated employee's encrypted enrollment template. The initial cosine threshold is 0.45 and needs evaluation with actual employees. Face images are processed in memory; enrolled templates are stored encrypted in the database.

**Both attendance actions now require anti-spoof and movement checks.** MiniFASNetV2 and MiniFASNetV1SE must both classify the face as live; the employee then follows a randomized front/head-turn/front sequence checked on the server. Images alone or browser-supplied success flags cannot record attendance. Real phone-screen, printed-photo, and webcam trials with employees are still required; no universal spoof-proof guarantee is claimed.

Model sources: [YuNet](https://github.com/opencv/opencv_zoo/tree/main/models/face_detection_yunet), [SFace](https://github.com/opencv/opencv_zoo/tree/main/models/face_recognition_sface), and [OpenCV face-recognition documentation](https://docs.opencv.org/4.13.0/d0/dd4/tutorial_dnn_face.html). Runtime source: [Python 3.12.10](https://www.python.org/downloads/release/python-31210/).

### Application files that use the installed components

| File | Purpose |
| --- | --- |
| index.html and app/login.js | Sign-in interface |
| home.html, app/workspace.js, and app/study.js | Admin and employee interfaces |
| app/assets/css/portal.css | Current interface styles |
| app/users/login-user.js | Redirect for an old cached login page |
| login.php and api.php | Authentication and authenticated API entry points |
| config/database.php and config/runtime.php | Database connection, sessions, permissions, and JSON responses |
| config/core.php | Legacy pagination and base URL settings |
| config/mail.example.json | Example SMTP configuration; not active sender credentials |
| backend/study-api.php | Attendance, enrollment, leave, holidays, summaries, and email workflows |
| backend/study-functions.php | Worker invocation, biometric encryption, attendance tally, and internet-time caching |
| backend/study-mail.php | Email queue processing and recipient checks |
| backend/models/ and backend/shared/ | Retained legacy models and helper functions |
| modules/ | 78 grouped legacy API modules |
| workers/face_worker.py | Face identity matching and mandatory live-face model checks |
| workers/anti_spoof.py | Two MiniFASNet models, contextual crops, and head-pose measurement |
| backend/liveness.php | Server-owned challenge, nonces, expiry, replay checks, and single-use attendance tickets |
| workers/time_worker.py | TLS-verified internet-time sampling |
| workers/mail_worker.py | Individual SMTP messages with TLS |
| workers/requirements.txt | Pinned OpenCV and NumPy dependencies |
| scripts/setup-face-runtime.ps1 | Installs the local runtime/packages/models and checks the archive/model hashes |
| scripts/setup-local.php | Initial admin account setup; preserves existing accounts |
| scripts/setup-users.php | User-role migration and initial user account |
| scripts/setup-study.php | Workflow tables, initial settings, and biometric encryption key |
| scripts/seed-holidays-2026.php | Initial national holiday calendar |
| scripts/send-mail.php | CLI email queue runner |
| .htaccess files | Private-directory protection, compatibility routing, and cache controls |

### Local generated files and settings

These paths contain local installation data or test artifacts. The README and file inventory list paths only; they do not copy credential values or key contents.

| Path | Status / purpose |
| --- | --- |
| storage/face.key | Existing private encryption key; needed to decrypt enrolled face templates |
| storage/internet-time.json | Generated internet-time sample cache; refreshed as needed |
| storage/mail.local.json | Created only after saving SMTP settings; no sender configuration is installed yet |
| storage/dashboard-desktop.png and dashboard-mobile.png | Browser-test screenshots |
| storage/browser-test/ | Temporary headless browser profile used for testing |

The two MiniFASNet anti-spoof models are installed. SMTP sender credentials and a scheduled email-delivery task are not installed. The email worker is implemented, but actual delivery requires company SMTP settings and an explicit send or scheduled worker run.

### Existing frontend libraries retained with the project

The older browser assets include jQuery 3.4.1, Bootstrap JavaScript 3.3.7, and Bootbox 5.4.0 under app/assets/js/. They were already present in the supplied project. The current sign-in and workspace scripts use native browser APIs.

### Installation and verification commands

Run these from the project folder in PowerShell when setting up the local recognition runtime on another computer:

```powershell
Set-Location C:\xampp\htdocs\terpho_hris
powershell -ExecutionPolicy Bypass -File scripts\setup-face-runtime.ps1
```

The installer downloads files into this project's protected storage directory. It is not required every time you open the website. The optional test-face.jpg sample is present on this computer; the runtime installer does not download that test image.

To inspect installed versions without installing anything:

```powershell
& .\storage\runtime\python\python.exe --version
& .\storage\runtime\python\python.exe -m pip list
& C:\xampp\php\php.exe --version
& C:\xampp\apache\bin\httpd.exe -v
& C:\xampp\mysql\bin\mysql.exe --version
```

The recorded versions are a snapshot of this installation, not a claim that they are the latest available releases. For database migration and a complete move to another computer, follow [Detailed setup and troubleshooting](docs/RUNNING-LOCALLY.md).

## First-time company setup

As administrator:

1. Employee records: add the employee profile and a unique Employee_ID, plus a valid company or personal email.
2. User logins: create or edit a login and link that same Employee_ID.
3. Work schedule: enter the real workdays, start/end times, and grace period.
4. Face enrollment: the employee confirms their linked profile and consent, then captures their face. Allow camera access when prompted.
5. Holiday calendar: review the 2026 national baseline and add local/company dates as needed.
6. Email delivery: configure the SMTP sender and a reachable application URL before sending verification or payslip emails.

Employees can then record face-verified time in/out, submit leave notices, verify their profile email, and view their own records. A new login without an Employee_ID can sign in but has no employee records to display.

Attendance requires an internet connection on the server for time synchronization. Camera access works on localhost; access from another computer requires HTTPS for browser camera permission. Face enrollment is required before logging attendance.

Salary amounts are entered and reviewed by HR. Automatic salary calculation is excluded by the study's scope. HR can review attendance totals, approve leave, and queue individual payslip emails.

## Optional: run the email queue manually

Configure Email delivery first. Then open PowerShell and run:

```powershell
Set-Location C:\xampp\htdocs\terpho_hris
& C:\xampp\php\php.exe scripts\send-mail.php
```

This sends up to 20 queued messages. Running it can deliver real emails using the configured sender. It is not needed to open or sign in to the website. The admin can also choose Send next queued email in the interface. No email was sent during project setup.

## Stop the website

Close your browser tab, then click Stop beside Apache and MySQL in XAMPP when you are finished and no other local project needs them. Start both services again next time.

## Project organization

```text
terpho_hris/
  index.html          Sign-in page
  home.html           Admin / employee workspace
  login.php           Sign-in endpoint
  api.php             Main authenticated API
  app/                Browser scripts, styles, and assets
  backend/            Workflow logic, models, and shared PHP helpers
  config/             Database, runtime, and legacy pagination settings
  modules/            78 grouped legacy API modules
  scripts/            CLI setup, migration, and mail commands
  workers/            Python face, internet-time, and SMTP workers
  storage/            Private runtime, models, keys, and local settings
  tests/              Automated development checks
  docs/               Study mapping and detailed guides
```

Old API paths such as account/read-all-account.php still work through Apache rewrite rules. New file locations are under modules/. Keep the .htaccess files; they provide compatibility routes and protect private files.

## More help

- [Detailed setup and troubleshooting](docs/RUNNING-LOCALLY.md)
- [Folder responsibilities and moved files](docs/PROJECT-STRUCTURE.md)
- [Study requirements and implementation limits](docs/STUDY-IMPLEMENTATION.md)

A full source scan also found seven retained legacy PHP syntax errors, documented in [Known legacy issues](docs/KNOWN-LEGACY-ISSUES.md). The current workspace uses the separate main API.


### Anti-spoof attendance checks and tests

Every time-in and time-out requires six or more distinct frames, with a randomized head turn between two frontal phases. Both models must predict the live class on every checked frame, each live score must be at least 0.65, and their mean live score at least 0.80. Identity matching also applies to every frame. The model crops use raw BGR values, following the ONNX exporter. No extra pip package was needed: OpenCV DNN runs both ONNX models.

The server owns the challenge, checks frame uniqueness, issues a new nonce after each accepted submission, and grants a 15-second, single-use ticket tied to the employee and time-in/time-out intent. Image-only calls to the old attendance path are rejected. Challenges expire after 90 seconds. Camera images stay in process memory; PHP sessions retain challenge metadata and image hashes, not the images.

Enrollment also requires passive anti-spoof classification. Models missing, model errors, missing/expired tickets, replayed nonces, or failed checks block attendance; no image-only fallback is enabled. Normal account Sign out remains available, because it ends the login session rather than creating an attendance time-out.

Installed model exports: [yakhyo/face-anti-spoofing](https://github.com/yakhyo/face-anti-spoofing), based on [minivision-ai/Silent-Face-Anti-Spoofing](https://github.com/minivision-ai/Silent-Face-Anti-Spoofing). This is a webcam software defense; it is not certified presentation-attack detection and does not guarantee detection of all screens, prints, masks, replay videos, or injected camera streams. Thresholds need evaluation on actual company cameras and employees.

Run the model and protocol tests:

```powershell
& C:\xampp\php\php.exe tests\liveness-unit.php
& .\storage\runtime\python\python.exe tests\anti-spoof-test.py
```

The model test uses upstream public examples at storage/spoof-tests/image_F1.jpg, image_F2.jpg, and image_T1.jpg. They are test assets, not saved employee pictures. On another computer, optional sample download is available using:

```powershell
powershell -ExecutionPolicy Bypass -File scripts\setup-face-runtime.ps1 -IncludeTestImages
```

An isolated localhost API bypass test can be run without changing real user passwords:

```powershell
& C:\xampp\php\php.exe tests\anti-spoof-fixture.php
node tests\anti-spoof-api.cjs
& C:\xampp\php\php.exe tests\anti-spoof-fixture.php cleanup
```

Always run cleanup after the API test, even if it fails. It removes only its temporary test account/profile/enrollment. No real attendance is created by that test. Automated coverage includes the upstream spoof examples, still-frame/challenge failure, nonce replay, ticket ownership/intent/expiry, and image-only attendance bypasses. A positive physical webcam challenge and your own phone/print attempts still need manual testing.
### If the camera check gets stuck at Step 2

The camera preview is now mirrored, like looking into a mirror. Follow the large arrow labeled YOUR LEFT or YOUR RIGHT: turn your own head slightly in that direction, keep both eyes visible, and hold the position when Good / Position found appears. The server tells you if you turn the other way. Step 3 asks you to look straight again and gives centering feedback. The photo checks and required movement thresholds remain enabled.

After updating this project, press Ctrl + Shift + R so the browser loads the new camera instructions and styles. This change improves direction guidance; actual webcam acceptance still needs testing on the employee's camera.

### Mobile camera layout

The enrollment/attendance camera opens full-screen on small phones, uses a flexible contained video preview, and keeps the Close button, prompts, status, and action buttons within the visible viewport. The page behind it is locked while the camera is open and restored on close. Landscape phones use a two-column preview/instruction layout. Long errors replace the active-step instructions so the controls remain visible. Refresh with Ctrl + Shift + R after updating. Layout checks cover ready, challenge, and error states at seven portrait/landscape phone, tablet, and desktop sizes; physical-device testing is still recommended.
