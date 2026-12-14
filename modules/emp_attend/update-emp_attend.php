<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_attend.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_attend object 
$emp_attend = new Emp_attend($db); 
// get id of emp_attend to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of emp_attend to be edited 
$emp_attend->Employee_ID = $data->Employee_ID; 
// set emp_attend property values 
$emp_attend->Log_In_Day = $data->Log_In_Day; 
$emp_attend->Log_In_Date = $data->Log_In_Date; 
$emp_attend->Log_In_Time = $data->Log_In_Time; 
$emp_attend->Log_Out_Date = $data->Log_Out_Date; 
$emp_attend->Log_Out_Time = $data->Log_Out_Time; 
$emp_attend->No_Hours_Late = $data->No_Hours_Late; 
$emp_attend->No_Hours_UT = $data->No_Hours_UT; 
$emp_attend->No_Hours_Work = $data->No_Hours_Work; 
$emp_attend->Log_Status = $data->Log_Status; 
$emp_attend->Work_Hour = $data->Work_Hour; 
$emp_attend->Work_Hour_Remarks = $data->Work_Hour_Remarks; 
$emp_attend->In_Remarks = $data->In_Remarks; 
$emp_attend->Out_Remarks = $data->Out_Remarks; 
// update the emp_attend 
if($emp_attend->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp attend was updated.")); 
} 
// if unable to update the emp_attend, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update emp attend.")); 
} 
?> 
