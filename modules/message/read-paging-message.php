<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/message.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and message object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$message = new Message($db); 
// query messages 
$stmt = $message->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // message array 
 $message_arr=array(); 
 $message_arr["records"]=array(); 
 $message_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $message=array( 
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
 // include paging 
 $total_rows=$message->count(); 
 $page_url="{$home_url}message/read-paging-message.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $message_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($message_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user messages does not exist 
 echo json_encode( 
 array("message" => "No message found.") 
 ); 
} 
?> 
