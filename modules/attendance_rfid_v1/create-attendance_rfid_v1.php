<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate attendance_rfid_v1 object 
include_once __DIR__.'/../../backend/models/attendance_rfid_v1.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$attendance_rfid_v1 = new Attendance_rfid_v1($db); 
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
!empty($data->Log_In_Remarks) &&  
!empty($data->Log_Out_Remarks) &&  
!empty($data->Log_Out_Date_Temp) &&  
!empty($data->Log_Out_Time_Temp) &&  
!empty($data->Work_Hour) &&  
!empty($data->Status)
){ 
 // set attendance_rfid_v1 property values 
$attendance_rfid_v1->id = $data->id; 
$attendance_rfid_v1->Attendance_ID = $data->Attendance_ID;
$attendance_rfid_v1->Employee_ID = $data->Employee_ID; 
$attendance_rfid_v1->Log_In_Date = $data->Log_In_Date; 
$attendance_rfid_v1->Log_In_Time = $data->Log_In_Time; 
$attendance_rfid_v1->Log_Out_Date = $data->Log_Out_Date; 
$attendance_rfid_v1->Log_Out_Time = $data->Log_Out_Time; 
$attendance_rfid_v1->Log_In_Remarks = $data->Log_In_Remarks;  
$attendance_rfid_v1->Log_Out_Remarks = $data->Log_Out_Remarks; 
$attendance_rfid_v1->Log_Out_Date_Temp = $data->Log_Out_Date_Temp; 
$attendance_rfid_v1->Log_Out_Time_Temp = $data->Log_Out_Time_Temp; 
$attendance_rfid_v1->Work_Hour = $data->Work_Hour; 
$attendance_rfid_v1->Status = $data->Status; 
 // create the attendance_rfid_v1 
 if($attendance_rfid_v1->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Attendance pt was created.")); 
 } 
 // if unable to create the attendance_rfid_v1, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create attendance pt.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create attendance pt. Data is incomplete.")); } 
?>
