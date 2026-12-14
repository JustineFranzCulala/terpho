<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate message object 
include_once __DIR__.'/../../backend/models/message.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$message = new Message($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->Message_ID) && 
 !empty($data->Customer_Name) && 
 !empty($data->Customer_Email) && 
 !empty($data->Customer_Subject) && 
 !empty($data->Customer_Message) && 
 !empty($data->Message_Date) && 
 !empty($data->Message_Time)
){ 
 // set message property values 
 $message->Message_ID = $data->Message_ID;
$message->Customer_Name = $data->Customer_Name;
$message->Customer_Email = $data->Customer_Email;
$message->Customer_Subject = $data->Customer_Subject;
$message->Customer_Message = $data->Customer_Message;
$message->Message_Date = $data->Message_Date;
$message->Message_Time = $data->Message_Time;
 // create the message 
 if($message->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Message was created.")); 
 } 
 // if unable to create the message, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create message.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create message. Data is incomplete.")); } 
?>
