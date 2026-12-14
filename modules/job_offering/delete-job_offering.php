<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/job_offering.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare job_offering object 
$job_offering = new Job_offering($db); 
// get job_offering id 
$data = json_decode(file_get_contents("php://input")); 
// set job_offering id to be deleted 
$job_offering->id = $data->id; 
// delete the job_offering 
if($job_offering->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Job offering was deleted.")); 
} 
// if unable to delete the job_offering 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete job offering.")); 
} 
?>
