<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_break.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_break object 
$emp_break = new Emp_break($db); 
// get id of emp_break to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of emp_break to be edited 
$emp_break->id = $data->id; 
// set emp_break property values 
$emp_break->Employee_ID = $data->Employee_ID; 
$emp_break->Attendance_Date_In = $data->Attendance_Date_In; 
$emp_break->Break_Date_Out = $data->Break_Date_Out; 
$emp_break->Break_Out_Time = $data->Break_Out_Time; 
$emp_break->Break_Date_In = $data->Break_Date_In; 
$emp_break->Break_In_Time = $data->Break_In_Time; 
$emp_break->Total_Hours = $data->Total_Hours; 
$emp_break->Remarks = $data->Remarks; 
// update the emp_break 
if($emp_break->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp break was updated.")); 
} 
// if unable to update the emp_break, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update emp break.")); 
} 
?> 
