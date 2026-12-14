<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/supervisor.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare supervisor object 
$supervisor = new Supervisor($db); 

// set ID property of record to read 
$supervisor->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$supervisor->readOne(); 

if($supervisor->Supervisor_ID!=null){ 
 // create array 
 $supervisor_arr = array( 
 "id" => $supervisor->id, 
 "Supervisor_ID" => $supervisor->Supervisor_ID, 
 "Employee_ID" => $supervisor->Employee_ID 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($supervisor_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Supervisor record does not exist.")); 
} 
?>