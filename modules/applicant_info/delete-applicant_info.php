<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/applicant_info.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare applicant_info object 
$applicant_info = new Applicant_info($db); 
// get applicant_info id 
$data = json_decode(file_get_contents("php://input")); 
// set applicant_info id to be deleted 
$applicant_info->id = $data->id; 
// delete the applicant_info 
if($applicant_info->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Applicant info was deleted.")); 
} 
// if unable to delete the applicant_info 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete applicant info.")); 
} 
?>
