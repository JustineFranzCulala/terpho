<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/job_categ.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare job_categ object 
$job_categ = new job_categ($db); 

// set ID property of record to read 
$job_categ->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of job_categ to be edited 
$job_categ->readOne();

if($job_categ->Category_ID!=null){ 
 // create array 
 $job_categ_arr = array( 
"id" => $job_categ->id,
"Category_ID" => $job_categ->Category_ID,
"Job_Name" => $job_categ->Job_Name,
"Job_Description" => $job_categ->Job_Description,
"Department_ID" => $job_categ->Department_ID,
"Status" => $job_categ->Status,
"Remarks" => $job_categ->Remarks,
"Created_By" => $job_categ->Created_By,
"Date_Created" => $job_categ->Date_Created,
"Modified_By" => $job_categ->Modified_By,
"Date_Modified" => $job_categ->Date_Modified,
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($job_categ_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user job_categ does not exist 
 echo json_encode(array("message" => "Job categ does not exist.")); 
} 
?> 
