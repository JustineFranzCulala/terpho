<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/tax.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare tax object 
$tax = new Tax($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$tax->id = $data->id; 

// set property values 
$tax->Tax_ID = $data->Tax_ID; 
$tax->Salary_From = $data->Salary_From; 
$tax->Salary_To = $data->Salary_To; 
$tax->Tax_Rate = $data->Tax_Rate; 
$tax->Fix_Tax = $data->Fix_Tax; 
$tax->Status = $data->Status; 
$tax->Remarks = $data->Remarks; 
$tax->Created_By = $data->Created_By; 
$tax->Date_Created = $data->Date_Created; 
$tax->Modified_By = $data->Modified_By; 
$tax->Date_Modified = $data->Date_Modified; 

// update the record 
if($tax->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Tax record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update tax record.")); 
} 
?>