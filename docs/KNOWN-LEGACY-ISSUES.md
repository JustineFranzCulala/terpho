# Legacy PHP syntax issues found during file organization

A broad syntax scan checked 641 PHP files after grouping the folders. Seven retained legacy files have syntax errors unrelated to their include paths. These were not repaired as part of the directory cleanup. The current workspace uses api.php and the backend/study-* handlers rather than these older implementations.

| File | Existing syntax problem |
| --- | --- |
| backend/models/emp_attend_sum.php | Missing object variable before ->Log_Out_Remarks near line 157 |
| backend/models/emp_attend_sum_payroll.php | Missing object variable before ->Log_Out_Remarks near line 157 |
| modules/applicant_info/read-all-applicant_info.php | Missing comma before Resume in the response array |
| modules/applicant_info/read-paging-applicant_info.php | Missing comma before Resume in the response array |
| modules/applicant_info/search-applicant_info.php | Missing comma before Resume in the response array |
| modules/leave_credits/create-leave_credits.php | Stray s after the Database constructor near line 12 |
| modules/payslip/create-payslip.php | Unmatched else near line 140 |

The main sign-in, generic module access, study dashboard, worker paths, and compatibility routing are checked separately. Do not treat this organization change as verification of every older CRUD implementation.
