<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate job_categ object 
include_once __DIR__.'/../../backend/models/job_categ.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$job_categ = new Job_categ($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Category_ID) && 
 !empty($data->Job_Name) && 
 !empty($data->Job_Description) && 
 !empty($data->Department_ID) && 
 !empty($data->Status) && 
 !empty($data->Remarks) && 
 !empty($data->Created_By) && 
 !empty($data->Date_Created) && 
 !empty($data->Modified_By) && 
 !empty($data->Date_Modified)
){ 
 // set job_categ property values 
 $job_categ->id = $data->id;
$job_categ->Category_ID = $data->Category_ID;
$job_categ->Job_Name = $data->Job_Name;
$job_categ->Job_Description = $data->Job_Description;
$job_categ->Department_ID = $data->Department_ID;
$job_categ->Status = $data->Status;
$job_categ->Remarks = $data->Remarks;
$job_categ->Created_By = $data->Created_By;
$job_categ->Date_Created = $data->Date_Created;
$job_categ->Modified_By = $data->Modified_By;
$job_categ->Date_Modified = $data->Date_Modified;
 // create the job_categ 
 if($job_categ->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Job categ was created.")); 
 } 
 // if unable to create the job_categ, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create job categ.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create job categ. Data is incomplete.")); } 
?>
