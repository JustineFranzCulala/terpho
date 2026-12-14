<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_de_minimis_rank.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_de_minimis_rank object 
$emp_de_minimis_rank = new Emp_de_minimis_rank($db); 
// get emp_de_minimis_rank id 
$data = json_decode(file_get_contents("php://input")); 
// set emp_de_minimis_rank id to be deleted 
$emp_de_minimis_rank->id = $data->id; 
// delete the emp_de_minimis_rank 
if($emp_de_minimis_rank->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp de minimis rank was deleted.")); 
} 
// if unable to delete the emp_de_minimis_rank 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete emp de minimis rank.")); 
} 
?>
