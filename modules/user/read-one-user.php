<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/user.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare user object 
$user = new User($db); 

// set ID property of record to read 
$user->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of user to be edited 
$user->readOne();

if($user->User_ID!=null){ 
 // create array 
 $user_arr = array( 
"id" =>  $user->id,
"User_ID" => $user->User_ID,
"Last_Name" => $user->Last_Name,
"First_Name" => $user->First_Name,
"Middle_Name" => $user->Middle_Name,
"Gender" => $user->Gender,
"Email_Address" => $user->Email_Address,
"User_Name" => $user->User_Name,
"Type_ID" => $user->Type_ID,
"User_Type_ID" => $user->User_Type_ID,
"PicPath" => $user->PicPath,
"EmpPicture" => $user->EmpPicture
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($user_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user user does not exist 
 echo json_encode(array("message" => "User does not exist.")); 
} 
?>