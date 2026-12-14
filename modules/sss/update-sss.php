<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/sss.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare sss object 
$sss = new Sss($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$sss->id = $data->id; 

// set property values 
$sss->SSS_ID = $data->SSS_ID; 
$sss->Salary_From = $data->Salary_From; 
$sss->Salary_To = $data->Salary_To; 
$sss->Employer_Reg_SSS = $data->Employer_Reg_SSS; 
$sss->Employer_Provident = $data->Employer_Provident; 
$sss->Employer_Compensation = $data->Employer_Compensation; 
$sss->Employee_Reg_SSS = $data->Employee_Reg_SSS; 
$sss->Employee_Provident = $data->Employee_Provident; 
$sss->Employee_Compensation = $data->Employee_Compensation; 

// update the record 
if($sss->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "SSS record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update SSS record.")); 
} 
?>