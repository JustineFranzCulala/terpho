<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate sss object 
include_once __DIR__.'/../../backend/models/sss.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$sss = new Sss($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->SSS_ID) && 
 !empty($data->Salary_From) && 
 !empty($data->Salary_To) && 
 !empty($data->Employer_Reg_SSS) && 
 !empty($data->Employer_Provident) && 
 !empty($data->Employer_Compensation) && 
 !empty($data->Employee_Reg_SSS) && 
 !empty($data->Employee_Provident) && 
 !empty($data->Employee_Compensation) 
){ 
 // set sss property values 
 $sss->id = $data->id; 
 $sss->SSS_ID = $data->SSS_ID; 
 $sss->Salary_From = $data->Salary_From; 
 $sss->Salary_To = $data->Salary_To; 
 $sss->Employer_Reg_SSS = $data->Employer_Reg_SSS; 
 $sss->Employer_Provident = $data->Employer_Provident; 
 $sss->Employer_Compensation = $data->Employer_Compensation; 
 $sss->Employee_Reg_SSS = $data->Employee_Reg_SSS; 
 $sss->Employee_Provident = $data->Employee_Provident; 
 $sss->Employee_Compensation = $data->Employee_Compensation; 

 // create the sss record 
 if($sss->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "SSS record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create SSS record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create SSS record. Data is incomplete.")); 
} 
?>