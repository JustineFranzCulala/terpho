<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/user_type.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare user_type object 
$user_type = new User_type($db); 

// set ID property of record to read 
$user_type->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of user_type to be edited 
$user_type->readOne();

if($user_type->Type_ID!=null){ 
 // create array 
 $user_type_arr = array( 
"id" =>  $user_type->id,
"Type_ID" => $user_type->Type_ID,
"Type_Name" => $user_type->Type_Name,
"Type_Description" => $user_type->Type_Description
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($user_type_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user user_type does not exist 
 echo json_encode(array("message" => "User type does not exist.")); 
} 
?>