<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate schedule_daily_payroll object 
include_once __DIR__.'/../../backend/models/schedule_daily_payroll.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$schedule_daily_payroll = new Schedule_daily_payroll($db); 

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
 // set schedule_daily_payroll property values 
 $schedule_daily_payroll->id = $data->id; 
 $schedule_daily_payroll->Attendance_Date_In = $data->Attendance_Date_In; 
 $schedule_daily_payroll->Employee_ID = $data->Employee_ID; 
 $schedule_daily_payroll->Log_In_Day = $data->Log_In_Day; 
 $schedule_daily_payroll->Time_In = $data->Time_In; 
 $schedule_daily_payroll->Log_Out_Day = $data->Log_Out_Day; 
 $schedule_daily_payroll->Time_Out = $data->Time_Out; 
 $schedule_daily_payroll->Max_Hours = $data->Max_Hours; 
 $schedule_daily_payroll->User_ID = $data->User_ID; 

 // create the schedule_daily_payroll record 
 if($schedule_daily_payroll->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Schedule daily payroll record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Schedule daily payroll record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Schedule daily payroll record. Data is incomplete.")); 
} 
?>