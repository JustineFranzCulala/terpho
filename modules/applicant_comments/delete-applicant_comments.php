<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/applicant_comments.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare applicant_comment object 
$applicant_comments = new Applicant_comments($db); 
// get applicant_comments id 
$data = json_decode(file_get_contents("php://input")); 
// set applicant_comments id to be deleted 
$applicant_comments->id = $data->id; 
// delete the applicant_comment 
if($applicant_comments->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "applicant comment was deleted.")); 
} 
// if unable to delete the applicant_comments 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete applicant comment.")); 
} 
?>
