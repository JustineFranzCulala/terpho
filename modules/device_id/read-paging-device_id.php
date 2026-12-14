<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/device_id.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and device_id object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$device_id = new Device_id($db); 
// query device_id 
$stmt = $device_id->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // device_id array 
 $device_id_arr=array(); 
 $device_id_arr["records"]=array(); 
 $device_id_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $device_id=array( 
"id" => $id, 
 "Device_ID" => $Device_ID, 
 "Employee_ID" => $Employee_ID
 );
 array_push($device_id_arr["records"], $device_id_item); 
 } 
 // include paging 
 $total_rows=$device_id->count(); 
 $page_url="{$home_url}device_id/read-paging-device_id.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $device_id_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($device_id_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user device_id does not exist 
 echo json_encode( 
 array("message" => "No device ID found.") 
 ); 
} 
?> 
