<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate job_offering object 
include_once __DIR__.'/../../backend/models/job_offering.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$job_offering = new Job_offering($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Offer_ID) && 
 !empty($data->Category_ID) && 
 !empty($data->Offer_Name) && 
 !empty($data->Offer_Desc) && 
 !empty($data->Offer_Qty) && 
 !empty($data->Offer_Respon) && 
 !empty($data->Offer_Req) && 
 !empty($data->Status) && 
 !empty($data->Remarks) && 
 !empty($data->Created_By) && 
 !empty($data->Date_Created) && 
 !empty($data->Modified_By) && 
 !empty($data->Date_Modified)
){ 
 // set job_offering property values 
 $job_offering->id = $data->id;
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
 // create the job_offering 
 if($job_offering->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Job offering was created.")); 
 } 
 // if unable to create the job_offering, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create job offering.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create job offering. Data is incomplete.")); } 
?>
