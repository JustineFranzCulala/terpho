<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate applicant_info object 
include_once __DIR__.'/../../backend/models/applicant_info.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$applicant_info = new Applicant_info($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
!empty($data->id) && 
!empty($data->Application_ID) &&
!empty($data->First_Name) && 
!empty($data->Last_Name) && 
!empty($data->Middle_Name) && 
!empty($data->Gender) && 
!empty($data->DOB) && 
!empty($data->Region) && 
!empty($data->Province) && 
!empty($data->Barangay) && 
!empty($data->City) && 
!empty($data->Address) && 
!empty($data->Email_Address) && 
!empty($data->Mobile_Number) && 
!empty($data->Education_Attainment) && 
!empty($data->Work_Availability) && 
!empty($data->Resume) && 
!empty($data->Offer_ID) && 
!empty($data->Date_Applied) && 
!empty($data->Status) && 
!empty($data->Remarks)
){ 
 // set applicant_info property values 
 $applicant_info->id = $data->id; 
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
 // create the applicant_info 
 if($applicant_info->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Applicant info was created.")); 
 } 
 // if unable to create the applicant_info, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create applicant info.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create applicant info. Data is incomplete.")); } 
?>
