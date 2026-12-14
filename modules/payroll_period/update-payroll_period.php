<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payroll_period.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare payroll_period object 
$payroll_period = new Payroll_period($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$payroll_period->id = $data->id; 

// set property values 
$payroll_period->Payroll_ID = $data->Payroll_ID; 
$payroll_period->Payroll_Month = $data->Payroll_Month; 
$payroll_period->Payroll_Year = $data->Payroll_Year; 
$payroll_period->Cut_Off_Period = $data->Cut_Off_Period; 
$payroll_period->Credit_Date = $data->Credit_Date; 
$payroll_period->Date_From = $data->Date_From; 
$payroll_period->Date_To = $data->Date_To; 
$payroll_period->Status = $data->Status; 

// update the record 
if($payroll_period->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Payroll Period record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update Payroll Period record.")); 
} 
?>