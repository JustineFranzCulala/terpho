<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/holiday.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and holiday object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$holiday = new Holiday($db); 
// query holiday 
$stmt = $holiday->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // holiday array 
 $holiday_arr=array(); 
 $holiday_arr["records"]=array(); 
 $holiday_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $holiday=array( 
"id" => $id, 
"Holiday_ID" => $Holiday_ID, 
"Holiday_Date" => $Holiday_Date,
"Holiday_Name" => $Holiday_Name, 
"Holiday_Description" => $Holiday_Description, 
"Holiday_Rate" => $Holiday_Rate
 );
 array_push($holiday_arr["records"], $holiday_item); 
 } 
 // include paging 
 $total_rows=$holiday->count(); 
 $page_url="{$home_url}holiday/read-paging-holiday.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $holiday_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($holiday_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user holiday does not exist 
 echo json_encode( 
 array("message" => "No holiday found.") 
 ); 
} 
?> 
