<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/eval_item.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare eval_item object 
$eval_item = new Eval_item($db); 
// get id of eval_item to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of eval_item to be edited 
 $eval_item->Item_ID = $data->Item_ID; 
// set eval_item property values 

 $eval_item->Criteria_ID = $data->Criteria_ID; 
 $eval_item->Item_Description = $data->Item_Description; 
// update the eval_item 
if($eval_item->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Eval item was updated.")); 
} 
// if unable to update the eval_item, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update eval item.")); 
} 
?> 
