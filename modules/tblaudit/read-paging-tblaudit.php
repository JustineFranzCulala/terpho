<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
// include database and object files
include_once __DIR__.'/../../config/core.php';
include_once __DIR__.'/../../backend/shared/utilities.php';
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/tblaudit.php';
// utilities
$utilities = new Utilities();
// instantiate database and audit object
$database = new Database();
$db = $database->getConnection();
// initialize object
$audit = new Audit($db);
// query audits
$stmt = $audit->readPaging($from_record_num, $records_per_page);
$num = $stmt->rowCount();
// check if more than 0 record found
if($num>0){
 // audit array
 $audit_arr=array();
 $audit_arr["records"]=array();
 $audit_arr["paging"]=array();
 // retrieve our table contents
 // fetch() is faster than fetchAll()
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
 // extract row
 // this will make $row['name'] to
 // just $name only
 extract($row);
 $audit_item=array(
 "id" => $id,
 "User_ID" => $User_ID,
 "Module_Name" => $Module_Name,
 "ActionTaken" => $ActionTaken,
 "Date" => $Date,
 "Time" => $Time,
 "ReferenceID" => $ReferenceID
 );
 array_push($audit_arr["records"], $audit_item);
 }
 // include paging
 $total_rows=$audit->count();
 $page_url="{$home_url}tblaudit/read-paging-tblaudit.php?";
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $audit_arr["paging"]=$paging;
 // set response code - 200 OK
 http_response_code(200);
 // make it json format
 echo json_encode($audit_arr);
}
else{
 // set response code - 404 Not found
 http_response_code(404);
 // tell the user audits does not exist
 echo json_encode(
 array("message" => "No audit records found.")
 );
}
?>