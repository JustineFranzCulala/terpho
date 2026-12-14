<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/applicant_comments.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare applicant_comments object 
$applicant_comments = new Applicant_comments($db); 
// get id of applicant_comments to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of applicant_comments to be edited 
$applicant_comments->id = $data->id; 
// set applicant_comments property values 
$applicant_comments->Application_ID = $data->Application_ID; 
$applicant_comments->Comment_ID = $data->Comment_ID;
$applicant_comments->Application_Stage = $data->Application_Stage; 
$applicant_comments->Stage_Comment = $data->Stage_Comment; 
// update the applicant_comments 
if($applicant_comments->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Applicant comment was updated.")); 
} 
// if unable to update the applicant_comments, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update applicant comment.")); 
} 
?> 
