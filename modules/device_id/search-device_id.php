<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/device_id.php'; 
// instantiate database and device_id object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$device_id = new Device_id($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query device_id 
$stmt = $device_id->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // device_id array 
 $device_id_arr=array(); 
 $device_id_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $device_id_item=array( 
"id" => $id, 
 "Device_ID" => $Device_ID, 
 "Employee_ID" => $Employee_ID
 ); 
 array_push($device_id_arr["records"], $device_id_item); 
 } 
 // set response code - 200 OK 
 http_response_code(200); 
 // show device_id data 
 echo json_encode($device_id_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No device ID found.") 
 ); 
} 
?> 
