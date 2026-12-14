<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/supervisor.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and supervisor object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$supervisor = new Supervisor($db); 

// query records 
$stmt = $supervisor->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $supervisor_arr=array(); 
 $supervisor_arr["records"]=array(); 
 $supervisor_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $supervisor_item=array( 
 "id" => $id, 
 "Supervisor_ID" => $Supervisor_ID, 
 "Employee_ID" => $Employee_ID 
 ); 

 array_push($supervisor_arr["records"], $supervisor_item); 
 } 

 // include paging 
 $total_rows=$supervisor->count(); 
 $page_url="{$home_url}supervisor/read-paging_supervisor.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $supervisor_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($supervisor_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No supervisor records found.")); 
} 
?>