<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance.php'; 
// instantiate database and attendance object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$attendance = new Attendance($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query attendance 
$stmt = $attendance->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // attendance array 
 $attendance_arr=array(); 
 $attendance_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $attendance_item=array( 
"id" => $id, 
"Attendance_ID" => $Attendance_ID, 
"Employee_ID" => $Employee_ID, 
"Log_In_Date" => $Log_In_Date, 
"Log_In_Time" => $Log_In_Time, 
"Log_Out_Date" => $Log_Out_Date, 
"Log_Out_Time" => $Log_Out_Time, 
"No_Hours_Work" => $No_Hours_Work, 
"No_Hours_OT" => $No_Hours_OT, 
"No_Hours_Late" => $No_Hours_Late, 
"No_Hours_UT" => $No_Hours_UT, 
"Log_In_Remarks" => $Log_In_Remarks, 
"Log_Out_Remarks" => $Log_Out_Remarks
 ); 
 array_push($attendance_arr["records"], $attendance_item); 
 } 
 // set response code - 200 OK 
 http_response_code(200); 
 // show attendance data 
 echo json_encode($attendance_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No attendance found.") 
 ); 
} 
?> 
