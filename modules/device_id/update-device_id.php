<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/device_id.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare device_id object 
$device_id = new Device_id($db); 
// get id of device_id to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of device_id to be edited 
$device_id->id = $data->id; 
// set device_id property values 
$device_id->Device_ID = $data->Device_ID; 
$device_id->Employee_ID = $data->Employee_ID; 
// update the device_id 
if($device_id->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Device ID was updated.")); 
} 
// if unable to update the device_id, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update device ID.")); 
} 
?> 
