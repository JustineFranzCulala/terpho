<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/schedule_plot.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare schedule_plot object 
$schedule_plot = new Schedule_plot($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$schedule_plot->id = $data->id; 

// set property values 
$schedule_plot->Attendance_Date_In = $data->Attendance_Date_In; 
$schedule_plot->Employee_ID = $data->Employee_ID; 
$schedule_plot->Log_In_Day = $data->Log_In_Day; 
$schedule_plot->Time_In = $data->Time_In; 
$schedule_plot->Log_Out_Day = $data->Log_Out_Day; 
$schedule_plot->Time_Out = $data->Time_Out; 
$schedule_plot->Max_Hours = $data->Max_Hours; 
$schedule_plot->User_ID = $data->User_ID; 

// update the record 
if($schedule_plot->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Schedule plot record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update Schedule plot record.")); 
} 
?>
