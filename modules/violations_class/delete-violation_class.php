<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/violations_class.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare violation class object 
$violation_class = new Violations_class($db); 

// get data 
$data = json_decode(file_get_contents("php://input")); 

// set id to be deleted 
$violation_class->id = $data->id; 

// delete the violation class 
if($violation_class->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Violation class was deleted.")); 
} 

// if unable to delete the violation class 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to delete violation class.")); 
} 
?>