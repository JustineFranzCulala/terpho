<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate tax semi object 
include_once __DIR__.'/../../backend/models/tax_semi.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$tax_semi = new Tax_semi($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Tax_ID) && 
 !empty($data->Salary_From) && 
 !empty($data->Salary_To) && 
 !empty($data->Tax_Rate) && 
 !empty($data->Fix_Tax) && 
 !empty($data->Status) && 
 !empty($data->Remarks) && 
 !empty($data->Created_By) && 
 !empty($data->Date_Created) && 
 !empty($data->Modified_By) && 
 !empty($data->Date_Modified) 
){ 
 // set tax semi property values 
 $tax_semi->id = $data->id; 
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

 // create the tax semi record 
 if($tax_semi->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Tax semi record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create tax semi record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create tax semi record. Data is incomplete.")); 
} 
?>