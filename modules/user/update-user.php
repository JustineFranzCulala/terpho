<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/user.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare user object 
$user = new User($db); 
// get id of user to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of user to be edited 
$user->id = $data->id; 
// set user property values 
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
// update the user 
if($user->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "User was updated.")); 
} 
// if unable to update the user, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update user.")); 
} 
?>