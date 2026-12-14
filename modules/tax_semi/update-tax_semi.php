<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/tax_semi.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare tax semi object 
$tax_semi = new Tax_semi($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$tax_semi->id = $data->id; 

// set property values 
$tax_semi->Tax_ID = $data->Tax_ID; 
$tax_semi->Salary_From = $data->Salary_From; 
$tax_semi->Salary_To = $data->Salary_To; 
$tax_semi->Tax_Rate = $data->Tax_Rate; 
$tax_semi->Fix_Tax = $data->Fix_Tax; 
$tax_semi->Status = $data->Status; 
$tax_semi->Remarks = $data->Remarks; 
$tax_semi->Created_By = $data->Created_By; 
$tax_semi->Date_Created = $data->Date_Created; 
$tax_semi->Modified_By = $data->Modified_By; 
$tax_semi->Date_Modified = $data->Date_Modified; 

// update the record 
if($tax_semi->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Tax semi record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update tax semi record.")); 
} 
?>