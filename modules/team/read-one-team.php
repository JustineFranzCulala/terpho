<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/team.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare team object 
$team = new Team($db); 

// set ID property of record to read 
$team->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$team->readOne(); 

if($team->Team_ID!=null){ 
 // create array 
 $team_arr = array( 
 "id" => $team->id, 
 "Team_ID" => $team->Team_ID, 
 "Team_Name" => $team->Team_Name, 
 "Description" => $team->Description 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($team_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Team record does not exist.")); 
} 
?>