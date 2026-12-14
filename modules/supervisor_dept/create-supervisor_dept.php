<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate supervisor dept object 
include_once __DIR__.'/../../backend/models/supervisor_dept.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$supervisor_dept = new Supervisor_dept($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Supervisor_ID) && 
 !empty($data->Department_ID) 
){ 
 // set supervisor dept property values 
 $supervisor_dept->id = $data->id; 
 $supervisor_dept->Supervisor_ID = $data->Supervisor_ID; 
 $supervisor_dept->Department_ID = $data->Department_ID; 

 // create the supervisor dept record 
 if($supervisor_dept->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Supervisor dept record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create supervisor dept record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create supervisor dept record. Data is incomplete.")); 
} 
?>