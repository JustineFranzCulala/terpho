<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate provinces object 
include_once __DIR__.'/../../backend/models/provinces.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$provinces = new Provinces($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Prov_Code) && 
 !empty($data->Prov_Desc) 
){ 
 // set provinces property values 
 $provinces->id = $data->id; 
 $provinces->Prov_Code = $data->Prov_Code; 
 $provinces->Prov_Desc = $data->Prov_Desc; 

 // create the provinces record 
 if($provinces->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Provinces record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Provinces record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Provinces record. Data is incomplete.")); 
} 
?>