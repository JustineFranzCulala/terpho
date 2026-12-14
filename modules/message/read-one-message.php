<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/message.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare message object 
$message = new Message($db); 

// set ID property of record to read 
$message->Message_ID = isset($_GET['Message_ID']) ? $_GET['Message_ID'] : die(); 

// read the details of message to be edited 
$message->readOne();

if($message->Customer_Name!=null){ 
 // create array 
 $message_arr = array( 
"Message_ID" => $Message_ID,
"Customer_Name" => $Customer_Name,
"Customer_Email" => $Customer_Email,
"Customer_Subject" => $Customer_Subject,
"Customer_Message" => $Customer_Message,
"Message_Date" => $Message_Date,
"Message_Time" => $Message_Time
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($message_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user message does not exist 
 echo json_encode(array("message" => "Message does not exist.")); 
} 
?> 
