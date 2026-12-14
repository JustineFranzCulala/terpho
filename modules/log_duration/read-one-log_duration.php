<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/log_duration.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare log_duration object 
$log_duration = new Log_duration($db); 

// set ID property of record to read 
$log_duration->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of log_duration to be edited 
$log_duration->readOne();

if($log_duration->Employee_ID!=null){ 
 // create array 
 $log_duration_arr = array( 
"id" => $id, 
 "Employee_ID" => $Employee_ID, 
 "Log_In_Date" => $Log_In_Date, 
 "Log_In_Time" => $Log_In_Time
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($log_duration_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user log_duration does not exist 
 echo json_encode(array("message" => "Log duration does not exist.")); 
} 
?> 
