<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/card_id.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and card_id object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$card_id = new Card_id($db); 
// query card_id 
$stmt = $card_id->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // card_id array 
 $card_id_arr=array(); 
 $card_id_arr["records"]=array(); 
 $card_id_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $card_id=array( 
"id" => $id, 
"Card_ID" => $Card_ID, 
"Employee_ID" => $Employee_ID,
"Tag_No" => $Tag_No
 );
 array_push($card_id_arr["records"], $card_id_item); 
 } 
 // include paging 
 $total_rows=$card_id->count(); 
 $page_url="{$home_url}card_id/read-paging-card_id.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $card_id_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($card_id_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user card_id does not exist 
 echo json_encode( 
 array("message" => "No card ID found.") 
 ); 
} 
?> 
