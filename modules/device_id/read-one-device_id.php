<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/device_id.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare device_id object 
$device_id = new Device_id($db); 

// set ID property of record to read 
$device_id->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of device_id to be edited 
$device_id->readOne();

if($device_id->Device_ID!=null){ 
 // create array 
 $device_id_arr = array( 
"id" =>  $device_id->id,
"Device_ID" => $device_id->Device_ID,
"Employee_ID" => $device_id->Employee_ID
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($device_id_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user device_id does not exist 
 echo json_encode(array("message" => "Device ID does not exist.")); 
} 
?> 
