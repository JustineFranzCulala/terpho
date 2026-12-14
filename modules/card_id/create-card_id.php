<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate card_id object 
include_once __DIR__.'/../../backend/models/card_id.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$card_id = new Card_id($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Card_ID) && 
 !empty($data->Employee_ID) && 
 !empty($data->Tag_No)
){ 
 // set card_id property values 
 $card_id->id = $data->id; 
 $card_id->Card_ID = $data->Card_ID; 
 $card_id->Employee_ID = $data->Employee_ID; 
  $card_id->Tag_No = $data->Tag_No; 
 // create the card_id 
 if($card_id->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Card id was created.")); 
 } 
 // if unable to create the card_id, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create card ID.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create card ID. Data is incomplete.")); } 
?>
