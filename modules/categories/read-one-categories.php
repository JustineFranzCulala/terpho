<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/categories.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare categories object 
$categories = new Categories($db); 

// set ID property of record to read 
$categories->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of categories to be edited 
$categories->readOne();

if($categories->category!=null){ 
 // create array 
 $categories_arr = array( 
"id" =>  $categories->id,
"category" => $categories->category
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($categories_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user categories does not exist 
 echo json_encode(array("message" => "Category does not exist.")); 
} 
?> 
