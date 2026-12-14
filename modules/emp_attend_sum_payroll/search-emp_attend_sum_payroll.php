<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_attend_sum_payroll.php'; 
// instantiate database and emp_attend_sum_payroll object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$emp_attend_sum_payroll = new Emp_attend_sum_payroll($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query emp_attend_sum_payroll 
$stmt = $emp_attend_sum_payroll->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // emp_attend_sum_payroll array 
 $emp_attend_sum_payroll_arr=array(); 
 $emp_attend_sum_payroll_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $emp_attend_sum_payroll_item=array( 
"id" => $id, 
 "Employee_ID" => $Employee_ID, 
 "Attendance_Date_In" => $Attendance_Date_In,  
 "Log_In_Date" => $Log_In_Date,  
 "Log_In_Time" => $Log_In_Time,  
 "Log_Out_Date" => $Log_Out_Date,  
 "Log_Out_Time" => $Log_Out_Time,  
 "No_Hours_Late" => $No_Hours_Late,  
 "No_Hours_UT" => $No_Hours_UT,  
 "No_Hours_OT" => $No_Hours_OT,  
 "No_Hours_OB" => $No_Hours_OB,  
 "No_Hours_PTO" => $No_Hours_PTO,  
 "No_Hours_Work" => $No_Hours_Work,  
 "No_Hours_Absent" => $No_Hours_Absent,  
 "No_Hours_Reg_Holiday" => $No_Hours_Reg_Holiday,  
 "No_Hours_Spec_Holiday" => $No_Hours_Spec_Holiday,  
 "Regular_Holiday" => $Regular_Holiday,  
 "Special_Holiday" => $Special_Holiday,  
 "Ordinary_Day" => $Ordinary_Day,  
 "Rest_Day" => $Rest_Day,  
 "Work_Hour" => $Work_Hour,  
 "Log_Status" => $Log_Status,  
 "Log_In_Remarks" => $Log_In_Remarks,  
 "Log_Out_Remarks" => $Log_Out_Remarks,  
 "Overtime_Pay" => $Overtime_Pay,  
 "Holiday_Pay" => $Holiday_Pay,  
 "Regular_Pay" => $Regular_Pay,  
 "Daily_Wage" => $Daily_Wage,  
 "User_ID" => $User_ID
 ); 
 array_push($emp_attend_sum_payroll_arr["records"], $emp_attend_sum_payroll_item); 
 } 
 // set response code - 200 OK 
 http_response_code(200); 
 // show emp_attend_sum_payroll data 
 echo json_encode($emp_attend_sum_payroll_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No emp attend sum payroll found.") 
 ); 
} 
?> 
