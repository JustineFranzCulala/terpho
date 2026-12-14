<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate applicant_comments object 
include_once __DIR__.'/../../backend/models/applicant_comments.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$applicant_comments = new Applicant_comments($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
!empty($data->id) && 
!empty($data->Application_ID) && 
!empty($data->Comment_ID) && 
!empty($data->Application_Stage) && 
!empty($data->Stage_Comment)
){ 
 // set applicant_comments property values 
$applicant_comments->id = $data->id; 
$applicant_comments->Application_ID = $data->Application_ID; 
$applicant_comments->Comment_ID = $data->Comment_ID; 
$applicant_comments->Application_Stage = $data->Application_Stage; 
$applicant_comments->Stage_Comment = $data->Stage_Comment; 
 // create the applicant_comments 
 if($applicant_comments->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Applicant comment was created.")); 
 } 
 // if unable to create the applicant_comments, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create applicant comments.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create applicant comment. Data is incomplete.")); } 
?>
