<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/card_id.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare card_id object 
$card_id = new Card_id($db); 

// set ID property of record to read 
$card_id->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of card_id to be edited 
$card_id->readOne();

if($card_id->Card_ID!=null){ 
 // create array 
 $card_id_arr = array( 
"id" => $card_id->id, 
"Card_ID" => $card_id->Card_ID, 
"Employee_ID" => $card_id->Employee_ID,
"Tag_No" => $card_id->Tag_No
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($card_id_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user card_id does not exist 
 echo json_encode(array("message" => "Card ID does not exist.")); 
} 
?> 
