<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/schedule_daily.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare schedule_daily object 
$schedule_daily = new Schedule_daily($db); 

// set ID property of record to read 
$schedule_daily->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$schedule_daily->readOne(); 

if($schedule_daily->Employee_ID!=null){ 
 // create array 
 $schedule_daily_arr = array( 
 "id" => $schedule_daily->id, 
 "Attendance_Date_In" => $schedule_daily->Attendance_Date_In, 
 "Employee_ID" => $schedule_daily->Employee_ID, 
 "Log_In_Day" => $schedule_daily->Log_In_Day, 
 "Time_In" => $schedule_daily->Time_In, 
 "Log_Out_Day" => $schedule_daily->Log_Out_Day, 
 "Time_Out" => $schedule_daily->Time_Out, 
 "Max_Hours" => $schedule_daily->Max_Hours, 
 "User_ID" => $schedule_daily->User_ID 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($schedule_daily_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Schedule daily record does not exist.")); 
} 
?>