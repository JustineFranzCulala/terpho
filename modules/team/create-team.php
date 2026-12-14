<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate team object 
include_once __DIR__.'/../../backend/models/team.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$team = new Team($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Team_ID) && 
 !empty($data->Team_Name) && 
 !empty($data->Description) 
){ 
 // set team property values 
 $team->id = $data->id; 
 $team->Team_ID = $data->Team_ID; 
 $team->Team_Name = $data->Team_Name; 
 $team->Description = $data->Description; 

 // create the team record 
 if($team->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Team record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create team record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create team record. Data is incomplete.")); 
} 
?>