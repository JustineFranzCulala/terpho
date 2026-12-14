<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate team assigned object 
include_once __DIR__.'/../../backend/models/team-assigned.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$team_assigned = new Team_assigned($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Employee_ID) && 
 !empty($data->Team_ID) 
){ 
 // set team assigned property values 
 $team_assigned->id = $data->id; 
 $team_assigned->Employee_ID = $data->Employee_ID; 
 $team_assigned->Team_ID = $data->Team_ID; 

 // create the team assigned record 
 if($team_assigned->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Team assigned record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create team assigned record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create team assigned record. Data is incomplete.")); 
} 
?>