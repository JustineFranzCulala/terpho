<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/card_id.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare card_id object 
$card_id = new Card_id($db); 
// get id of card_id to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of card_id to be edited 
$card_id->id = $data->id; 
// set card_id property values 
$card_id->Card_ID = $data->Card_ID; 
$card_id->Employee_ID = $data->Employee_ID; 
$card_id->Tag_No = $data->Tag_No; 
// update the card_id 
if($card_id->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Card ID was updated.")); 
} 
// if unable to update the card_id, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update card ID.")); 
} 
?> 
