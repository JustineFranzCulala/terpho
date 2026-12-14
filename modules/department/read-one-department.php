<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/department.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare department object 
$department = new Department($db); 

// set ID property of record to read 
$department->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of department to be edited 
$department->readOne();

if($department->Department_ID!=null){ 
 // create array 
 $department_arr = array( 
"id" =>  $department->id,
"Department_ID" => $department->Department_ID,
"Department_Name" => $department->Department_Name,
"Department_Description" => $department->Department_Description
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($department_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user department does not exist 
 echo json_encode(array("message" => "Department does not exist.")); 
} 
?> 
