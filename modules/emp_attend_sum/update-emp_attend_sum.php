<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_attend_sum.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_attend_sum object 
$emp_attend_sum = new Emp_attend_sum($db); 
// get id of emp_attend_sum to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of emp_attend_sum to be edited 
$emp_attend_sum->id = $data->id; 
// set emp_attend_sum property values 
$emp_attend_sum->Employee_ID = $data->Employee_ID; 
$emp_attend_sum->Attendance_Date_In = $data->Attendance_Date_In;  
$emp_attend_sum->Log_In_Date = $data->Log_In_Date;  
$emp_attend_sum->Log_In_Time = $data->Log_In_Time;  
$emp_attend_sum->Log_Out_Date = $data->Log_Out_Date;  
$emp_attend_sum->Log_Out_Time = $data->Log_Out_Time;  
$emp_attend_sum->No_Hours_Late = $data->No_Hours_Late;  
$emp_attend_sum->No_Hours_UT = $data->No_Hours_UT;  
$emp_attend_sum->No_Hours_OT = $data->No_Hours_OT;  
$emp_attend_sum->No_Hours_OB = $data->No_Hours_OB;  
$emp_attend_sum->No_Hours_PTO = $data->No_Hours_PTO;  
$emp_attend_sum->No_Hours_Work = $data->No_Hours_Work;  
$emp_attend_sum->No_Hours_Absent = $data->No_Hours_Absent;  
$emp_attend_sum->No_Hours_Reg_Holiday = $data->No_Hours_Reg_Holiday;  
$emp_attend_sum->No_Hours_Spec_Holiday = $data->No_Hours_Spec_Holiday;  
$emp_attend_sum->Regular_Holiday = $data->Regular_Holiday;  
$emp_attend_sum->Special_Holiday = $data->Special_Holiday;  
$emp_attend_sum->Ordinary_Day = $data->Ordinary_Day;  
$emp_attend_sum->Rest_Day = $data->Rest_Day;  
$emp_attend_sum->Work_Hour = $data->Work_Hour;  
$emp_attend_sum->Log_Status = $data->Log_Status;  
$emp_attend_sum->Log_In_Remarks = $data->Log_In_Remarks;  
$emp_attend_sum->Log_Out_Remarks = $data->Log_Out_Remarks;  
$emp_attend_sum->Overtime_Pay = $data->Overtime_Pay;  
$emp_attend_sum->Holiday_Pay = $data->Holiday_Pay;  
$emp_attend_sum->Regular_Pay = $data->Regular_Pay;  
$emp_attend_sum->Daily_Wage = $data->Daily_Wage;  
$emp_attend_sum->User_ID = $data->User_ID; 
// update the emp_attend_sum 
if($emp_attend_sum->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp attend sum was updated.")); 
} 
// if unable to update the emp_attend_sum, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update emp attend sum.")); 
} 
?> 
