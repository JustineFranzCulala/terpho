# Project structure

## Web entry points

The root contains index.html, home.html, login.php, and api.php so the website keeps the same localhost address. Apache .htaccess controls cache behavior, the entry page, and legacy URL compatibility.

## Application folders

| Folder | Purpose |
| --- | --- |
| app/ | Frontend JavaScript, CSS, images, and retained older browser scripts |
| backend/ | Study workflows and internal PHP implementation |
| backend/models/ | The original PHP model classes, previously objects/ |
| backend/shared/ | Shared utilities, previously shared/ |
| config/ | Database connection, session/runtime, legacy pagination configuration, SMTP example |
| modules/ | The 78 original CRUD API folders, grouped together |
| scripts/ | CLI setup/migration commands, email queue runner, runtime installer |
| workers/ | Python face, internet-time, and SMTP workers plus requirements |
| storage/ | Private generated files, model binaries, runtime, encryption key, SMTP settings |
| tests/ | Development-only automated checks |
| docs/ | Manual startup guide, structure map, and study traceability |

## Moved files

- Root module directories such as account/, emp_info/, and payslip/ moved to modules/account/, modules/emp_info/, and modules/payslip/.
- The original services CRUD endpoints moved to modules/services/.
- objects/ moved to backend/models/; shared/ moved to backend/shared/.
- config/study-api.php, study-functions.php, and study-mail.php moved to backend/.
- config/setup-local.php, setup-users.php, setup-study.php, and seed-holidays-2026.php moved to scripts/.
- services/send-mail.php and setup-face-runtime.ps1 moved to scripts/.
- Python worker files and requirements.txt moved from services/ to workers/.

Includes and worker paths were updated for the new locations. Old API URLs remain mapped to modules/ with an Apache rewrite rule, so older callers and pagination links keep working. Apache mod_rewrite is enabled in this XAMPP installation. Private backend, scripts, config, workers, storage, and test directories retain access protection.

No database tables, business records, passwords, face templates, or installed model files were moved or reset as part of this cleanup. Older endpoint/model implementation issues are not rewritten by the organization change; the main workspace uses api.php.
