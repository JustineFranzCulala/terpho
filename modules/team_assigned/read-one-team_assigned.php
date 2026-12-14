<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/team-assigned.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare team assigned object 
$team_assigned = new Team_assigned($db); 

// set ID property of record to read 
$team_assigned->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$team_assigned->readOne(); 

if($team_assigned->Employee_ID!=null){ 
 // create array 
 $team_assigned_arr = array( 
 "id" => $team_assigned->id, 
 "Employee_ID" => $team_assigned->Employee_ID, 
 "Team_ID" => $team_assigned->Team_ID 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($team_assigned_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Team assigned record does not exist.")); 
} 
?>