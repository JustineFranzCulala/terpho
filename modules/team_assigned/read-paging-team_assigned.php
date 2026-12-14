<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/team-assigned.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and team assigned object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$team_assigned = new Team_assigned($db); 

// query records 
$stmt = $team_assigned->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $team_assigned_arr=array(); 
 $team_assigned_arr["records"]=array(); 
 $team_assigned_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $team_assigned_item=array( 
 "id" => $id, 
 "Employee_ID" => $Employee_ID, 
 "Team_ID" => $Team_ID 
 ); 

 array_push($team_assigned_arr["records"], $team_assigned_item); 
 } 

 // include paging 
 $total_rows=$team_assigned->count(); 
 $page_url="{$home_url}team_assigned/read-paging-team_assigned.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $team_assigned_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($team_assigned_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No team assigned records found.")); 
} 
?>
