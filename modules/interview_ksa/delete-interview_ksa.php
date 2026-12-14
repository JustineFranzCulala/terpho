<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/interview_ksa.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare interview_ksa object 
$interview_ksa = new Interview_ksa($db); 
// get interview_ksa id 
$data = json_decode(file_get_contents("php://input")); 
// set interview_ksa id to be deleted 
$interview_ksa->Employee_ID = $data->Employee_ID; 
// delete the interview_ksa 
if($interview_ksa->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Interview ksa was deleted.")); 
} 
// if unable to delete the interview_ksa 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete interview ksa.")); 
} 
?>
