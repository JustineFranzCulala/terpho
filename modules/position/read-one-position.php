<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/position.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare position object 
$position = new Position($db); 

// set ID property of record to read 
$position->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$position->readOne(); 

if($position->Position_Name!=null){ 
 // create array 
 $position_arr = array( 
 "id" => $position->id, 
 "Position_ID" => $position->Position_ID, 
 "Position_Name" => $position->Position_Name, 
 "Position_Description" => $position->Position_Description, 
 "Department_ID" => $position->Department_ID, 
 "Position_Classification" => $position->Position_Classification 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($position_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Position record does not exist.")); 
} 
?>