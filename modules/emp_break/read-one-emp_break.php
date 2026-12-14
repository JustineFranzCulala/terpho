<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_break.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare emp_break object 
$emp_break = new Emp_break($db); 

// set ID property of record to read 
$emp_break->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of emp_break to be edited 
$emp_break->readOne();

if($emp_break->Employee_ID!=null){ 
 // create array 
 $emp_break_arr = array( 
"id" => $emp_break->id, 
 "Employee_ID" => $emp_break->Employee_ID, 
 "Attendance_Date_In" => $emp_break->Attendance_Date_In,  
 "Break_Date_Out" => $emp_break->Break_Date_Out,  
 "Break_Out_Time" => $emp_break->Break_Out_Time,  
 "Break_Date_In" => $emp_break->Break_Date_In,  
 "Break_In_Time" => $emp_break->Break_In_Time,  
 "Total_Hours" => $emp_break->Total_Hours,  
 "Remarks" => $emp_break->Remarks
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($emp_break_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user emp_break does not exist 
 echo json_encode(array("message" => "Emp break does not exist.")); 
} 
?> 
