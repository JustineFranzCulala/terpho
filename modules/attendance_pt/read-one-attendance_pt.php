<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/attendance_pt.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare attendance_pt object 
$attendance_pt = new Attendance_pt($db); 

// set ID property of record to read 
$attendance_pt->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of attendance to be edited 
$attendance_pt->readOne();

if($attendance_pt->Attendance_ID!=null){ 
 // create array 
 $attendance_pt_arr = array( 
"id" =>  $attendance_pt->id,
"Attendance_ID" => $attendance_pt->Attendance_ID,
"Employee_ID" => $attendance_pt->Employee_ID,
"Log_In_Date" => $attendance_pt->Log_In_Time,
"Log_Out_Date" => $attendance_pt->Log_Out_Date,
"Log_Out_Time" => $attendance_pt->Log_Out_Time,
"Log_In_Remarks" => $attendance_pt->Log_In_Remarks,
"Log_Out_Remarks" => $attendance_pt->Log_Out_Remarks
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($attendance_pt_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user attendance_pt does not exist 
 echo json_encode(array("message" => "Attendance pt does not exist.")); 
} 
?> 
