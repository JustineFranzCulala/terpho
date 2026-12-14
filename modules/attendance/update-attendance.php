<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare attendance object 
$attendance = new Attendance($db); 
// get id of attendance to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of attendance to be edited 
$attendance->id = $data->id; 
// set attendance property values 
$attendance->Attendance_ID = $data->Attendance_ID; 
$attendance->Employee_ID = $data->Employee_ID;
$attendance->Log_In_Date = $data->Log_In_Date; 
$attendance->Log_In_Time = $data->Log_In_Time; 
$attendance->Log_Out_Date = $data->Log_Out_Date; 
$attendance->Log_Out_Time = $data->Log_Out_Time; 
$attendance->No_Hours_Work = $data->No_Hours_Work; 
$attendance->No_Hours_OT = $data->No_Hours_OT; 
$attendance->No_Hours_Late = $data->No_Hours_Late; 
$attendance->No_Hours_UT = $data->No_Hours_UT; 
$attendance->Log_In_Remarks = $data->Log_In_Remarks; 
$attendance->Log_Out_Remarks = $data->Log_Out_Remarks; 
// update the attendance 
if($attendance->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Attendance was updated.")); 
} 
// if unable to update the attendance, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update attendance.")); 
} 
?> 
