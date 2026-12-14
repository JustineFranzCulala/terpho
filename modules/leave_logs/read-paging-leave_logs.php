<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_logs.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and leave_logs object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$leave_logs = new Leave_logs($db); 
// query leave_logss 
$stmt = $leave_logs->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // leave_logs array 
 $leave_logs_arr=array(); 
 $leave_logs_arr["records"]=array(); 
 $leave_logs_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $leave_logs=array( 
 "id" => $id,
"LeaveReq_ID" => $LeaveReq_ID,
"Employee_ID" => $Employee_ID,
"Attendance_Date_In" => $Attendance_Date_In,
"Log_In_Date" => $Log_In_Date,
"Log_In_Time" => $Log_In_Time,
"Log_Out_Date" => $Log_Out_Date,
"Log_Out_Time" => $Log_Out_Time,
"Log_In_Remarks" => $Log_In_Remarks,
"Log_Out_Remarks" => $Log_Out_Remarks,
"Leave_Pay" => $Leave_Pay,
"Status" => $Status,
"Remarks" => $Remarks
 );
 array_push($leave_logs_arr["records"], $leave_logs_item); 
 } 
 // include paging 
 $total_rows=$leave_logs->count(); 
 $page_url="{$home_url}leave_logs/read-paging-leave_logs.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $leave_logs_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($leave_logs_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user leave_logss does not exist 
 echo json_encode( 
 array("message" => "No leave logs found.") 
 ); 
} 
?> 
