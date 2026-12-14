<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_attend_sum.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare emp_attend_sum object 
$emp_attend_sum = new Emp_attend_sum($db); 

// set ID property of record to read 
$emp_attend_sum->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of emp_attend_sum to be edited 
$emp_attend_sum->readOne();

if($emp_attend_sum->Employee_ID!=null){ 
 // create array 
 $emp_attend_sum_arr = array( 
"id" => $emp_attend_sum->id, 
 "Employee_ID" => $emp_attend_sum->Employee_ID, 
 "Attendance_Date_In" => $emp_attend_sum->Attendance_Date_In,  
 "Log_In_Date" => $emp_attend_sum->Log_In_Date,  
 "Log_In_Time" => $emp_attend_sum->Log_In_Time,  
 "Log_Out_Date" => $emp_attend_sum->Log_Out_Date,  
 "Log_Out_Time" => $emp_attend_sum->Log_Out_Time,  
 "No_Hours_Late" => $emp_attend_sum->No_Hours_Late,  
 "No_Hours_UT" => $emp_attend_sum->No_Hours_UT,  
 "No_Hours_OT" => $emp_attend_sum->No_Hours_OT,  
 "No_Hours_OB" => $emp_attend_sum->No_Hours_OB,  
 "No_Hours_PTO" => $emp_attend_sum->No_Hours_PTO,  
 "No_Hours_Work" => $emp_attend_sum->No_Hours_Work,  
 "No_Hours_Absent" => $emp_attend_sum->No_Hours_Absent,  
 "No_Hours_Reg_Holiday" => $emp_attend_sum->No_Hours_Reg_Holiday,  
 "No_Hours_Spec_Holiday" => $emp_attend_sum->No_Hours_Spec_Holiday,  
 "Regular_Holiday" => $emp_attend_sum->Regular_Holiday,  
 "Special_Holiday" => $emp_attend_sum->Special_Holiday,  
 "Ordinary_Day" => $emp_attend_sum->Ordinary_Day,  
 "Rest_Day" => $emp_attend_sum->Rest_Day,  
 "Work_Hour" => $emp_attend_sum->Work_Hour,  
 "Log_Status" => $emp_attend_sum->Log_Status,  
 "Log_In_Remarks" => $emp_attend_sum->Log_In_Remarks,  
 "Log_Out_Remarks" => $emp_attend_sum->Log_Out_Remarks,  
 "Overtime_Pay" => $emp_attend_sum->Overtime_Pay,  
 "Holiday_Pay" => $emp_attend_sum->Holiday_Pay,  
 "Regular_Pay" => $emp_attend_sum->Regular_Pay,  
 "Daily_Wage" => $emp_attend_sum->Daily_Wage,  
 "User_ID" => $emp_attend_sum->User_ID
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($emp_attend_sum_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user emp_attend_sum does not exist 
 echo json_encode(array("message" => "Emp attend sum does not exist.")); 
} 
?> 
