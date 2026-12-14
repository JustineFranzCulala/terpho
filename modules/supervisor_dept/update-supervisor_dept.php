<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/supervisor_dept.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare supervisor dept object 
$supervisor_dept = new Supervisor_dept($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$supervisor_dept->id = $data->id; 

// set property values 
$supervisor_dept->Supervisor_ID = $data->Supervisor_ID; 
$supervisor_dept->Department_ID = $data->Department_ID; 

// update the record 
if($supervisor_dept->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Supervisor dept record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update supervisor dept record.")); 
} 
?>