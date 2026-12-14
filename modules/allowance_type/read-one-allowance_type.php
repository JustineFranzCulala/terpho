<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/allowance_type.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare allowance_type object 
$allowance_type = new Allowance_type($db); 

// set ID property of record to read 
$allowance_type->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of allowance_type to be edited 
$allowance_type->readOne();

if($allowance_type->Allowance_ID!=null){ 
 // create array 
 $allowance_type = array( 
"id" =>  $allowance_type->id,
"Allowance_ID" => $allowance_type->Allowance_ID,
"Allowance_Name" => $allowance_type->Allowance_Name,
"Description" => $allowance_type->Description,
"Amount" => $allowance_type->Amount,
"Status" => $allowance_type->Status,
"Remarks" => $allowance_type->Remarks,
"Created_By" => $allowance_type->Created_By,
"Date_Created" => $allowance_type->Date_Created,
"Modified_By" => $allowance_type->Modified_By,
"Date_Modified" => $allowance_type->Date_Modified
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($allowance_type_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user allowance_type does not exist 
 echo json_encode(array("message" => "Allowance type does not exist.")); 
} 
?> 
