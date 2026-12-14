<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance_rfid_v1.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare attendance_rfid_v1 object 
$attendance_rfid_v1 = new Attendance_rfid_v1($db); 

// set ID property of record to read 
$attendance_rfid_v1->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of attendance to be edited 
$attendance_rfid_v1->readOne();

if($attendance_rfid_v1->Attendance_ID!=null){ 
 // create array 
 $attendance_rfid_v1_arr = array( 
"id" =>  $attendance_rfid_v1->id,
"Attendance_ID" => $attendance_rfid_v1->Attendance_ID,
"Employee_ID" => $attendance_rfid_v1->Employee_ID,
"Log_In_Date" => $attendance_rfid_v1->Log_In_Time,
"Log_Out_Date" => $attendance_rfid_v1->Log_Out_Date,
"Log_Out_Time" => $attendance_rfid_v1->Log_Out_Time,
"Log_In_Remarks" => $attendance_rfid_v1->Log_In_Remarks,
"Log_Out_Remarks" => $attendance_rfid_v1->Log_Out_Remarks,
"Log_Out_Date_Temp" => $attendance_rfid_v1->Log_Out_Date_Temp,
"Log_Out_Time_Temp" => $attendance_rfid_v1->Log_Out_Time_Temp,
"Work_Hour" => $attendance_rfid_v1->Work_Hour,
"Status" => $attendance_rfid_v1->Status
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($attendance_rfid_v1_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user attendance_rfid_v1 does not exist 
 echo json_encode(array("message" => "Attendance RFID v1 does not exist.")); 
} 
?> 
