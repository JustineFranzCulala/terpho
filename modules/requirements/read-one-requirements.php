<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/requirements.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare requirements object 
$requirements = new Requirements($db); 

// set ID property of record to read 
$requirements->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$requirements->readOne(); 

if($requirements->Requirement_Name!=null){ 
 // create array 
 $requirements_arr = array( 
 "id" => $requirements->id, 
 "Requirement_ID" => $requirements->Requirement_ID, 
 "Employee_ID" => $requirements->Employee_ID, 
 "Requirement_Name" => $requirements->Requirement_Name, 
 "Attachment" => $requirements->Attachment, 
 "Requirement_List_ID" => $requirements->Requirement_List_ID 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($requirements_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Requirements record does not exist.")); 
} 
?>