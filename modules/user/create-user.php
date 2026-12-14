<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate user object 
include_once __DIR__.'/../../backend/models/user.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$user = new User($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->User_ID) && 
 !empty($data->Last_Name) &&
 !empty($data->First_Name) &&
 !empty($data->Middle_Name) &&
 !empty($data->Gender) &&
 !empty($data->Email_Address) &&
 !empty($data->User_Name) &&
 !empty($data->Password) &&
 !empty($data->Type_ID) &&
 !empty($data->User_Type_ID) &&
 !empty($data->PicPath) &&
 !empty($data->EmpPicture)
){ 
 // set user property values 
 $user->id = $data->id; 
 $user->User_ID = $data->User_ID; 
 $user->Last_Name = $data->Last_Name; 
 $user->First_Name = $data->First_Name; 
 $user->Middle_Name = $data->Middle_Name; 
 $user->Gender = $data->Gender; 
 $user->Email_Address = $data->Email_Address; 
 $user->User_Name = $data->User_Name; 
 $user->Password = $data->Password; 
 $user->Type_ID = $data->Type_ID; 
 $user->User_Type_ID = $data->User_Type_ID; 
 $user->PicPath = $data->PicPath; 
 $user->EmpPicture = $data->EmpPicture; 
 // create the user 
 if($user->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "User was created.")); 
 } 
 // if unable to create the user, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create user.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create user. Data is incomplete.")); } 
?>