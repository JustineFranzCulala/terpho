<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/schedule.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare schedule object 
$schedule = new Schedule($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$schedule->id = $data->id; 

// set property values 
$schedule->Schedule_ID = $data->Schedule_ID; 
$schedule->Employee_ID = $data->Employee_ID; 
$schedule->Log_In_Day = $data->Log_In_Day; 
$schedule->Log_In_Day_ID = $data->Log_In_Day_ID; 
$schedule->Time_In = $data->Time_In; 
$schedule->Log_Out_Day = $data->Log_Out_Day; 
$schedule->Time_Out = $data->Time_Out; 
$schedule->Max_Hours = $data->Max_Hours; 

// update the record 
if($schedule->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Schedule record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update Schedule record.")); 
} 
?>