<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ben_de_minimis.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare ben_de_minimis object 
$ben_de_minimis = new Ben_de_minimis($db); 
// get id of ben_de_minimis to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of ben_de_minimis to be edited 
$ben_de_minimis->id = $data->id; 
// set ben_de_minimis property values 
$ben_de_minimis->De_Minimis_ID = $data->De_Minimis_ID; 
$ben_de_minimis->Rice_Subsidy = $data->Rice_Subsidy;
$ben_de_minimis->Clothing_Allowance = $data->Clothing_Allowance; 
$ben_de_minimis->Laundry_Allowance = $data->Laundry_Allowance; 
$ben_de_minimis->Medical_Allowance = $data->Medical_Allowance; 
$ben_de_minimis->Maximum_Benefits = $data->Maximum_Benefits; 
// update the ben_de_minimis 
if($ben_de_minimis->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Ben de minimis was updated.")); 
} 
// if unable to update the ben_de_minimis, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update ben de minimis.")); 
} 
?> 
