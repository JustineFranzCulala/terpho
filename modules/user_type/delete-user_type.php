<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/user_type.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare user_type object 
$user_type = new User_type($db); 
// get user_type id 
$data = json_decode(file_get_contents("php://input")); 
// set user_type id to be deleted 
$user_type->id = $data->id; 
// delete the user_type 
if($user_type->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "User type was deleted.")); 
} 
// if unable to delete the user_type 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete user type.")); 
} 
?>
