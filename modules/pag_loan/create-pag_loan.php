<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate pag_loan object 
include_once __DIR__.'/../../backend/models/pag_loan.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$pag_loan = new Pag_loan($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
!empty($data->id) && 
!empty($data->PagIbig_Loan_ID) && 
!empty($data->Employee_ID) && 
!empty($data->Loan_App_No) &&
!empty($data->Loan_Amount) &&
!empty($data->Loan_Value) &&
!empty($data->Date_From) &&
!empty($data->Date_To) &&
!empty($data->Monthly_Amortization) &&
!empty($data->Status)

){ 
 // set pag_loan property values 
 $pag_loan->id = $data->id; 
 $pag_loan->PagIbig_Loan_ID = $data->PagIbig_Loan_ID; 
 $pag_loan->Employee_ID = $data->Employee_ID; 
 $pag_loan->Loan_App_No = $data->Loan_App_No; 
 $pag_loan->Loan_Amount = $data->Loan_Amount; 
 $pag_loan->Loan_Value = $data->Loan_Value; 
 $pag_loan->Date_From = $data->Date_From; 
 $pag_loan->Date_To = $data->Date_To; 
 $pag_loan->Monthly_Amortization = $data->Monthly_Amortization; 
 $pag_loan->Status = $data->Status; 

 // create the pag_loan record 
 if($pag_loan->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "PagIbig Loan record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create PagIbig Loan record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create PagIbig Loan record. Data is incomplete.")); 
} 
?>