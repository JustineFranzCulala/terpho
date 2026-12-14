<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate eval_item object 
include_once __DIR__.'/../../backend/models/eval_item.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$eval_item = new Eval_item($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->Item_ID) && 
 !empty($data->Criteria_ID) && 
 !empty($data->Item_Description)
){ 
 // set eval_item property values 
 $eval_item->Item_ID = $data->Item_ID; 
 $eval_item->Criteria_ID = $data->Criteria_ID; 
 $eval_item->Item_Description = $data->Item_Description; 
 // create the eval_item 
 if($eval_item->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Eval item was created.")); 
 } 
 // if unable to create the eval_item, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create eval item.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create eval_item. Data is incomplete.")); } 
?>
