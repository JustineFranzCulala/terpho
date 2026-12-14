<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_attend_sum_payroll.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare emp_attend_sum_payroll object 
$emp_attend_sum_payroll = new Emp_attend_sum_payroll($db); 

// set ID property of record to read 
$emp_attend_sum_payroll->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of emp_attend_sum to be edited 
$emp_attend_sum_payroll->readOne();

if($emp_attend_sum_payroll->Employee_ID!=null){ 
 // create array 
 $emp_attend_sum_payroll_arr = array( 
"id" => $emp_attend_sum_payroll->id, 
 "Employee_ID" => $emp_attend_sum_payroll->Employee_ID, 
 "Attendance_Date_In" => $emp_attend_sum_payroll->Attendance_Date_In,  
 "Log_In_Date" => $emp_attend_sum_payroll->Log_In_Date,  
 "Log_In_Time" => $emp_attend_sum_payroll->Log_In_Time,  
 "Log_Out_Date" => $emp_attend_sum_payroll->Log_Out_Date,  
 "Log_Out_Time" => $emp_attend_sum_payroll->Log_Out_Time,  
 "No_Hours_Late" => $emp_attend_sum_payroll->No_Hours_Late,  
 "No_Hours_UT" => $emp_attend_sum_payroll->No_Hours_UT,  
 "No_Hours_OT" => $emp_attend_sum_payroll->No_Hours_OT,  
 "No_Hours_OB" => $emp_attend_sum_payroll->No_Hours_OB,  
 "No_Hours_PTO" => $emp_attend_sum_payroll->No_Hours_PTO,  
 "No_Hours_Work" => $emp_attend_sum_payroll->No_Hours_Work,  
 "No_Hours_Absent" => $emp_attend_sum_payroll->No_Hours_Absent,  
 "No_Hours_Reg_Holiday" => $emp_attend_sum_payroll->No_Hours_Reg_Holiday,  
 "No_Hours_Spec_Holiday" => $emp_attend_sum_payroll->No_Hours_Spec_Holiday,  
 "Regular_Holiday" => $emp_attend_sum_payroll->Regular_Holiday,  
 "Special_Holiday" => $emp_attend_sum_payroll->Special_Holiday,  
 "Ordinary_Day" => $emp_attend_sum_payroll->Ordinary_Day,  
 "Rest_Day" => $emp_attend_sum_payroll->Rest_Day,  
 "Work_Hour" => $emp_attend_sum_payroll->Work_Hour,  
 "Log_Status" => $emp_attend_sum_payroll->Log_Status,  
 "Log_In_Remarks" => $emp_attend_sum_payroll->Log_In_Remarks,  
 "Log_Out_Remarks" => $emp_attend_sum_payroll->Log_Out_Remarks,  
 "Overtime_Pay" => $emp_attend_sum_payroll->Overtime_Pay,  
 "Holiday_Pay" => $emp_attend_sum_payroll->Holiday_Pay,  
 "Regular_Pay" => $emp_attend_sum_payroll->Regular_Pay,  
 "Daily_Wage" => $emp_attend_sum_payroll->Daily_Wage,  
 "User_ID" => $emp_attend_sum_payroll->User_ID
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($emp_attend_sum_payroll_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user emp_attend_sum_payroll does not exist 
 echo json_encode(array("message" => "Emp attend sum payroll does not exist.")); 
} 
?> 
