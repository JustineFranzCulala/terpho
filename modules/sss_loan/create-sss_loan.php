<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate sss loan object 
include_once __DIR__.'/../../backend/models/sss_loan.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$sss_loan = new Sss_loan($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->SSS_Loan_ID) && 
 !empty($data->Employee_ID) && 
 !empty($data->Loan_App_No) && 
 !empty($data->Loan_Amount) && 
 !empty($data->Net_Proceeds) && 
 !empty($data->Date_From) && 
 !empty($data->Date_To) && 
 !empty($data->Monthly_Amortization) && 
 !empty($data->Status) 
){ 
 // set sss loan property values 
 $sss_loan->id = $data->id; 
 $sss_loan->SSS_Loan_ID = $data->SSS_Loan_ID; 
 $sss_loan->Employee_ID = $data->Employee_ID; 
 $sss_loan->Loan_App_No = $data->Loan_App_No; 
 $sss_loan->Loan_Amount = $data->Loan_Amount; 
 $sss_loan->Net_Proceeds = $data->Net_Proceeds; 
 $sss_loan->Date_From = $data->Date_From; 
 $sss_loan->Date_To = $data->Date_To; 
 $sss_loan->Monthly_Amortization = $data->Monthly_Amortization; 
 $sss_loan->Status = $data->Status; 

 // create the sss loan record 
 if($sss_loan->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "SSS loan record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create SSS loan record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create SSS loan record. Data is incomplete.")); 
} 
?>