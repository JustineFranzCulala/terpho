<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate emp_attend_sum object 
include_once __DIR__.'/../../backend/models/emp_attend_sum.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$emp_attend_sum = new Emp_attend_sum($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Employee_ID) && 
 !empty($data->Attendance_Date_In) && 
 !empty($data->Log_In_Date) && 
 !empty($data->Log_In_Time) && 
 !empty($data->Log_Out_Date) && 
 !empty($data->Log_Out_Time) && 
 !empty($data->No_Hours_Late) && 
 !empty($data->No_Hours_UT) && 
 !empty($data->No_Hours_OT) && 
 !empty($data->No_Hours_OB) && 
 !empty($data->No_Hours_PTO) && 
 !empty($data->No_Hours_Work) && 
 !empty($data->No_Hours_Absent) && 
 !empty($data->No_Hours_Reg_Holiday) && 
 !empty($data->No_Hours_Spec_Holiday) && 
 !empty($data->Regular_Holiday) && 
 !empty($data->Special_Holiday) && 
 !empty($data->Ordinary_Day) && 
 !empty($data->Rest_Day) && 
 !empty($data->Work_Hour) && 
 !empty($data->Log_Status) && 
 !empty($data->Log_In_Remarks) && 
 !empty($data->Log_Out_Remarks) && 
 !empty($data->Overtime_Pay) && 
 !empty($data->Holiday_Pay) && 
 !empty($data->Regular_Pay) && 
 !empty($data->Daily_Wage) && 
 !empty($data->User_ID)
){ 
 // set emp_attend_sum property values 
 $emp_attend_sum->id = $data->id; 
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
 // create the emp_attend_sum 
 if($emp_attend_sum->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Emp attend sum was created.")); 
 } 
 // if unable to create the emp_attend_sum, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp attend sum.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp attend sum. Data is incomplete.")); } 
?>
