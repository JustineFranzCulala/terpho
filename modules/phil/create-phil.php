<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate phil object 
include_once __DIR__.'/../../backend/models/phil.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$phil = new Phil($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->PhilHealth_ID) && 
 !empty($data->Salary_From) && 
 !empty($data->Salary_To) && 
 !empty($data->Employer_Share_Rate) && 
 !empty($data->Employee_Share_Rate) && 
 !empty($data->Status) && 
 !empty($data->Remarks) && 
 !empty($data->Created_By) && 
 !empty($data->Date_Created) && 
 !empty($data->Modified_By) && 
 !empty($data->Date_Modified) 
){ 
 // set phil property values 
 $phil->id = $data->id; 
 $phil->PhilHealth_ID = $data->PhilHealth_ID; 
 $phil->Salary_From = $data->Salary_From; 
 $phil->Salary_To = $data->Salary_To; 
 $phil->Employer_Share_Rate = $data->Employer_Share_Rate; 
 $phil->Employee_Share_Rate = $data->Employee_Share_Rate; 
 $phil->Status = $data->Status; 
 $phil->Remarks = $data->Remarks; 
 $phil->Created_By = $data->Created_By; 
 $phil->Date_Created = $data->Date_Created; 
 $phil->Modified_By = $data->Modified_By; 
 $phil->Date_Modified = $data->Date_Modified; 

 // create the phil record 
 if($phil->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Phil record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Phil record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Phil record. Data is incomplete.")); 
} 
?>