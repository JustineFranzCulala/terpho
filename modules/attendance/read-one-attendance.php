<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare attendance object 
$attendance = new Attendance($db); 

// set ID property of record to read 
$attendance->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of attendance to be edited 
$attendance->readOne();

if($attendance->Attendance_ID!=null){ 
 // create array 
 $attendance_arr = array( 
"id" =>  $attendance->id,
"Attendance_ID" => $attendance->Attendance_ID,
"Employee_ID" => $attendance->Employee_ID,
"Log_In_Date" => $attendance->Log_In_Date,
"Log_In_Time" => $attendance->Log_In_Time,
"Log_Out_Date" => $attendance->Log_Out_Date,
"Log_Out_Time" => $attendance->Log_Out_Time,
"No_Hours_Work" => $attendance->No_Hours_Work,
"No_Hours_OT" => $attendance->No_Hours_OT,
"No_Hours_Late" => $attendance->No_Hours_Late,
"No_Hours_UT" => $attendance->No_Hours_UT,
"Log_In_Remarks" => $attendance->Log_In_Remarks,
"Log_Out_Remarks" => $attendance->Log_Out_Remarks
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($attendance_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user attendance does not exist 
 echo json_encode(array("message" => "Attendance does not exist.")); 
} 
?> 
