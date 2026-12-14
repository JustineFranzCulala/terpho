<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate tax object 
include_once __DIR__.'/../../backend/models/tax.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$tax = new Tax($db); 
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
 // set tax property values 
 $tax->id = $data->id; 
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
 // create the tax record 
 if($tax->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Tax record was created.")); 
 } 
 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create tax record.")); 
 } 
} 
// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create tax record. Data is incomplete.")); 
} 
?>