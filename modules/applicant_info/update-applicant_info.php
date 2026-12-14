<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/applicant_info.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare applicant_info object 
$applicant_info = new Applicant_info($db); 
// get id of applicant_info to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of applicant_info to be edited 
$applicant_info->id = $data->id; 
// set applicant_info property values 
$applicant_info->Application_ID = $data->Application_ID; 
$applicant_info->First_Name = $data->First_Name; 
$applicant_info->Last_Name = $data->Last_Name; 
$applicant_info->Middle_Name = $data->Middle_Name; 
$applicant_info->Gender = $data->Gender; 
$applicant_info->DOB = $data->DOB; 
$applicant_info->Region = $data->Region; 
$applicant_info->Province = $data->Province; 
$applicant_info->Barangay = $data->Barangay; 
$applicant_info->City = $data->City; 
$applicant_info->Address = $data->Address; 
$applicant_info->Email_Address = $data->Email_Address; 
$applicant_info->Mobile_Number = $data->Mobile_Number; 
$applicant_info->Education_Attainment = $data->Education_Attainment; 
$applicant_info->Work_Availability = $data->Work_Availability; 
$applicant_info->Resume = $data->Resume; 
$applicant_info->Offer_ID = $data->Offer_ID; 
$applicant_info->Date_Applied = $data->Date_Applied; 
$applicant_info->Status = $data->Status; 
$applicant_info->Remarks = $data->Remarks; 
// update the applicant_info 
if($applicant_info->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Applicant info was updated.")); 
} 
// if unable to update the applicant_info, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update applicant info.")); 
} 
?> 
