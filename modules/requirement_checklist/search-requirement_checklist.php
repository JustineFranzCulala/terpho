<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/requirement_checklist.php'; 

// instantiate database and requirement_checklist object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$requirement_checklist = new Requirement_checklist($db); 

// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 

// query records 
$stmt = $requirement_checklist->search($keywords); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $requirement_checklist_arr=array(); 
 $requirement_checklist_arr["records"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $requirement_checklist_item=array( 
 "id" => $id, 
 "Requirement_List_ID" => $Requirement_List_ID, 
 "Requirement_Name" => $Requirement_Name, 
 "Remarks" => $Remarks 
 ); 

 array_push($requirement_checklist_arr["records"], $requirement_checklist_item); 
 } 

 // set response code - 200 OK 
 http_response_code(200); 

 // show data 
 echo json_encode($requirement_checklist_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Requirement checklist records found.")); 
} 
?>