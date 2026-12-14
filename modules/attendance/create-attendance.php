<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate attendance object 
include_once __DIR__.'/../../backend/models/attendance.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$attendance = new Attendance($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
!empty($data->id) && 
!empty($data->Attendance_ID) &&
!empty($data->Employee_ID) && 
!empty($data->Log_In_Date) && 
!empty($data->Log_In_Time) && 
!empty($data->Log_Out_Date) && 
!empty($data->Log_Out_Time) && 
!empty($data->No_Hours_Work) && 
!empty($data->No_Hours_OT) && 
!empty($data->No_Hours_Late) && 
!empty($data->No_Hours_UT) && 
!empty($data->Log_In_Remarks) &&  
!empty($data->Log_Out_Remarks)
){ 
 // set attendance property values 
 $attendance->id = $data->id; 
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
 // create the attendance 
 if($attendance->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Attendance was created.")); 
 } 
 // if unable to create the attendance, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create attendance.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create attendance. Data is incomplete.")); } 
?>
