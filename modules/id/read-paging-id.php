<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/id.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and id object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$id = new Id($db); 
// query ids 
$stmt = $id->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // id array 
 $id_arr=array(); 
 $id_arr["records"]=array(); 
 $id_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $id=array( 
"id" => $id, 
 "Count" => $Count, 
 "Table" => $Table
 );
 array_push($id_arr["records"], $id_item); 
 } 
 // include paging 
 $total_rows=$id->count(); 
 $page_url="{$home_url}id/read-paging-id.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $id_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($id_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user ids does not exist 
 echo json_encode( 
 array("message" => "No id found.") 
 ); 
} 
?> 
