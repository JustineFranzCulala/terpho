<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate schedule object 
include_once __DIR__.'/../../backend/models/schedule.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$schedule = new Schedule($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Schedule_ID) && 
 !empty($data->Employee_ID) && 
 !empty($data->Log_In_Day) && 
 !empty($data->Log_In_Day_ID) && 
 !empty($data->Time_In) && 
 !empty($data->Log_Out_Day) && 
 !empty($data->Time_Out) && 
 !empty($data->Max_Hours) 
){ 
 // set schedule property values 
 $schedule->id = $data->id; 
 $schedule->Schedule_ID = $data->Schedule_ID; 
 $schedule->Employee_ID = $data->Employee_ID; 
 $schedule->Log_In_Day = $data->Log_In_Day; 
 $schedule->Log_In_Day_ID = $data->Log_In_Day_ID; 
 $schedule->Time_In = $data->Time_In; 
 $schedule->Log_Out_Day = $data->Log_Out_Day; 
 $schedule->Time_Out = $data->Time_Out; 
 $schedule->Max_Hours = $data->Max_Hours; 

 // create the schedule record 
 if($schedule->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Schedule record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Schedule record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Schedule record. Data is incomplete.")); 
} 
?>