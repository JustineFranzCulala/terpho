<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/audit.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare audit object 
$audit = new Audit($db); 
// get id of audit to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of audit to be edited 
$audit->id = $data->id; 
// set audit property values 
$audit->Employee_ID = $data->Employee_ID; 
$audit->Module_Name = $data->Module_Name;
$audit->Action_Taken = $data->Action_Taken; 
$audit->Date = $data->Date; 
$audit->Time = $data->Time; 
$audit->Reference_ID = $data->Reference_ID; 
// update the audit 
if($audit->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Audit was updated.")); 
} 
// if unable to update the audit, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update audit.")); 
} 
?> 
