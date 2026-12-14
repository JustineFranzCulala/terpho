<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/department.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare department object 
$department = new Department($db); 
// get id of department to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of department to be edited 
$department->id = $data->id; 
// set department property values 
$department->Department_ID = $data->Department_ID; 
$department->Department_Name = $data->Department_Name;
$department->Department_Description = $data->Department_Description; 
// update the department 
if($department->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Department was updated.")); 
} 
// if unable to update the department, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update department.")); 
} 
?> 
