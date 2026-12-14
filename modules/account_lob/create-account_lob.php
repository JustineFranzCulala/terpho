<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate account_lob object 
include_once __DIR__.'/../../backend/models/account_lob.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$account_lob = new Account_lob($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Account_ID) && 
 !empty($data->Department_ID)
){ 
 // set account_lob property values 
 $account_lob->id = $data->id; 
 $account_lob->Account_ID = $data->Account_ID; 
 $account_lob->Department_ID = $data->Department_ID; 
 // create the account_lob 
 if($account_lob->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Account lob was created.")); 
 } 
 // if unable to create the account_lob, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create account lob.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create account_lob. Data is incomplete.")); } 
?>
