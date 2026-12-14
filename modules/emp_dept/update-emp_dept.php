<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_dept.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_dept object 
$emp_dept = new Emp_dept($db); 
// get id of emp_dept to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of emp_dept to be edited 
$emp_dept->id = $data->id; 
// set emp_dept property values 
$emp_dept->Employee_ID = $data->Employee_ID; 
$emp_dept->Department_ID = $data->Department_ID; 
$emp_dept->Position_ID = $data->Position_ID; 
$emp_dept->Room_ID = $data->Room_ID; 
$emp_dept->Deployment_Date = $data->Deployment_Date; 
$emp_dept->Deployment_Status = $data->Deployment_Status; 
// update the emp_dept 
if($emp_dept->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp dept was updated.")); 
} 
// if unable to update the emp_dept, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update emp dept.")); 
} 
?> 
