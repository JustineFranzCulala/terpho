<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/position.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare position object 
$position = new Position($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$position->id = $data->id; 

// set property values 
$position->Position_ID = $data->Position_ID; 
$position->Position_Name = $data->Position_Name; 
$position->Position_Description = $data->Position_Description; 
$position->Department_ID = $data->Department_ID; 
$position->Position_Classification = $data->Position_Classification; 

// update the record 
if($position->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Position record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update Position record.")); 
} 
?>