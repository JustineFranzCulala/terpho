<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/account.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare account object 
$account = new Account($db); 

// set ID property of record to read 
$account->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of account to be edited 
$account->readOne();

if($account->Account_ID!=null){ 
 // create array 
 $account_arr = array( 
"id" =>  $account->id,
"Account_ID" => $account->Account_ID,
"Department_ID" => $account->Department_ID
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($account_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user account does not exist 
 echo json_encode(array("message" => "Account does not exist.")); 
} 
?> 
