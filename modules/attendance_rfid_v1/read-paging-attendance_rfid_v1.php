<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance_rfid_v1.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and attendance_rfid_v1 object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$attendance_rfid_v1 = new Attendance_rfid_v1($db); 
// query attendance_rfid_v1 
$stmt = $attendance_rfid_v1->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // attendance_rfid_v1 array 
 $attendance_rfid_v1t_arr=array(); 
 $attendance_rfid_v1_arr["records"]=array(); 
 $attendance_rfid_v1_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $attendance_rfid_v1=array( 
"id" => $id, 
"Attendance_ID" => $Attendance_ID, 
"Employee_ID" => $Employee_ID, 
"Log_In_Date" => $Log_In_Date, 
"Log_In_Time" => $Log_In_Time, 
"Log_Out_Date" => $Log_Out_Date, 
"Log_Out_Time" => $Log_Out_Time,  
"Log_In_Remarks" => $Log_In_Remarks, 
"Log_Out_Remarks" => $Log_Out_Remarks,
"Log_Out_Date_Temp" => $Log_Out_Date_Temp, 
"Log_Out_Time_Temp" => $Log_Out_Time_Temp, 
"Work_Hour" => $Work_Hour, 
"Status" => $Status
 );
 array_push($attendance_rfid_v1_arr["records"], $attendance_rfid_v1_item); 
 } 
 // include paging 
 $total_rows=$attendance_rfid_v1->count(); 
 $page_url="{$home_url}attendance_rfid_v1/read-paging-attendance_rfid_v1.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $attendance_rfid_v1_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($attendance_rfid_v1_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user attendance_rfid_v1 does not exist 
 echo json_encode( 
 array("message" => "No attendance RFID v1 found.") 
 ); 
} 
?> 
