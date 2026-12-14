<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/pag_loan_amort.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and pag_loan_amort object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$pag_loan_amort = new Pag_loan_amort($db); 

// query records 
$stmt = $pag_loan_amort->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $pag_loan_amort_arr=array(); 
 $pag_loan_amort_arr["records"]=array(); 
 $pag_loan_amort_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $pag_loan_amort_item=array( 
 "id" => $id, 
 "PagIbig_Loan_ID" => $PagIbig_Loan_ID, 
 "Employee_ID" => $Employee_ID, 
 "Payment_Month" => $Payment_Month, 
 "Payment_Year" => $Payment_Year, 
 "Amount_Due" => $Amount_Due, 
 "Due_Date" => $Due_Date, 
 "Status" => $Status 
 ); 

 array_push($pag_loan_amort_arr["records"], $pag_loan_amort_item); 
 } 

 // include paging 
 $total_rows=$pag_loan_amort->count(); 
 $page_url="{$home_url}pag_loan_amort/read-paging-pag_loan_amort.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $pag_loan_amort_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($pag_loan_amort_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No PagIbig Loan Amortization records found.")); 
} 
?>