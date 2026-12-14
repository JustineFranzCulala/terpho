<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_allowance.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare emp_allowance object 
$emp_allowance = new Emp_allowance($db); 

// set ID property of record to read 
$emp_allowance->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of emp_allowance to be edited 
$emp_allowance->readOne();

if($emp_allowance->Employee_ID!=null){ 
 // create array 
 $emp_allowance_arr = array( 
"id" =>  $emp_allowance->id,
"Employee_ID" => $emp_allowance->Employee_ID,
"Allowance_ID" => $emp_allowance->Allowance_ID,
"Status" => $emp_allowance->Status,
"Remarks" => $emp_allowance->Remarks,
"Created_By" => $emp_allowance->Created_By,
"Date_Created" => $emp_allowance->Date_Created,
"Modified_By" => $emp_allowance->Modified_By,
"Date_Modified" => $emp_allowance->Date_Modified
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($emp_allowance_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user emp_allowance does not exist 
 echo json_encode(array("message" => "Emp allowance does not exist.")); 
} 
?> 
