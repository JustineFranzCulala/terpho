<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payroll_adjustment.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare payroll_adjustment object 
$payroll_adjustment = new Payroll_adjustment($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$payroll_adjustment->id = $data->id; 

// set property values 
$payroll_adjustment->Adjustment_ID = $data->Adjustment_ID; 
$payroll_adjustment->Employee_ID = $data->Employee_ID; 
$payroll_adjustment->Type_of_Adjustment = $data->Type_of_Adjustment; 
$payroll_adjustment->Adjustment_Descriptio = $data->Adjustment_Descriptio; 
$payroll_adjustment->Amount = $data->Amount; 
$payroll_adjustment->Remarks = $data->Remarks; 
$payroll_adjustment->Status = $data->Status; 

// update the record 
if($payroll_adjustment->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Payroll Adjustment record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update Payroll Adjustment record.")); 
} 
?>