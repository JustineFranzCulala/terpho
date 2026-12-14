<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/schedule_daily_payroll.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare schedule_daily_payroll object 
$schedule_daily_payroll = new Schedule_daily_payroll($db); 

// set ID property of record to read 
$schedule_daily_payroll->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$schedule_daily_payroll->readOne(); 

if($schedule_daily_payroll->Employee_ID!=null){ 
 // create array 
 $schedule_daily_payroll_arr = array( 
 "id" => $schedule_daily_payroll->id, 
 "Attendance_Date_In" => $schedule_daily_payroll->Attendance_Date_In, 
 "Employee_ID" => $schedule_daily_payroll->Employee_ID, 
 "Log_In_Day" => $schedule_daily_payroll->Log_In_Day, 
 "Time_In" => $schedule_daily_payroll->Time_In, 
 "Log_Out_Day" => $schedule_daily_payroll->Log_Out_Day, 
 "Time_Out" => $schedule_daily_payroll->Time_Out, 
 "Max_Hours" => $schedule_daily_payroll->Max_Hours, 
 "User_ID" => $schedule_daily_payroll->User_ID 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($schedule_daily_payroll_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Schedule daily payroll record does not exist.")); 
} 
?>