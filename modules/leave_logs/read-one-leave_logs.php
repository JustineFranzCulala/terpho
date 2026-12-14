<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_logs.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare leave_logs object 
$leave_logs = new Leave_logs($db); 

// set ID property of record to read 
$leave_logs->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of leave_logs to be edited 
$leave_logs->readOne();

if($leave_logs->LeaveReq_ID!=null){ 
 // create array 
 $leave_logs_arr = array( 
"id" => $leave_logs->id,
"LeaveReq_ID" => $leave_logs->LeaveReq_ID,
"Employee_ID" => $leave_logs->Employee_ID,
"Attendance_Date_In" => $leave_logs->Attendance_Date_In,
"Log_In_Date" => $leave_logs->Log_In_Date,
"Log_In_Time" => $leave_logs->Log_In_Time,
"Log_Out_Date" => $leave_logs->Log_Out_Date,
"Log_Out_Time" => $leave_logs->Log_Out_Time,
"Log_In_Remarks" => $leave_logs->Log_In_Remarks,
"Log_Out_Remarks" => $leave_logs->Log_Out_Remarks,
"Leave_Pay" => $leave_logs->Leave_Pay,
"Status" => $leave_logs->Status,
"Remarks" => $leave_logs->Remarks
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($leave_logs_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user leave_logs does not exist 
 echo json_encode(array("message" => "Leave logs does not exist.")); 
} 
?> 
