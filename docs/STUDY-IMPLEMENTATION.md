# Study implementation record

The supplied Chapters I and II are the source of requirements. Scope and Delimitation controls payroll behavior: HR enters and reviews salaries; the system tallies attendance and distributes payslips. Automatic salary, tax, contribution, allowance, or deduction computation is excluded, despite broader wording elsewhere in the study. No desktop or mobile application was added.

| Study requirement | Implementation | Remaining setup or acceptance |
| --- | --- | --- |
| Dedicated Terpho HRIS | Admin and employee dashboards with focused workflow navigation | Open http://localhost/terpho_hris/ |
| Employee identity and access | Hashed passwords, admin/user roles, Employee ID linking, CSRF protection, server-enforced ownership | Create employee profiles and link their logins |
| Facial recognition attendance | HR camera enrollment with consent, YuNet detection and SFace matching on the server, encrypted templates, time in/out | Enroll actual employees and test their webcams and lighting |
| Internet timestamps | TLS-verified HTTPS Date samples cached against a monotonic clock for five minutes, displayed in Asia/Manila | Attendance stops when a fresh sample is unavailable; browser time is never accepted as a timestamp |
| Attendance integrity | Daily duplicate prevention, paired time-out, overnight duration up to 24 hours, logged HR correction for open entries | Configure company shifts before interpreting late/absent totals |
| Philippine holidays | 2026 national baseline, working/non-working distinctions, editable local/company dates | HR maintains later proclamations and subsequent years |
| Leave notices | Own-account leave submission, overlap validation, per-request Accept/Reject actions in the HR review table | Approved leave is excluded from absence tallies |
| Payroll attendance tally | Date-range present, late, absent, leave, holiday, and incomplete-entry counts | Present dates are deduplicated; late is a subset of present; today/future dates are not marked absent |
| Email accuracy | Format validation plus expiring ownership-verification link tied to the employee and their current profile address | Actual employee must open the delivered link; changed addresses need reverification |
| Individual payslip distribution | Reviewed stored payslips, individual HTML messages, verified recipients, queue and delivery states, failed-message retry | Configure SMTP and a reachable application URL; no live email was sent during setup |
| In-app payslip notices | Staggered employee polling every 60–90 seconds while the workspace tab is visible; each check receives up to 10 queued notices | This reduces avoidable request bursts but does not certify capacity for 150 simultaneous users |
| Automated distribution | scripts/send-mail.php queue worker, optional scheduled execution, one-message admin dispatch | Configure sender credentials and schedule the worker after delivery testing |
| Quality and traceability | Private runtime storage, protected encryption key, audit events, workflow tests and browser checks | Actual employee acceptance testing remains necessary |

Face matching is one-to-one verification against the authenticated employee's enrolled template. It does not identify unknown people or trust browser-provided embeddings. Images are processed in memory; only encrypted embeddings are retained. Enrollment removal deletes that template. The model checks for a single sufficiently large, clear face, and now requires two MiniFASNet anti-spoof classifiers plus a randomized server-owned head-turn challenge before attendance. Physical camera/phone/print validation remains necessary; it is not certified spoof-proof protection. Matching accuracy and the initial 0.45 cosine threshold need evaluation using actual employees; no measured accuracy is claimed.

Internet time comes from HTTPS response Date headers with bounded request duration, not changes to Windows time settings. Precision is approximately seconds, not a dedicated NTP implementation. If synchronization fails, the dashboard labels its server-clock fallback and attendance refuses to use that fallback. One company-wide schedule is supported. Rotating shifts need a separate extension. Attendance duration is elapsed time, not payable hours or automatic salary computation. An overnight session belongs to its time-in calendar date.

tbl_attendance remains the attendance record source. New leave notices, holidays, face enrollments, email verification, outbox, and audit events use app_* workflow tables. Older tbl_leave_request and tbl_holiday records remain available as legacy records; they are not silently treated as approved notices or official calendar entries. HR must review imported historical records before migration.

TAM, DeLone & McLean, SPT, and TTF guide workflow design and evaluation. Software implementation does not establish user satisfaction or prove research hypotheses. No survey findings, biometric accuracy percentages, or research results were fabricated.

Implementation sources:

- [OpenCV detection and recognition documentation](https://docs.opencv.org/4.13.0/d0/dd4/tutorial_dnn_face.html): detection, alignment, embeddings, and cosine matching. Model licenses are retained in protected storage/models.
- [Government copy of Proclamation 1006, 2026 holiday baseline](https://omcrs.nia.gov.ph/?q=system/files/mc/2025_089.pdf).
- [Proclamation 1189, Eid'l Fitr on March 20, 2026](https://pco.gov.ph/news_releases/proclamation-no-1189-s-2026-declaring-friday-20-march-2026-a-regular-holiday-throughout-the-country-in-observance-of-eidl-fitr-feast-of-ramadhan/).
- [Proclamation 1264, Eid'l Adha on May 27, 2026](https://pco.gov.ph/news_releases/palace-declares-may-27-as-a-regular-holiday-for-eidl-adha-observance/).

The calendar baseline does not discover future national or local proclamations automatically.
