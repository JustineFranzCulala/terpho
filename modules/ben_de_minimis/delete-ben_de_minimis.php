<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ben_de_minimis.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare ben_de_minimis object 
$ben_de_minimis = new Ben_de_minimis($db); 
// get ben_de_minimis id 
$data = json_decode(file_get_contents("php://input")); 
// set ben_de_minimis id to be deleted 
$ben_de_minimis->id = $data->id; 
// delete the ben_de_minimis 
if($ben_de_minimis->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Ben de minimis was deleted.")); 
} 
// if unable to delete the ben_de_minimis 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete ben de minimis.")); 
} 
?>
