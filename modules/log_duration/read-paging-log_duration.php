<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/log_duration.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and log_duration object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$log_duration = new Log_duration($db); 
// query log_durations 
$stmt = $log_duration->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // log_duration array 
 $log_duration_arr=array(); 
 $log_duration_arr["records"]=array(); 
 $log_duration_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $log_duration=array( 
"id" => $id, 
 "Employee_ID" => $Employee_ID, 
 "Log_In_Date" => $Log_In_Date, 
 "Log_In_Time" => $Log_In_Time
 );
 array_push($log_duration_arr["records"], $log_duration_item); 
 } 
 // include paging 
 $total_rows=$log_duration->count(); 
 $page_url="{$home_url}log_duration/read-paging-log_duration.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $log_duration_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($log_duration_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user log_durations does not exist 
 echo json_encode( 
 array("message" => "No log duration found.") 
 ); 
} 
?> 
