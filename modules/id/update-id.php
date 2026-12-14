<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/id.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare id object 
$id = new Id($db); 
// get id of id to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of id to be edited 
 $id->id = $data->id; 
// set id property values 
 $id->Count = $data->Count; 
 $id->Table = $data->Table; 
// update the id 
if($id->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Id was updated.")); 
} 
// if unable to update the id, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update id.")); 
} 
?> 
