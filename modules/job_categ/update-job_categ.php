<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/job_categ.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare job_categ object 
$job_categ = new Job_categ($db); 
// get id of job_categ to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of job_categ to be edited 
$job_categ->id = $data->id; 
// set job_categ property values 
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
// update the job_categ 
if($job_categ->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Job categ was updated.")); 
} 
// if unable to update the job_categ, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update job_categ.")); 
} 
?> 
