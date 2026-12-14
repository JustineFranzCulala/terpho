<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/message.php'; 
// instantiate database and message object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$message = new Message($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query messages 
$stmt = $message->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // messages array 
 $message_arr=array(); 
 $message_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $message_item=array( 
"Message_ID" => $Message_ID,
"Customer_Name" => $Customer_Name,
"Customer_Email" => $Customer_Email,
"Customer_Subject" => $Customer_Subject,
"Customer_Message" => $Customer_Message,
"Message_Date" => $Message_Date,
"Message_Time" => $Message_Time
 ); 
 array_push($message_arr["records"], $message_item); 
 } 
 // set response code - 200 OK 
 http_response_code(200); 
 // show messages data 
 echo json_encode($message_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No message found.") 
 ); 
} 
?> 
