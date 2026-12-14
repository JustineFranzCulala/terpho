<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_logs.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare leave_logs object 
$leave_logs = new Leave_logs($db); 
// get id of leave_logs to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of leave_logs to be edited 
$leave_logs->id = $data->id; 
// set leave_logs property values 
$leave_logs->LeaveReq_ID = $data->LeaveReq_ID;
$leave_logs->Employee_ID = $data->Employee_ID;
$leave_logs->Attendance_Date_In = $data->Attendance_Date_In;
$leave_logs->Log_In_Date = $data->Log_In_Date;
$leave_logs->Log_In_Time = $data->Log_In_Time;
$leave_logs->Log_Out_Date = $data->Log_Out_Date;
$leave_logs->Log_Out_Time = $data->Log_Out_Time;
$leave_logs->Log_In_Remarks = $data->Log_In_Remarks;
$leave_logs->Log_Out_Remarks = $data->Log_Out_Remarks;
$leave_logs->Leave_Pay = $data->Leave_Pay;
$leave_logs->Status = $data->Status;
$leave_logs->Remarks = $data->Remarks; 
// update the leave_logs 
if($leave_logs->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Leave logs was updated.")); 
} 
// if unable to update the leave_logs, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update leave logs.")); 
} 
?> 
