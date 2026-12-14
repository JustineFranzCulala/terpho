<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate payslip object 
include_once __DIR__.'/../../backend/models/payslip.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$payslip = new Payslip($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
    !empty($data->id) && 
    !empty($data->Employee_ID) && 
    !empty($data->Payroll_ID) && 
    !empty($data->Monthly_Pay) && 
    !empty($data->Total_Late) && 
    !empty($data->Total_UT) && 
    !empty($data->Total_Absent) && 
    !empty($data->Total_Tardiness) && 
    !empty($data->Total_OT) && 
    !empty($data->Total_OT_Rest_Pay) && 
    !empty($data->Total_OT_Pay) && 
    !empty($data->Total_Holiday_Pay) && 
    !empty($data->Total_Add_Adjustment) && 
    !empty($data->Total_Less_Adjustment) && 
    !empty($data->Christmas_Bonus) && 
    !empty($data->Performance_Bonus) && 
    !empty($data->Rice_Subsidy) && 
    !empty($data->Clothing_Allowance) && 
    !empty($data->Laundry_Allowance) && 
    !empty($data->Medical_Allowance) && 
    !empty($data->Gross_Benefits) && 
    !empty($data->Total_Non_Tax_De_Mini) && 
    !empty($data->Basic_Pay_Monthly) && 
    !empty($data->Basic_Pay_Semi) && 
    !empty($data->SSS_Premium) && 
    !empty($data->SSS_Employer) && 
    !empty($data->PhilHealth_Premium) && 
    !empty($data->PhilHealth_Employer) && 
    !empty($data->PagIbig_Premium) && 
    !empty($data->PagIbig_Employer) && 
    !empty($data->Total_Contribution) && 
    !empty($data->Thirteenth_Month_Pay) && 
    !empty($data->Excess_De_Minimis) && 
    !empty($data->Total_13th_Other_Bene) && 
    !empty($data->Non_Taxable_13th_Othe) && 
    !empty($data->Taxable_13th_Other_Be) && 
    !empty($data->Total_Wage) && 
    !empty($data->Gross_Compensation) && 
    !empty($data->Total_Non_Tax_Compens) && 
    !empty($data->Total_Tax_Compensatio) && 
    !empty($data->Income_Other_Mwe) && 
    !empty($data->Net_Tax_Compensation) && 
    !empty($data->SSS_Loan) && 
    !empty($data->PagIbig_Loan) && 
    !empty($data->Withholding_Tax) && 
    !empty($data->Net_Pay)
){ 
    // set payslip property values 
    $payslip->id = $data->id; 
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
 // create the payslip record 
 if($payslip->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Payslip record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Payslip record.")); 
 } 
}

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Payslip record. Data is incomplete.")); 
} 
?>
