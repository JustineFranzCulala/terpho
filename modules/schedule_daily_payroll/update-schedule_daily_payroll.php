<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/schedule_daily_payroll.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare schedule_daily_payroll object 
$schedule_daily_payroll = new Schedule_daily_payroll($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$schedule_daily_payroll->id = $data->id; 

// set property values 
$schedule_daily_payroll->Attendance_Date_In = $data->Attendance_Date_In; 
$schedule_daily_payroll->Employee_ID = $data->Employee_ID; 
$schedule_daily_payroll->Log_In_Day = $data->Log_In_Day; 
$schedule_daily_payroll->Time_In = $data->Time_In; 
$schedule_daily_payroll->Log_Out_Day = $data->Log_Out_Day; 
$schedule_daily_payroll->Time_Out = $data->Time_Out; 
$schedule_daily_payroll->Max_Hours = $data->Max_Hours; 
$schedule_daily_payroll->User_ID = $data->User_ID; 

// update the record 
if($schedule_daily_payroll->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Schedule daily payroll record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update Schedule daily payroll record.")); 
} 
?>