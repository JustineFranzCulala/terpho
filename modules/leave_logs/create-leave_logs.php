<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate leave_logs object 
include_once __DIR__.'/../../backend/models/leave_logs.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$leave_logs = new Leave_logs($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->LeaveReq_ID) && 
 !empty($data->Employee_ID) && 
 !empty($data->Attendance_Date_In) && 
 !empty($data->Log_In_Date) && 
 !empty($data->Log_In_Time) && 
 !empty($data->Log_Out_Date) && 
 !empty($data->Log_Out_Time) && 
 !empty($data->Log_In_Remarks) && 
 !empty($data->Log_Out_Remarks) && 
 !empty($data->Leave_Pay) && 
 !empty($data->Status) && 
 !empty($data->Remarks)
){ 
 // set leave_logs property values 
$leave_logs->id = $data->id;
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
 // create the leave_logs 
 if($leave_logs->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Leave logs was created.")); 
 } 
 // if unable to create the leave_logs, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create leave logs.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create leave_logs. Data is incomplete.")); } 
?>
