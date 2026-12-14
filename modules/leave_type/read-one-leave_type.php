<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_type.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare leave_type object 
$leave_type = new Leave_type($db); 

// set ID property of record to read 
$leave_type->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of leave_type to be edited 
$leave_type->readOne();

if($leave_type->Leave_ID!=null){ 
 // create array 
 $leave_type_arr = array( 
"id" => $leave_type->id,
"Leave_ID" => $leave_type->Leave_ID,
"Leave_Name" => $leave_type->Leave_Name,
"Leave_Description" => $leave_type->Leave_Description,
"Employee_Status" => $leave_type->Employee_Status,
"Status" => $leave_type->Status,
"Remarks" => $leave_type->Remarks,
"Created_By" => $leave_type->Created_By,
"Date_Created" => $leave_type->Date_Created,
"Modified_By" => $leave_type->Modified_By,
"Date_Modified" => $leave_type->Date_Modified,
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($leave_type_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user leave_type does not exist 
 echo json_encode(array("message" => "Leave type does not exist.")); 
} 
?> 
