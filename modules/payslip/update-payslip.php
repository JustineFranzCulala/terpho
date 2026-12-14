<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payslip.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare payslip object 
$payslip = new Payslip($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$payslip->id = $data->id; 

// set property values 
$payslip->Employee_ID = $data->Employee_ID; 
$payslip->Payroll_ID = $data->Payroll_ID; 
$payslip->Monthly_Pay = $data->Monthly_Pay; 
$payslip->Total_Late = $data->Total_Late; 
$payslip->Total_UT = $data->Total_UT; 
$payslip->Total_Absent = $data->Total_Absent; 
$payslip->Total_Tardiness = $data->Total_Tardiness; 
$payslip->Total_OT = $data->Total_OT; 
$payslip->Total_OT_Rest_Pay = $data->Total_OT_Rest_Pay; 
$payslip->Total_OT_Pay = $data->Total_OT_Pay; 
$payslip->Total_Holiday_Pay = $data->Total_Holiday_Pay; 
$payslip->Total_Add_Adjustment = $data->Total_Add_Adjustment; 
$payslip->Total_Less_Adjustment = $data->Total_Less_Adjustment; 
$payslip->Christmas_Bonus = $data->Christmas_Bonus; 
$payslip->Performance_Bonus = $data->Performance_Bonus; 
$payslip->Rice_Subsidy = $data->Rice_Subsidy; 
$payslip->Clothing_Allowance = $data->Clothing_Allowance; 
$payslip->Laundry_Allowance = $data->Laundry_Allowance; 
$payslip->Medical_Allowance = $data->Medical_Allowance; 
$payslip->Gross_Benefits = $data->Gross_Benefits; 
$payslip->Total_Non_Tax_De_Mini = $data->Total_Non_Tax_De_Mini; 
$payslip->Basic_Pay_Monthly = $data->Basic_Pay_Monthly; 
$payslip->Basic_Pay_Semi = $data->Basic_Pay_Semi; 
$payslip->SSS_Premium = $data->SSS_Premium; 
$payslip->SSS_Employer = $data->SSS_Employer; 
$payslip->PhilHealth_Premium = $data->PhilHealth_Premium; 
$payslip->PhilHealth_Employer = $data->PhilHealth_Employer; 
$payslip->PagIbig_Premium = $data->PagIbig_Premium; 
$payslip->PagIbig_Employer = $data->PagIbig_Employer; 
$payslip->Total_Contribution = $data->Total_Contribution; 
$payslip->Thirteenth_Month_Pay = $data->Thirteenth_Month_Pay; 
$payslip->Excess_De_Minimis = $data->Excess_De_Minimis; 
$payslip->Total_13th_Other_Bene = $data->Total_13th_Other_Bene; 
$payslip->Non_Taxable_13th_Othe = $data->Non_Taxable_13th_Othe; 
$payslip->Taxable_13th_Other_Be = $data->Taxable_13th_Other_Be; 
$payslip->Total_Wage = $data->Total_Wage; 
$payslip->Gross_Compensation = $data->Gross_Compensation; 
$payslip->Total_Non_Tax_Compens = $data->Total_Non_Tax_Compens; 
$payslip->Total_Tax_Compensatio = $data->Total_Tax_Compensatio; 
$payslip->Income_Other_Mwe = $data->Income_Other_Mwe; 
$payslip->Net_Tax_Compensation = $data->Net_Tax_Compensation; 
$payslip->SSS_Loan = $data->SSS_Loan; 
$payslip->PagIbig_Loan = $data->PagIbig_Loan; 
$payslip->Withholding_Tax = $data->Withholding_Tax; 
$payslip->Net_Pay = $data->Net_Pay; 

// update the record 
if($payslip->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Payslip record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update Payslip record.")); 
} 
?>