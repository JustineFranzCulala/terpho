<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payslip.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and payslip object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$payslip = new Payslip($db); 

// query records 
$stmt = $payslip->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $payslip_arr=array(); 
 $payslip_arr["records"]=array(); 
 $payslip_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $payslip_item=array( 
 "id" => $id, 
 "Employee_ID" => $Employee_ID, 
 "Payroll_ID" => $Payroll_ID, 
 "Monthly_Pay" => $Monthly_Pay, 
 "Total_Late" => $Total_Late, 
 "Total_UT" => $Total_UT, 
 "Total_Absent" => $Total_Absent, 
 "Total_Tardiness" => $Total_Tardiness, 
 "Total_OT" => $Total_OT, 
 "Total_OT_Rest_Pay" => $Total_OT_Rest_Pay, 
 "Total_OT_Pay" => $Total_OT_Pay, 
 "Total_Holiday_Pay" => $Total_Holiday_Pay, 
 "Total_Add_Adjustment" => $Total_Add_Adjustment, 
 "Total_Less_Adjustment" => $Total_Less_Adjustment, 
 "Christmas_Bonus" => $Christmas_Bonus, 
 "Performance_Bonus" => $Performance_Bonus, 
 "Rice_Subsidy" => $Rice_Subsidy, 
 "Clothing_Allowance" => $Clothing_Allowance, 
 "Laundry_Allowance" => $Laundry_Allowance, 
 "Medical_Allowance" => $Medical_Allowance, 
 "Gross_Benefits" => $Gross_Benefits, 
 "Total_Non_Tax_De_Mini" => $Total_Non_Tax_De_Mini, 
 "Basic_Pay_Monthly" => $Basic_Pay_Monthly, 
 "Basic_Pay_Semi" => $Basic_Pay_Semi, 
 "SSS_Premium" => $SSS_Premium, 
 "SSS_Employer" => $SSS_Employer, 
 "PhilHealth_Premium" => $PhilHealth_Premium, 
 "PhilHealth_Employer" => $PhilHealth_Employer, 
 "PagIbig_Premium" => $PagIbig_Premium, 
 "PagIbig_Employer" => $PagIbig_Employer, 
 "Total_Contribution" => $Total_Contribution, 
 "Thirteenth_Month_Pay" => $Thirteenth_Month_Pay, 
 "Excess_De_Minimis" => $Excess_De_Minimis, 
 "Total_13th_Other_Bene" => $Total_13th_Other_Bene, 
 "Non_Taxable_13th_Othe" => $Non_Taxable_13th_Othe, 
 "Taxable_13th_Other_Be" => $Taxable_13th_Other_Be, 
 "Total_Wage" => $Total_Wage, 
 "Gross_Compensation" => $Gross_Compensation, 
 "Total_Non_Tax_Compens" => $Total_Non_Tax_Compens, 
 "Total_Tax_Compensatio" => $Total_Tax_Compensatio, 
 "Income_Other_Mwe" => $Income_Other_Mwe, 
 "Net_Tax_Compensation" => $Net_Tax_Compensation, 
 "SSS_Loan" => $SSS_Loan, 
 "PagIbig_Loan" => $PagIbig_Loan, 
 "Withholding_Tax" => $Withholding_Tax, 
 "Net_Pay" => $Net_Pay 
 ); 

 array_push($payslip_arr["records"], $payslip_item); 
 } 

 // include paging 
 $total_rows=$payslip->count(); 
 $page_url="{$home_url}payslip/read-paging-payslip.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $payslip_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($payslip_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Payslip records found.")); 
} 
?>