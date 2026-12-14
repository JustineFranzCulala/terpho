<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate ben_de_minimis object 
include_once __DIR__.'/../../backend/models/ben_de_minimis.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$ben_de_minimis = new Ben_de_minimis($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->De_Minimis_ID) && 
 !empty($data->Rice_Subsidy) && 
 !empty($data->Clothing_Allowance) && 
 !empty($data->Laundry_Allowance) && 
 !empty($data->Medical_Allowance) && 
 !empty($data->Maximum_Benefits)
){ 
 // set ben_de_minimis property values 
$ben_de_minimis->id = $data->id; 
$ben_de_minimis->De_Minimis_ID = $data->De_Minimis_ID; 
$ben_de_minimis->Rice_Subsidy = $data->Rice_Subsidy;
$ben_de_minimis->Clothing_Allowance = $data->Clothing_Allowance; 
$ben_de_minimis->Laundry_Allowance = $data->Laundry_Allowance; 
$ben_de_minimis->Medical_Allowance = $data->Medical_Allowance; 
$ben_de_minimis->Maximum_Benefits = $data->Maximum_Benefits; 

 // create the ben_de_minimis 
 if($ben_de_minimis->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Ben de minimis was created.")); 
 } 
 // if unable to create the ben_de_minimis, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create ben de minimis.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create ben de minimis. Data is incomplete.")); } 
?>
