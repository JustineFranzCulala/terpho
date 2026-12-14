<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_type.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare emp_type object 
$emp_type = new Emp_type($db); 

// set ID property of record to read 
$emp_type->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of emp_type to be edited 
$emp_type->readOne();

if($emp_type->Employee_Type_ID!=null){ 
 // create array 
 $emp_type_arr = array( 
"id" => $id, 
 "Employee_Type_ID" => $emp_type->Employee_Type_ID, 
 "Employee_Type_Name" => $emp_type->Employee_Type_Name, 
 "Employee_Type_Description" => $emp_type->Employee_Type_Description
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($emp_type_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user emp_type does not exist 
 echo json_encode(array("message" => "Emp type does not exist.")); 
} 
?> 
