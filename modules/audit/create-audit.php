<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate audit object 
include_once __DIR__.'/../../backend/models/audit.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$audit = new Audit($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Employee_ID) && 
 !empty($data->Module_Name) && 
 !empty($data->Action_Taken) && 
 !empty($data->Date) && 
 !empty($data->Time) && 
 !empty($data->Reference_ID)
){ 
 // set audit property values 
$audit->id = $data->id; 
$audit->Employee_ID = $data->Employee_ID; 
$audit->Module_Name = $data->Module_Name;
$audit->Action_Taken = $data->Action_Taken; 
$audit->Date = $data->Date; 
$audit->Time = $data->Time; 
$audit->Reference_ID = $data->Reference_ID; 

 // create the audit 
 if($audit->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Audit was created.")); 
 } 
 // if unable to create the audit, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create audit.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create audit. Data is incomplete.")); } 
?>
