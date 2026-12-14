<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/supervisor.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare supervisor object 
$supervisor = new Supervisor($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$supervisor->id = $data->id; 

// set property values 
$supervisor->Supervisor_ID = $data->Supervisor_ID; 
$supervisor->Employee_ID = $data->Employee_ID; 

// update the record 
if($supervisor->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Supervisor record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update supervisor record.")); 
} 
?>