<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate schedule_plot object 
include_once __DIR__.'/../../backend/models/schedule_plot.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$schedule_plot = new Schedule_plot($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Attendance_Date_In) && 
 !empty($data->Employee_ID) && 
 !empty($data->Log_In_Day) && 
 !empty($data->Time_In) && 
 !empty($data->Log_Out_Day) && 
 !empty($data->Time_Out) && 
 !empty($data->Max_Hours) && 
 !empty($data->User_ID) 
){ 
 // set schedule_plot property values 
 $schedule_plot->id = $data->id; 
 $schedule_plot->Attendance_Date_In = $data->Attendance_Date_In; 
 $schedule_plot->Employee_ID = $data->Employee_ID; 
 $schedule_plot->Log_In_Day = $data->Log_In_Day; 
 $schedule_plot->Time_In = $data->Time_In; 
 $schedule_plot->Log_Out_Day = $data->Log_Out_Day; 
 $schedule_plot->Time_Out = $data->Time_Out; 
 $schedule_plot->Max_Hours = $data->Max_Hours; 
 $schedule_plot->User_ID = $data->User_ID; 

 // create the schedule_plot record 
 if($schedule_plot->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Schedule plot record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Schedule plot record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Schedule plot record. Data is incomplete.")); 
} 
?>