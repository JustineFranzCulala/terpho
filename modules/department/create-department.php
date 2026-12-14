<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate department object 
include_once __DIR__.'/../../backend/models/department.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$department = new Department($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Department_ID) && 
 !empty($data->Department_Name) && 
 !empty($data->Department_Description)
){ 
 // set department property values 
 $department->id = $data->id; 
 $department->Department_ID = $data->Department_ID; 
 $department->Department_Name = $data->Department_Name; 
  $department->Department_Description = $data->Department_Description; 
 // create the department 
 if($department->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Department was created.")); 
 } 
 // if unable to create the department, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create department.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create department. Data is incomplete.")); } 
?>
