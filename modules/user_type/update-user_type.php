<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/user_type.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare user_type object 
$user_type = new User_type($db); 
// get id of user_type to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of user_type to be edited 
$user_type->id = $data->id; 
// set user_type property values 
$user_type->Type_ID = $data->Type_ID; 
$user_type->Type_Name = $data->Type_Name; 
$user_type->Type_Description = $data->Type_Description; 
// update the user_type 
if($user_type->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "User type was updated.")); 
} 
// if unable to update the user_type, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update user type.")); 
} 
?>