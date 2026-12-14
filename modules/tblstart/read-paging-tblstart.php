<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
// include database and object files
include_once __DIR__.'/../../config/core.php';
include_once __DIR__.'/../../backend/shared/utilities.php';
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/tblstart.php';
// utilities
$utilities = new Utilities();
// instantiate database and start object
$database = new Database();
$db = $database->getConnection();
// initialize object
$start = new Start($db);
// query starts
$stmt = $start->readPaging($from_record_num, $records_per_page);
$num = $stmt->rowCount();
// check if more than 0 record found
if($num>0){
 // start array
 $start_arr=array();
 $start_arr["records"]=array();
 $start_arr["paging"]=array();
 // retrieve our table contents
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
 extract($row);
 $start_item=array(
 "ID" => $ID,
 "Status" => $Status
 );
 array_push($start_arr["records"], $start_item);
 }
 // include paging
 $total_rows=$start->count();
 $page_url="{$home_url}tblstart/read-paging-tblstart.php?";
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $start_arr["paging"]=$paging;
 // set response code - 200 OK
 http_response_code(200);
 // make it json format
 echo json_encode($start_arr);
}
else{
 // set response code - 404 Not found
 http_response_code(404);
 // tell the user starts does not exist
 echo json_encode(
 array("message" => "No start records found.")
 );
}
?>