<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate emp_dept object 
include_once __DIR__.'/../../backend/models/emp_dept.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$emp_dept = new Emp_dept($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Employee_ID) && 
 !empty($data->Department_ID)&& 
 !empty($data->Position_ID)&& 
 !empty($data->Room_ID)&& 
 !empty($data->Deployment_Date)&& 
 !empty($data->Deployment_Status)
){ 
 // set emp_dept property values 
$emp_dept->id = $data->id; 
$emp_dept->Employee_ID = $data->Employee_ID; 
$emp_dept->Department_ID = $data->Department_ID; 
$emp_dept->Position_ID = $data->Position_ID; 
$emp_dept->Room_ID = $data->Room_ID; 
$emp_dept->Deployment_Date = $data->Deployment_Date; 
$emp_dept->Deployment_Status = $data->Deployment_Status; 
 // create the emp_dept 
 if($emp_dept->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Emp dept was created.")); 
 } 
 // if unable to create the emp_dept, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp dept.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp dept. Data is incomplete.")); } 
?>
