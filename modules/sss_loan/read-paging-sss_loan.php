<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/sss_loan.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and sss loan object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$sss_loan = new Sss_loan($db); 

// query records 
$stmt = $sss_loan->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $sss_loan_arr=array(); 
 $sss_loan_arr["records"]=array(); 
 $sss_loan_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $sss_loan_item=array( 
 "id" => $id, 
 "SSS_Loan_ID" => $SSS_Loan_ID, 
 "Employee_ID" => $Employee_ID, 
 "Loan_App_No" => $Loan_App_No, 
 "Loan_Amount" => $Loan_Amount, 
 "Net_Proceeds" => $Net_Proceeds, 
 "Date_From" => $Date_From, 
 "Date_To" => $Date_To, 
 "Monthly_Amortization" => $Monthly_Amortization, 
 "Status" => $Status 
 ); 

 array_push($sss_loan_arr["records"], $sss_loan_item); 
 } 

 // include paging 
 $total_rows=$sss_loan->count(); 
 $page_url="{$home_url}sss_loan/read-paging-sss_loan.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $sss_loan_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($sss_loan_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No SSS loan records found.")); 
} 
?>