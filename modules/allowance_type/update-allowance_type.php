<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/allowance_type.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare allowance_type object 
$allowance_type = new Allowance_type($db); 
// get id of allowance_type to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of allowance_type to be edited 
$allowance_type->id = $data->id; 
// set allowance_type property values 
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
// update the allowance_type 
if($allowance_type->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Allowance type was updated.")); 
} 
// if unable to update the allowance_type, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update allowance type.")); 
} 
?> 
