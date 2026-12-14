<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/position.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and position object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$position = new Position($db); 

// query records 
$stmt = $position->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $position_arr=array(); 
 $position_arr["records"]=array(); 
 $position_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $position_item=array( 
 "id" => $id, 
 "Position_ID" => $Position_ID, 
 "Position_Name" => $Position_Name, 
 "Position_Description" => $Position_Description, 
 "Department_ID" => $Department_ID, 
 "Position_Classification" => $Position_Classification 
 ); 

 array_push($position_arr["records"], $position_item); 
 } 

 // include paging 
 $total_rows=$position->count(); 
 $page_url="{$home_url}position/read-paging-position.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $position_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($position_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Position records found.")); 
} 
?>