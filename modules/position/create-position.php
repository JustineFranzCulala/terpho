<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate position object 
include_once __DIR__.'/../../backend/models/position.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$position = new Position($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Position_ID) && 
 !empty($data->Position_Name) && 
 !empty($data->Position_Description) && 
 !empty($data->Department_ID) && 
 !empty($data->Position_Classification) 
){ 
 // set position property values 
 $position->id = $data->id; 
 $position->Position_ID = $data->Position_ID; 
 $position->Position_Name = $data->Position_Name; 
 $position->Position_Description = $data->Position_Description; 
 $position->Department_ID = $data->Department_ID; 
 $position->Position_Classification = $data->Position_Classification; 

 // create the position record 
 if($position->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Position record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Position record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Position record. Data is incomplete.")); 
} 
?>