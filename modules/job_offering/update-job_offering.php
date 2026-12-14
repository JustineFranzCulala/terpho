<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/job_offering.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare job_offering object 
$job_offering = new Job_offering($db); 
// get id of job_offering to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of job_offering to be edited 
$job_offering->id = $data->id; 
// set job_offering property values 
$job_offering->Offer_ID = $data->Offer_ID;
$job_offering->Category_ID = $data->Category_ID;
$job_offering->Offer_Name = $data->Offer_Name;
$job_offering->Offer_Desc = $data->Offer_Desc;
$job_offering->Offer_Qty = $data->Offer_Qty;
$job_offering->Offer_Respon = $data->Offer_Respon;
$job_offering->Offer_Req = $data->Offer_Req;
$job_offering->Status = $data->Status;
$job_offering->Remarks = $data->Remarks;
$job_offering->Created_By = $data->Created_By;
$job_offering->Date_Created = $data->Date_Created;
$job_offering->Modified_By = $data->Modified_By;
$job_offering->Date_Modified = $data->Date_Modified;
// update the job_offering 
if($job_offering->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Job offering was updated.")); 
} 
// if unable to update the job_offering, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update job offering.")); 
} 
?> 
