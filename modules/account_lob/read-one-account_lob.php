<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/account_lob.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare account_lob object 
$account_lob = new Account_lob($db); 

// set ID property of record to read 
$account_lob->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of account_lob to be edited 
$account_lob->readOne();

if($account_lob->Account_ID!=null){ 
 // create array 
 $account_lob_arr = array( 
"id" =>  $account_lob->id,
"Account_ID" => $account_lob->Account_ID,
"Department_ID" => $account_lob->Department_ID
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($account_lob_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user account_lob does not exist 
 echo json_encode(array("message" => "Account does not exist.")); 
} 
?> 
