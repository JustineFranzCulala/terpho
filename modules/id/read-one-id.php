<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/id.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare id object 
$id = new Id($db); 

// set ID property of record to read 
$id->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of id to be edited 
$id->readOne();

if($id->Count!=null){ 
 // create array 
 $id_arr = array( 
"id" =>  $id->id,
"Count" => $id->Count,
"Table" => $id->Table
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($id_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user id does not exist 
 echo json_encode(array("message" => "Id does not exist.")); 
} 
?> 
