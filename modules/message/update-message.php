<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/message.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare message object 
$message = new Message($db); 
// get id of message to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of message to be edited 
$message->Message_ID = $data->Message_ID;
// set message property values 
$message->Customer_Name = $data->Customer_Name;
$message->Customer_Email = $data->Customer_Email;
$message->Customer_Subject = $data->Customer_Subject;
$message->Customer_Message = $data->Customer_Message;
$message->Message_Date = $data->Message_Date;
$message->Message_Time = $data->Message_Time;
// update the message 
if($message->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Message was updated.")); 
} 
// if unable to update the message, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update message.")); 
} 
?> 
