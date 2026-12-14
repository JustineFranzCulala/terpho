<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/schedule.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare schedule object 
$schedule = new Schedule($db); 

// set ID property of record to read 
$schedule->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$schedule->readOne(); 

if($schedule->Employee_ID!=null){ 
 // create array 
 $schedule_arr = array( 
 "id" => $schedule->id, 
 "Schedule_ID" => $schedule->Schedule_ID, 
 "Employee_ID" => $schedule->Employee_ID, 
 "Log_In_Day" => $schedule->Log_In_Day, 
 "Log_In_Day_ID" => $schedule->Log_In_Day_ID, 
 "Time_In" => $schedule->Time_In, 
 "Log_Out_Day" => $schedule->Log_Out_Day, 
 "Time_Out" => $schedule->Time_Out, 
 "Max_Hours" => $schedule->Max_Hours 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($schedule_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Schedule record does not exist.")); 
} 
?>