<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/log_duration.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare log_duration object 
$log_duration = new Log_duration($db); 
// get id of log_duration to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of log_duration to be edited 
$log_duration->id = $data->id; 
// set log_duration property values 
$log_duration->Employee_ID = $data->Employee_ID; 
$log_duration->Log_In_Date = $data->Log_In_Date; 
$log_duration->Log_In_Time = $data->Log_In_Time; 
// update the log_duration 
if($log_duration->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Log duration was updated.")); 
} 
// if unable to update the log_duration, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update log duration.")); 
} 
?> 
