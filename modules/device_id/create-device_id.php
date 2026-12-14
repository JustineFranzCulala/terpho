<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate device_id object 
include_once __DIR__.'/../../backend/models/device_id.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$device_id = new Device_id($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Device_ID) && 
 !empty($data->Employee_ID)
){ 
 // set device_id property values 
 $device_id->id = $data->id; 
 $device_id->Device_ID = $data->Device_ID; 
 $device_id->Employee_ID = $data->Employee_ID; 
 // create the device_id 
 if($device_id->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Device ID was created.")); 
 } 
 // if unable to create the device_id, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create device ID.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create device ID. Data is incomplete.")); } 
?>
