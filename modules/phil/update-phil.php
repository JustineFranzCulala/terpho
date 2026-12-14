<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/phil.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare phil object 
$phil = new Phil($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$phil->id = $data->id; 

// set property values 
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

// update the record 
if($phil->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Phil record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update Phil record.")); 
} 
?>