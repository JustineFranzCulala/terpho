<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/supervisor_dept.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare supervisor dept object 
$supervisor_dept = new Supervisor_dept($db); 

// set ID property of record to read 
$supervisor_dept->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$supervisor_dept->readOne(); 

if($supervisor_dept->Supervisor_ID!=null){ 
 // create array 
 $supervisor_dept_arr = array( 
 "id" => $supervisor_dept->id, 
 "Supervisor_ID" => $supervisor_dept->Supervisor_ID, 
 "Department_ID" => $supervisor_dept->Department_ID 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($supervisor_dept_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Supervisor dept record does not exist.")); 
} 
?>