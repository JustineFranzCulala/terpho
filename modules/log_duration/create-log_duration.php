<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate log_duration object 
include_once __DIR__.'/../../backend/models/log_duration.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$log_duration = new Log_duration($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Employee_ID) && 
 !empty($data->Log_In_Date) && 
 !empty($data->Log_In_Time)
){ 
 // set log_duration property values 
 $log_duration->id = $data->id; 
 $log_duration->Employee_ID = $data->Employee_ID; 
 $log_duration->Log_In_Date = $data->Log_In_Date; 
 $log_duration->Log_In_Time = $data->Log_In_Time; 
 // create the log_duration 
 if($log_duration->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Log duration was created.")); 
 } 
 // if unable to create the log_duration, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create log duration.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create log_duration. Data is incomplete.")); } 
?>
