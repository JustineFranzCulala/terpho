<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_dept.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare emp_dept object 
$emp_dept = new Emp_dept($db); 

// set ID property of record to read 
$emp_dept->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of emp_dept to be edited 
$emp_dept->readOne();

if($emp_dept->Employee_ID!=null){ 
 // create array 
 $emp_dept_arr = array( 
"id" => $emp_dept->id, 
 "Employee_ID" => $emp_dept->Employee_ID, 
 "Department_ID" => $emp_dept->epartment_ID, 
 "Position_ID" => $emp_dept->Position_ID, 
 "Room_ID" => $emp_dept->Room_ID, 
 "Deployment_Date" => $emp_dept->Deployment_Date, 
 "Deployment_Status" => $emp_dept->Deployment_Status
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($emp_dept_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user emp_dept does not exist 
 echo json_encode(array("message" => "Emp dept does not exist.")); 
} 
?> 
