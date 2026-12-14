<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate emp_break object 
include_once __DIR__.'/../../backend/models/emp_break.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$emp_break = new Emp_break($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Employee_ID) && 
 !empty($data->Attendance_Date_In) && 
 !empty($data->Break_Date_Out) && 
 !empty($data->Break_Out_Time) && 
 !empty($data->Break_Date_In) && 
 !empty($data->Break_In_Time) && 
 !empty($data->Total_Hours) && 
 !empty($data->Remarks)
){ 
 // set emp_break property values 
 $emp_break->id = $data->id; 
 $emp_break->Employee_ID = $data->Employee_ID; 
 $emp_break->Attendance_Date_In = $data->Attendance_Date_In; 
 $emp_break->Break_Date_Out = $data->Break_Date_Out; 
 $emp_break->Break_Out_Time = $data->Break_Out_Time; 
 $emp_break->Break_Date_In = $data->Break_Date_In; 
 $emp_break->Break_In_Time = $data->Break_In_Time; 
 $emp_break->Total_Hours = $data->Total_Hours; 
 $emp_break->Remarks = $data->Remarks; 
 // create the emp_break 
 if($emp_break->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Emp break was created.")); 
 } 
 // if unable to create the emp_break, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp break.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp break. Data is incomplete.")); } 
?>
