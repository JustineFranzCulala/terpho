<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_credits.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare leave_credits object 
$leave_credits = new Leave_credits($db); 

// set ID property of record to read 
$leave_credits->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of leave_credits to be edited 
$leave_credits->readOne();

if($leave_credits->Employee_ID!=null){ 
 // create array 
 $leave_credits_arr = array( 
"id" => $leave_credits->id,
"Employee_ID" => $leave_credits->Employee_ID,
"Paid_Time_Off" => $leave_credits->Paid_Time_Off,
"Sick_Leave" => $leave_credits->Sick_Leave,
"Maternity_Leave" => $leave_credits->Maternity_Leave,
"Paternity_Leave" => $leave_credits->Paternity_Leave,
"Parental_Leave" => $leave_credits->Parental_Leave,
"Rehabilitation_Leave" => $leave_credits->Rehabilitation_Leave,
"Status" => $leave_credits->Status,
"Remarks" => $leave_credits->Remarks,
"Created_By" => $leave_credits->Created_By,
"Date_Created" => $leave_credits->Date_Created,
"Modified_By" => $leave_credits->Modified_By,
"Date_Modified" => $leave_credits->Date_Modified
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($leave_credits_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user leave_credits does not exist 
 echo json_encode(array("message" => "Leave credits does not exist.")); 
} 
?> 
