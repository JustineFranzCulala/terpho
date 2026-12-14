<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/applicant_info.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare applicant_info object 
$applicant_info = new Applicant_info($db); 

// set ID property of record to read 
$applicant_info->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of applicant_info to be edited 
$applicant_info->readOne();

if($applicant_info->Application_ID!=null){ 
 // create array 
 $applicant_info_arr = array( 
"id" => $applicant_info->id,
"Application_ID" => $applicant_info->Application_ID,
"First_Name" => $applicant_info->First_Name,
"Last_Name" => $applicant_info->Last_Name,
"Middle_Name" => $applicant_info->Middle_Name,
"Gender" => $applicant_info->Gender,
"DOB" => $applicant_info->DOB,
"Region" => $applicant_info->Region,
"Province" => $applicant_info->Province,
"Barangay" => $applicant_info->Barangay,
"City" => $applicant_info->City,
"Address" => $applicant_info->Address,
"Email_Address" => $applicant_info->Email_Address,
"Mobile_Number" => $applicant_info->Mobile_Number,
"Education_Attainment" => $applicant_info->Education_Attainment,
"Work_Availability" => $applicant_info->Work_Availability,
"Resume" => $applicant_info->Resume,
"Offer_ID" => $applicant_info->Offer_ID,
"Date_Applied" => $applicant_info->Date_Applied,
"Status" => $applicant_info->Status,
"Remarks" => $applicant_info->Remarks
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($applicant_info_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user applicant_info does not exist 
 echo json_encode(array("message" => "Applicant info does not exist.")); 
} 
?> 
