<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payroll_bonuses.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare payroll_bonuses object 
$payroll_bonuses = new Payroll_bonuses($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$payroll_bonuses->id = $data->id; 

// set property values 
$payroll_bonuses->Bonus_ID = $data->Bonus_ID; 
$payroll_bonuses->Employee_ID = $data->Employee_ID; 
$payroll_bonuses->Type_of_Bonus = $data->Type_of_Bonus; 
$payroll_bonuses->Bonus_Description = $data->Bonus_Description; 
$payroll_bonuses->Amount = $data->Amount; 
$payroll_bonuses->Remarks = $data->Remarks; 
$payroll_bonuses->Status = $data->Status; 

// update the record 
if($payroll_bonuses->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Payroll Bonus record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update Payroll Bonus record.")); 
} 
?>