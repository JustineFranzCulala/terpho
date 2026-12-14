<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_attend_sum_payroll.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_attend_sum_payroll object 
$emp_attend_sum_payroll = new Emp_attend_sum_payroll($db); 
// get id of emp_attend_sum_payroll to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of emp_attend_sum_payroll to be edited 
$emp_attend_sum_payroll->id = $data->id; 
// set emp_attend_sum_payroll property values 
$emp_attend_sum_payroll->Employee_ID = $data->Employee_ID; 
$emp_attend_sum_payroll->Attendance_Date_In = $data->Attendance_Date_In;  
$emp_attend_sum_payroll->Log_In_Date = $data->Log_In_Date;  
$emp_attend_sum_payroll->Log_In_Time = $data->Log_In_Time;  
$emp_attend_sum_payroll->Log_Out_Date = $data->Log_Out_Date;  
$emp_attend_sum_payroll->Log_Out_Time = $data->Log_Out_Time;  
$emp_attend_sum_payroll->No_Hours_Late = $data->No_Hours_Late;  
$emp_attend_sum_payroll->No_Hours_UT = $data->No_Hours_UT;  
$emp_attend_sum_payroll->No_Hours_OT = $data->No_Hours_OT;  
$emp_attend_sum_payroll->No_Hours_OB = $data->No_Hours_OB;  
$emp_attend_sum_payroll->No_Hours_PTO = $data->No_Hours_PTO;  
$emp_attend_sum_payroll->No_Hours_Work = $data->No_Hours_Work;  
$emp_attend_sum_payroll->No_Hours_Absent = $data->No_Hours_Absent;  
$emp_attend_sum_payroll->No_Hours_Reg_Holiday = $data->No_Hours_Reg_Holiday;  
$emp_attend_sum_payroll->No_Hours_Spec_Holiday = $data->No_Hours_Spec_Holiday;  
$emp_attend_sum_payroll->Regular_Holiday = $data->Regular_Holiday;  
$emp_attend_sum_payroll->Special_Holiday = $data->Special_Holiday;  
$emp_attend_sum_payroll->Ordinary_Day = $data->Ordinary_Day;  
$emp_attend_sum_payroll->Rest_Day = $data->Rest_Day;  
$emp_attend_sum_payroll->Work_Hour = $data->Work_Hour;  
$emp_attend_sum_payroll->Log_Status = $data->Log_Status;  
$emp_attend_sum_payroll->Log_In_Remarks = $data->Log_In_Remarks;  
$emp_attend_sum_payroll->Log_Out_Remarks = $data->Log_Out_Remarks;  
$emp_attend_sum_payroll->Overtime_Pay = $data->Overtime_Pay;  
$emp_attend_sum_payroll->Holiday_Pay = $data->Holiday_Pay;  
$emp_attend_sum_payroll->Regular_Pay = $data->Regular_Pay;  
$emp_attend_sum_payroll->Daily_Wage = $data->Daily_Wage;  
$emp_attend_sum_payroll->User_ID = $data->User_ID; 
// update the emp_attend_sum_payroll 
if($emp_attend_sum_payroll->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp attend sum was updated.")); 
} 
// if unable to update the emp_attend_sum_payroll, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update emp attend sum payroll.")); 
} 
?> 
