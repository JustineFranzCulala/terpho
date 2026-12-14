<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate emp_attend object 
include_once __DIR__.'/../../backend/models/emp_attend.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$emp_attend = new Emp_attend($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->Employee_ID) && 
 !empty($data->Log_In_Day) && 
 !empty($data->Log_In_Date) && 
 !empty($data->Log_In_Time) && 
 !empty($data->Log_Out_Date) && 
 !empty($data->Log_Out_Time) && 
 !empty($data->No_Hours_Late) && 
 !empty($data->No_Hours_UT) && 
 !empty($data->No_Hours_Work) && 
 !empty($data->Log_Status) && 
 !empty($data->Work_Hour) && 
 !empty($data->Work_Hour_Remarks) && 
 !empty($data->In_Remarks) && 
 !empty($data->Out_Remarks)
){ 
 // set emp_attend property values 
$emp_attend->Employee_ID = $data->Employee_ID; 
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

 // create the emp_attend 
 if($emp_attend->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Emp attend was created.")); 
 } 
 // if unable to create the emp_attend, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp attend.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp attend. Data is incomplete.")); } 
?>
