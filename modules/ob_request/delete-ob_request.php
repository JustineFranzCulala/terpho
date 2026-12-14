<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: DELETE"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ob_request.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare ob request object 
$ob_request = new Ob_request($db); 

// get id of ob request to be deleted 
$data = json_decode(file_get_contents("php://input")); 

// set ID property of ob request to be deleted 
$ob_request->id = $data->id; 

// delete the ob request 
if($ob_request->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 
 // tell the user 
 echo json_encode(array("message" => "OB request was deleted.")); 
} 

// if unable to delete the ob request, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete OB request.")); 
} 
?>