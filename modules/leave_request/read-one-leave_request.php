<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_request.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare leave_request object 
$leave_request = new Leave_request($db); 

// set ID property of record to read 
$leave_request->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of leave_request to be edited 
$leave_request->readOne();

if($leave_request->LeaveReq_ID!=null){ 
 // create array 
 $leave_request_arr = array( 
"id" => $leave_request->id,
"LeaveReq_ID" => $leave_request->LeaveReq_ID,
"Employee_ID" => $leave_request->Employee_ID,
"Leave_ID" => $leave_request->Leave_ID,
"Date_Requested" => $leave_request->Date_Requested,
"Date_From" => $leave_request->Date_From,
"Date_To" => $leave_request->Date_To,
"Time_From" => $leave_request->Time_From,
"Time_To" => $leave_request->Time_To,
"No_Of_Days" => $leave_request->No_Of_Days,
"No_Of_Hours" => $leave_request->No_Of_Hours,
"Approved_1" => $leave_request->Approved_1,
"Approved_2" => $leave_request->Approved_2,
"Status" => $leave_request->Status,
"Remarks" => $leave_request->Remarks,
"Created_By" => $leave_request->Created_By,
"Date_Created" => $leave_request->Date_Created,
"Modified_By" => $leave_request->Modified_By,
"Date_Modified" => $leave_request->Date_Modified
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($leave_request_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user leave_request does not exist 
 echo json_encode(array("message" => "Leave request does not exist.")); 
} 
?> 
