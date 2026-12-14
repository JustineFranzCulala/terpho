<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance_rfid_v1.php'; 
// instantiate database and attendance_rfid_v1 object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$attendance_rfid_v1 = new Attendance_rfid_v1($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query attendance_rfid_v1 
$stmt = $attendance_rfid_v1->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // attendance_rfid_v1 array 
 $aattendance_rfid_v1_arr=array(); 
 $attendance_rfid_v1_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $attendance_rfid_v1_item=array( 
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
 // set response code - 200 OK 
 http_response_code(200); 
 // show attendance_rfid_v1 data 
 echo json_encode($aattendance_rfid_v1_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No attendance RFID v1 found.") 
 ); 
} 
?> 
