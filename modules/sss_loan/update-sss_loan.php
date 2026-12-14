<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/sss_loan.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare sss loan object 
$sss_loan = new Sss_loan($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$sss_loan->id = $data->id; 

// set property values 
$sss_loan->SSS_Loan_ID = $data->SSS_Loan_ID; 
$sss_loan->Employee_ID = $data->Employee_ID; 
$sss_loan->Loan_App_No = $data->Loan_App_No; 
$sss_loan->Loan_Amount = $data->Loan_Amount; 
$sss_loan->Net_Proceeds = $data->Net_Proceeds; 
$sss_loan->Date_From = $data->Date_From; 
$sss_loan->Date_To = $data->Date_To; 
$sss_loan->Monthly_Amortization = $data->Monthly_Amortization; 
$sss_loan->Status = $data->Status; 

// update the record 
if($sss_loan->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "SSS loan record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update SSS loan record.")); 
} 
?>