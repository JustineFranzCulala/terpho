<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/eval_item.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare eval_item object 
$eval_item = new Eval_item($db); 

// set ID property of record to read 
$eval_item->Item_ID = isset($_GET['Item_ID']) ? $_GET['Item_ID'] : die(); 

// read the details of eval_item to be edited 
$eval_item->readOne();

if($eval_item->Criteria_ID!=null){ 
 // create array 
 $eval_item_arr = array( 
"Item_ID" => $eval_item->Item_ID, 
 "Criteria_ID" => $eval_item->Criteria_ID, 
 "Item_Description" => $eval_item->Item_Description
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($eval_item_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user eval_item does not exist 
 echo json_encode(array("message" => "Eval item does not exist.")); 
} 
?> 
