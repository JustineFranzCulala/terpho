<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate pag_loan_amort object 
include_once __DIR__.'/../../backend/models/pag_loan_amort.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$pag_loan_amort = new Pag_loan_amort($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
!empty($data->id) && 
!empty($data->PagIbig_Loan_ID) && 
!empty($data->Employee_ID) && 
!empty($data->Amount_Due) &&
!empty($data->Payment_Month) &&
!empty($data->Payment_Year) &&
!empty($data->Due_Date) &&
!empty($data->Status)
){ 
 // set pag_loan_amort property values 
 $pag_loan_amort->id = $data->id; 
 $pag_loan_amort->PagIbig_Loan_ID = $data->PagIbig_Loan_ID; 
 $pag_loan_amort->Employee_ID = $data->Employee_ID; 
 $pag_loan_amort->Payment_Month = $data->Payment_Month; 
 $pag_loan_amort->Payment_Year = $data->Payment_Year; 
 $pag_loan_amort->Amount_Due = $data->Amount_Due; 
 $pag_loan_amort->Due_Date = $data->Due_Date; 
 $pag_loan_amort->Status = $data->Status; 

 // create the pag_loan_amort record 
 if($pag_loan_amort->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "PagIbig Loan Amortization record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create PagIbig Loan Amortization record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create PagIbig Loan Amortization record. Data is incomplete.")); 
} 
?>