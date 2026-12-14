<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/pagibig.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare pagibig object 
$pagibig = new Pagibig($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$pagibig->id = $data->id; 

// set property values 
$pagibig->PagIbig_ID = $data->PagIbig_ID; 
$pagibig->Salary_From = $data->Salary_From; 
$pagibig->Salary_To = $data->Salary_To; 
$pagibig->Employer_Share_Rate = $data->Employer_Share_Rate; 
$pagibig->Employee_Share_Rate = $data->Employee_Share_Rate; 
$pagibig->Maximum_Fund = $data->Maximum_Fund; 
$pagibig->Status = $data->Status; 
$pagibig->Remarks = $data->Remarks; 
$pagibig->Created_By = $data->Created_By; 
$pagibig->Date_Created = $data->Date_Created; 
$pagibig->Modified_By = $data->Modified_By; 
$pagibig->Date_Modified = $data->Date_Modified; 

// update the record 
if($pagibig->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "PagIbig record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update PagIbig record.")); 
} 
?>
