<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_type.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_type object 
$emp_type = new Emp_type($db); 
// get emp_type id 
$data = json_decode(file_get_contents("php://input")); 
// set emp_type id to be deleted 
$emp_type->id = $data->id; 
// delete the emp_type 
if($emp_type->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp type was deleted.")); 
} 
// if unable to delete the emp_type 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete emp type.")); 
} 
?>
