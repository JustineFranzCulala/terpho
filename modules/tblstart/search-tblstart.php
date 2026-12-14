<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
// include database and object files
include_once __DIR__.'/../../config/core.php';
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/tblstart.php';
// instantiate database and start object
$database = new Database();
$db = $database->getConnection();
// initialize object
$start = new Start($db);
// get keywords
$keywords=isset($_GET["s"]) ? $_GET["s"] : "";
// query starts
$stmt = $start->search($keywords);
$num = $stmt->rowCount();
// check if more than 0 record found
if($num>0){
 // starts array
 $start_arr=array();
 $start_arr["records"]=array();
 // retrieve our table contents
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
 extract($row);
 $start_item=array(
 "ID" => $ID,
 "Status" => $Status
 );
 array_push($start_arr["records"], $start_item);
 }
 // set response code - 200 OK
 http_response_code(200);
 // show starts data
 echo json_encode($start_arr);
}
else{
 // set response code - 404 Not found
 http_response_code(404);
 // tell the user no starts found
 echo json_encode(
 array("message" => "No start records found.")
 );
}
?>