<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/violations_class.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$violation_class = new Violations_class($db); 

// query records 
$stmt = $violation_class->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 $violation_class_arr=array(); 
 $violation_class_arr["records"]=array(); 
 $violation_class_arr["paging"]=array(); 

 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $violation_class_item=array( 
 "id" => $id, 
 "Offense_Class_ID" => $Offense_Class_ID, 
 "Offense_Class_Code" => $Offense_Class_Code, 
 "Offense_Class_Description" => $Offense_Class_Description, 
 "Offense_Class_Period" => $Offense_Class_Period 
 ); 

 array_push($violation_class_arr["records"], $violation_class_item); 
 } 

 // include paging 
 $total_rows=$violation_class->count(); 
 $page_url="{$home_url}violations_class/read-paging-violations_class.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $violation_class_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($violation_class_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user not found 
 echo json_encode(array("message" => "No violation classes found.")); 
} 
?>