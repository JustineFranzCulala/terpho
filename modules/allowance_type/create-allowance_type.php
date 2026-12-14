<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate allowance_type object 
include_once __DIR__.'/../../backend/models/allowance_type.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$allowance_type = new Allowance_type($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Allowance_ID) && 
 !empty($data->Allowance_Name) && 
 !empty($data->Description) && 
 !empty($data->Amount) && 
 !empty($data->Status) && 
 !empty($data->Remarks) && 
 !empty($data->Created_By) && 
 !empty($data->Date_Created) && 
 !empty($data->Modified_By) && 
 !empty($data->Date_Modified)
){ 
 // set allowance_type property values 
$allowance_type->id = $data->id; 
$allowance_type->Allowance_ID = $data->Allowance_ID; 
$allowance_type->Allowance_Name = $data->Allowance_Name;
$allowance_type->Description = $data->Description; 
$allowance_type->Amount = $data->Amount; 
$allowance_type->Status = $data->Status; 
$allowance_type->Remarks = $data->Remarks; 
$allowance_type->Created_By = $data->Created_By; 
$allowance_type->Date_Created = $data->Date_Created; 
$allowance_type->Modified_By = $data->Modified_By; 
$allowance_type->Date_Modified = $data->Date_Modified; 

 // create the allowance_type 
 if($allowance_type->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Allowance type was created.")); 
 } 
 // if unable to create the allowance_type, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create allowance type.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create allowance type. Data is incomplete.")); } 
?>
