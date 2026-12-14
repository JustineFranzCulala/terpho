<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/requirement_checklist.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare requirement_checklist object 
$requirement_checklist = new Requirement_checklist($db); 

// set ID property of record to read 
$requirement_checklist->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$requirement_checklist->readOne(); 

if($requirement_checklist->Requirement_Name!=null){ 
 // create array 
 $requirement_checklist_arr = array( 
 "id" => $requirement_checklist->id, 
 "Requirement_List_ID" => $requirement_checklist->Requirement_List_ID, 
 "Requirement_Name" => $requirement_checklist->Requirement_Name, 
 "Remarks" => $requirement_checklist->Remarks 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($requirement_checklist_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Requirement checklist record does not exist.")); 
} 
?>