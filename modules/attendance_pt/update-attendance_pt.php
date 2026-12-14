<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance_pt.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare attendance_pt object 
$attendance_pt = new Attendance_pt($db); 
// get id of attendance_pt to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of attendance_pt to be edited 
$attendance_pt->id = $data->id; 
// set attendance_pt property values 
$attendance_pt->Attendance_ID = $data->Attendance_ID; 
$attendance_pt->Employee_ID = $data->Employee_ID;
$attendance_pt->Log_In_Date = $data->Log_In_Date; 
$attendance_pt->Log_In_Time = $data->Log_In_Time; 
$attendance_pt->Log_Out_Date = $data->Log_Out_Date; 
$attendance_pt->Log_Out_Time = $data->Log_Out_Time; 
$attendance_pt->Log_In_Remarks = $data->Log_In_Remarks; 
$attendance_pt->Log_Out_Remarks = $data->Log_Out_Remarks; 
// update the attendance_pt 
if($attendance_pt->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Attendance pt was updated.")); 
} 
// if unable to update the attendance_pt, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update attendance pt.")); 
} 
?> 
