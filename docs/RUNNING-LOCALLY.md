# Detailed local setup and troubleshooting

## Requirements

- Windows with XAMPP (Apache, PHP, and MySQL).
- Project folder at C:\xampp\htdocs\terpho_hris.
- The original db_terpho database with the legacy module tables.
- Chrome or Edge; a working webcam for face attendance.
- Internet access on the server for internet timestamps.
- SMTP sender settings for actual email delivery.

The existing installation already has the database and local recognition runtime. Start Apache and MySQL, then visit http://localhost/terpho_hris/. This is a PHP application, so no Node development server is needed.

## Apache will not start

Read the Apache log in XAMPP. A common cause is another program using the configured HTTP/HTTPS ports. If you change Apache to port 8080, use http://localhost:8080/terpho_hris/. Keep the base URL in config/core.php and app/app.js consistent if using the older module pages.

## Database unavailable

Start MySQL, then open http://localhost/phpmyadmin/. Check that db_terpho exists. Check that protected storage/database.local.php exists. Runtime database credentials are stored there and are not committed.

On this installation, the original database already exists. No original .sql backup was supplied with the project files. When moving to another computer, export db_terpho from phpMyAdmin on the source computer and import it on the new computer before running migrations. Creating an empty database alone is not sufficient.

## Moving or installing the project on another computer

1. Copy the project to C:\xampp\htdocs\terpho_hris on the destination.
2. Import the exported db_terpho database using phpMyAdmin.
3. Set TERPHO_DB_ADMIN_USER and TERPHO_DB_ADMIN_PASSWORD in the current PowerShell session, then run scripts/setup-app-database.php to create the restricted web account and protected local credential file.
4. Copy protected storage/face.key with the database if preserving enrolled face templates. If it is missing, employees need face reenrollment.
5. Open PowerShell in the project directory and run the following for initial setup. After updating to a version that adds a database table, rerun the matching setup script; these scripts preserve existing passwords and business records.

```powershell
Set-Location C:\xampp\htdocs\terpho_hris
& C:\xampp\php\php.exe scripts\setup-app-database.php
& C:\xampp\php\php.exe scripts\setup-local.php
& C:\xampp\php\php.exe scripts\setup-users.php
& C:\xampp\php\php.exe scripts\setup-study.php
& C:\xampp\php\php.exe scripts\seed-holidays-2026.php
powershell -ExecutionPolicy Bypass -File scripts\setup-face-runtime.ps1
```

`setup-local.php` creates the payslip-notification inbox table and is safe to rerun. If an initial account is created, its generated password is printed once; save it privately. The PowerShell command bypasses execution policy only for that process and downloads the Python/OpenCV runtime and models; it does not install a global Python interpreter. The runtime and model downloads require internet access.

The setup-local.php, setup-users.php, and setup-study.php schema migrations require the MySQL admin environment variables for that PowerShell session. If starting with a database export that already contains app_* tables and accounts, migrations are still safe to rerun. They are not a way to reset an existing password. Refresh SMTP settings and the application URL for the destination machine.

## Blank page or old background

Open http://localhost/terpho_hris/index.html?v=study-ui-20261016 in Chrome or Edge, then press Ctrl + Shift + R. The original cached login script has a compatibility redirect. Do not use an old editor preview, file://, or another project folder. Apache serves the entry page as index.html.

## Camera or face attendance problems

- Allow camera permission and close other programs using the webcam.
- Use localhost for local testing or HTTPS when accessing from another device.
- Have HR link the login to an existing unique Employee_ID and enroll that employee's face.
- Keep one face visible, move closer, and use clear lighting.
- Attendance timestamps require a fresh server internet-time sample. If synchronization fails, fix the server connection and try again.
- For an old open attendance entry, HR can select that employee in Attendance summary and save a time-out correction with a reason.

Attendance now requires the installed MiniFASNetV2 and MiniFASNetV1SE anti-spoof models plus a randomized head-turn sequence verified on the server. Follow the prompts in the camera dialog. Image-only requests are rejected. A physical webcam/phone/print trial with actual employees is still required; detection is not guaranteed against all presentation attacks.

## Email problems

Configure Email delivery with a real SMTP host, TLS mode, sender, credentials, and application URL. The local configuration is stored in protected storage/mail.local.json. An example is in config/mail.example.json.

A profile email must be verified before payslip delivery. Changing the profile address requires reverification. The application URL in the message must be reachable by the employee; localhost refers to the computer opening the email.

The worker is optional for manual website startup:

```powershell
& C:\xampp\php\php.exe C:\xampp\htdocs\terpho_hris\scripts\send-mail.php
```

After a real delivery trial, the command can be scheduled with Windows Task Scheduler. No scheduled task has been installed. Failed messages can be queued for retry in the interface. Sent means accepted by SMTP, not confirmed inbox delivery. Investigate interrupted Sending states before retrying to avoid duplicate messages.

## Development checks

Run PHP unit checks and the local Python worker tests from the project root:

```powershell
& C:\xampp\php\php.exe tests\study-unit.php
& .\storage\runtime\python\python.exe tests\face-worker-test.py
& .\storage\runtime\python\python.exe tests\mail-worker-test.py
```

The face test requires the optional OpenCV test image at storage/models/test-face.jpg. It is present on this computer. Integration/browser tests use TERPHO_TEST_ADMIN_PASSWORD and TERPHO_TEST_USER_PASSWORD environment variables; do not put passwords into committed files. Run integration tests only against local development data because they create temporary fixtures and temporarily link the existing user account. Browser tests require a headless Chrome debugging endpoint on port 9223.
