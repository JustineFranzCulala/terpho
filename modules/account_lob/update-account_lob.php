<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/account_lob.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare account_lob object 
$account_lob = new Account_lob($db); 
// get id of account_lob to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of account_lob to be edited 
$account_lob->id = $data->id; 
// set account_lob property values 
$account_lob->Account_ID = $data->Account_ID; 
$account_lob->Department_ID = $data->Department_ID; 
// update the account_lob 
if($account_lob->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Account lob was updated.")); 
} 
// if unable to update the account_lob, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update account lob.")); 
} 
?> 
