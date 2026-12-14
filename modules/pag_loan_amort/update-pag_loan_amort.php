<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/pag_loan_amort.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare pag_loan_amort object 
$pag_loan_amort = new Pag_loan_amort($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$pag_loan_amort->id = $data->id; 

// set property values 
$pag_loan_amort->PagIbig_Loan_ID = $data->PagIbig_Loan_ID; 
$pag_loan_amort->Employee_ID = $data->Employee_ID; 
$pag_loan_amort->Payment_Month = $data->Payment_Month; 
$pag_loan_amort->Payment_Year = $data->Payment_Year; 
$pag_loan_amort->Amount_Due = $data->Amount_Due; 
$pag_loan_amort->Due_Date = $data->Due_Date; 
$pag_loan_amort->Status = $data->Status; 

// update the record 
if($pag_loan_amort->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "PagIbig Loan Amortization record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update PagIbig Loan Amortization record.")); 
} 
?>