<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_type.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_type object 
$emp_type = new Emp_type($db); 
// get id of emp_type to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of emp_type to be edited 
$emp_type->id = $data->id; 
// set emp_type property values 
$emp_type->Employee_Type_ID = $data->Employee_Type_ID; 
$emp_type->Employee_Type_Name = $data->Employee_Type_Name; 
$emp_type->Employee_Type_Description = $data->Employee_Type_Description; 
 
// update the emp_type 
if($emp_type->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp type was updated.")); 
} 
// if unable to update the emp_type, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update emp type.")); 
} 
?> 
