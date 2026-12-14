<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/job_offering.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare job_offering object 
$job_offering = new Job_offering($db); 

// set ID property of record to read 
$job_offering->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of job_offering to be edited 
$job_offering->readOne();

if($job_offering->Offer_ID!=null){ 
 // create array 
 $job_offering_arr = array( 
"id" => $job_offering->id,
"Offer_ID" => $job_offering->Offer_ID,
"Category_ID" => $job_offering->Category_ID,
"Offer_Name" => $job_offering->Offer_Name,
"Offer_Desc" => $job_offering->Offer_Desc,
"Offer_Qty" => $job_offering->Offer_Qty,
"Offer_Respon" => $job_offering->Offer_Respon,
"Offer_Req" => $job_offering->Offer_Req,
"Status" => $job_offering->Status,
"Remarks" => $job_offering->Remarks,
"Created_By" => $job_offering->Created_By,
"Date_Created" => $job_offering->Date_Created,
"Modified_By" => $job_offering->Modified_By,
"Date_Modified" => $job_offering->Date_Modified
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($job_offering_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user job_offering does not exist 
 echo json_encode(array("message" => "Job offering does not exist.")); 
} 
?> 
