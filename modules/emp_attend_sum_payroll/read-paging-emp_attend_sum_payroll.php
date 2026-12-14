<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_attend_sum_payroll.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and emp_attend_sum_payroll object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$emp_attend_sum_payroll = new Emp_attend_sum_payroll($db); 
// query emp_attend_sum_payroll 
$stmt = $emp_attend_sum_payroll->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // emp_attend_sum_payroll array 
 $emp_attend_sum_payroll_arr=array(); 
 $emp_attend_sum_payroll_arr["records"]=array(); 
 $emp_attend_sum_payroll_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $emp_attend_sum_payroll=array( 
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
 // include paging 
 $total_rows=$emp_attend_sum_payroll->count(); 
 $page_url="{$home_url}emp_attend_sum_payroll/read-paging-emp_attend_sum_payroll.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $emp_attend_sum_payroll_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($emp_attend_sum_payroll_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user emp_attend_sum_payroll does not exist 
 echo json_encode( 
 array("message" => "No emp attend sum payroll found.") 
 ); 
} 
?> 
