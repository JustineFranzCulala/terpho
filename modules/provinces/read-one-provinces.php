<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/provinces.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare provinces object 
$provinces = new Provinces($db); 

// set ID property of record to read 
$provinces->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$provinces->readOne(); 

if($provinces->Prov_Code!=null){ 
 // create array 
 $provinces_arr = array( 
 "id" => $provinces->id, 
 "Prov_Code" => $provinces->Prov_Code, 
 "Prov_Desc" => $provinces->Prov_Desc 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($provinces_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Provinces record does not exist.")); 
} 
?>