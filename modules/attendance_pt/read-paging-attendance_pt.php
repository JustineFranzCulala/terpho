<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance_pt.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and attendance_pt object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$attendance_pt = new Attendance_pt($db); 
// query attendance_pt 
$stmt = $attendance_pt->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // attendance_pt array 
 $attendance_pt_arr=array(); 
 $attendance_pt_arr["records"]=array(); 
 $attendance_pt_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $attendance_pt=array( 
"id" => $id, 
"Attendance_ID" => $Attendance_ID, 
"Employee_ID" => $Employee_ID, 
"Log_In_Date" => $Log_In_Date, 
"Log_In_Time" => $Log_In_Time, 
"Log_Out_Date" => $Log_Out_Date, 
"Log_Out_Time" => $Log_Out_Time,  
"Log_In_Remarks" => $Log_In_Remarks, 
"Log_Out_Remarks" => $Log_Out_Remarks
 );
 array_push($attendance_pt_arr["records"], $attendance_pt_item); 
 } 
 // include paging 
 $total_rows=$attendance_pt->count(); 
 $page_url="{$home_url}attendance_pt/read-paging-attendance_pt.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $attendance_pt_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($attendance_pt_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user attendance_pt does not exist 
 echo json_encode( 
 array("message" => "No attendance pt found.") 
 ); 
} 
?> 
