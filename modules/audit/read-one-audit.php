<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/audit.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare audit object 
$audit = new Audit($db); 

// set ID property of record to read 
$audit->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of audit to be edited 
$audit->readOne();

if($audit->Employee_ID!=null){ 
 // create array 
 $audit_arr = array( 
"id" =>  $audit->id,
"Employee_ID" => $audit->Employee_ID,
"Module_Name" => $audit->Module_Name,
"Action_Taken" => $audit->Action_Taken,
"Date" => $audit->Date,
"Time" => $audit->Time,
"Reference_ID" => $audit->Reference_ID
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($audit_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user audit does not exist 
 echo json_encode(array("message" => "Audit does not exist.")); 
} 
?> 
