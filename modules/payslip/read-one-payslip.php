<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payslip.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare payslip object 
$payslip = new Payslip($db); 

// set ID property of record to read 
$payslip->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$payslip->readOne(); 

if($payslip->Employee_ID!=null){ 
 // create array 
 $payslip_arr = array( 
 "id" => $payslip->id, 
 "Employee_ID" => $payslip->Employee_ID, 
 "Payroll_ID" => $payslip->Payroll_ID, 
 "Monthly_Pay" => $payslip->Monthly_Pay, 
 "Total_Late" => $payslip->Total_Late, 
 "Total_UT" => $payslip->Total_UT, 
 "Total_Absent" => $payslip->Total_Absent, 
 "Total_Tardiness" => $payslip->Total_Tardiness, 
 "Total_OT" => $payslip->Total_OT, 
 "Total_OT_Rest_Pay" => $payslip->Total_OT_Rest_Pay, 
 "Total_OT_Pay" => $payslip->Total_OT_Pay, 
 "Total_Holiday_Pay" => $payslip->Total_Holiday_Pay, 
 "Total_Add_Adjustment" => $payslip->Total_Add_Adjustment, 
 "Total_Less_Adjustment" => $payslip->Total_Less_Adjustment, 
 "Christmas_Bonus" => $payslip->Christmas_Bonus, 
 "Performance_Bonus" => $payslip->Performance_Bonus, 
 "Rice_Subsidy" => $payslip->Rice_Subsidy, 
 "Clothing_Allowance" => $payslip->Clothing_Allowance, 
 "Laundry_Allowance" => $payslip->Laundry_Allowance, 
 "Medical_Allowance" => $payslip->Medical_Allowance, 
 "Gross_Benefits" => $payslip->Gross_Benefits, 
 "Total_Non_Tax_De_Mini" => $payslip->Total_Non_Tax_De_Mini, 
 "Basic_Pay_Monthly" => $payslip->Basic_Pay_Monthly, 
 "Basic_Pay_Semi" => $payslip->Basic_Pay_Semi, 
 "SSS_Premium" => $payslip->SSS_Premium, 
 "SSS_Employer" => $payslip->SSS_Employer, 
 "PhilHealth_Premium" => $payslip->PhilHealth_Premium, 
 "PhilHealth_Employer" => $payslip->PhilHealth_Employer, 
 "PagIbig_Premium" => $payslip->PagIbig_Premium, 
 "PagIbig_Employer" => $payslip->PagIbig_Employer, 
 "Total_Contribution" => $payslip->Total_Contribution, 
 "Thirteenth_Month_Pay" => $payslip->Thirteenth_Month_Pay, 
 "Excess_De_Minimis" => $payslip->Excess_De_Minimis, 
 "Total_13th_Other_Bene" => $payslip->Total_13th_Other_Bene, 
 "Non_Taxable_13th_Othe" => $payslip->Non_Taxable_13th_Othe, 
 "Taxable_13th_Other_Be" => $payslip->Taxable_13th_Other_Be, 
 "Total_Wage" => $payslip->Total_Wage, 
 "Gross_Compensation" => $payslip->Gross_Compensation, 
 "Total_Non_Tax_Compens" => $payslip->Total_Non_Tax_Compens, 
 "Total_Tax_Compensatio" => $payslip->Total_Tax_Compensatio, 
 "Income_Other_Mwe" => $payslip->Income_Other_Mwe, 
 "Net_Tax_Compensation" => $payslip->Net_Tax_Compensation, 
 "SSS_Loan" => $payslip->SSS_Loan, 
 "PagIbig_Loan" => $payslip->PagIbig_Loan, 
 "Withholding_Tax" => $payslip->Withholding_Tax, 
 "Net_Pay" => $payslip->Net_Pay 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($payslip_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Payslip record does not exist.")); 
} 
?>