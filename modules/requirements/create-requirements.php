<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate requirements object 
include_once __DIR__.'/../../backend/models/requirements.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$requirements = new Requirements($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Requirement_ID) && 
 !empty($data->Employee_ID) && 
 !empty($data->Requirement_Name) && 
 !empty($data->Attachment) && 
 !empty($data->Requirement_List_ID) 
){ 
 // set requirements property values 
 $requirements->id = $data->id; 
 $requirements->Requirement_ID = $data->Requirement_ID; 
 $requirements->Employee_ID = $data->Employee_ID; 
 $requirements->Requirement_Name = $data->Requirement_Name; 
 $requirements->Attachment = $data->Attachment; 
 $requirements->Requirement_List_ID = $data->Requirement_List_ID; 

 // create the requirements record 
 if($requirements->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Requirements record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Requirements record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Requirements record. Data is incomplete.")); 
} 
?>