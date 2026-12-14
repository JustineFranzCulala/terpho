<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate user_type object 
include_once __DIR__.'/../../backend/models/user_type.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$user_type = new User_type($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Type_ID) && 
 !empty($data->Type_Name) &&
 !empty($data->Type_Description)
){ 
 // set user_type property values 
 $user_type->id = $data->id; 
 $user_type->Type_ID = $data->Type_ID; 
 $user_type->Type_Name = $data->Type_Name; 
 $user_type->Type_Description = $data->Type_Description; 
 // create the user_type 
 if($user_type->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "User type was created.")); 
 } 
 // if unable to create the user_type, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create user type.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create user type. Data is incomplete.")); } 
?>