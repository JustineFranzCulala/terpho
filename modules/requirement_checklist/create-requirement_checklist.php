<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate requirement_checklist object 
include_once __DIR__.'/../../backend/models/requirement_checklist.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$requirement_checklist = new Requirement_checklist($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Requirement_List_ID) && 
 !empty($data->Requirement_Name) && 
 !empty($data->Remarks) 
){ 
 // set requirement_checklist property values 
 $requirement_checklist->id = $data->id; 
 $requirement_checklist->Requirement_List_ID = $data->Requirement_List_ID; 
 $requirement_checklist->Requirement_Name = $data->Requirement_Name; 
 $requirement_checklist->Remarks = $data->Remarks; 

 // create the requirement_checklist record 
 if($requirement_checklist->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Requirement checklist record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Requirement checklist record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Requirement checklist record. Data is incomplete.")); 
} 
?>