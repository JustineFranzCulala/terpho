<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate emp_type object 
include_once __DIR__.'/../../backend/models/emp_type.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$emp_type = new Emp_type($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Employee_Type_ID) && 
 !empty($data->Employee_Type_Name) && 
 !empty($data->Employee_Type_Description)
){ 
 // set emp_type property values 
 $emp_type->id = $data->id; 
 $emp_type->Employee_Type_ID = $data->Employee_Type_ID; 
 $emp_type->Employee_Type_Name = $data->Employee_Type_Name; 
 $emp_type->Employee_Type_Description = $data->Employee_Type_Description; 
 // create the emp_type 
 if($emp_type->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Emp type was created.")); 
 } 
 // if unable to create the emp_type, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp type.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp type. Data is incomplete.")); } 
?>
