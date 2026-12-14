<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance_rfid_v1.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare attendance_rfid_v1 object 
$attendance_rfid_v1 = new Attendance_rfid_v1($db); 
// get id of attendance_rfid_v1 to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of attendance_rfid_v1 to be edited 
$attendance_rfid_v1->id = $data->id; 
// set attendance_rfid_v1 property values 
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
// update the attendance_rfid_v1 
if($attendance_rfid_v1->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Attendance RFID v1 was updated.")); 
} 
// if unable to update the attendance_rfid_v1, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update attendance RFID v1.")); 
} 
?> 
