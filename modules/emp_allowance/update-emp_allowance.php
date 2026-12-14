<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_allowance.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_allowance object 
$emp_allowance = new Emp_allowance($db); 
// get id of emp_allowance to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of emp_allowance to be edited 
$emp_allowance->id = $data->id; 
// set emp_allowance property values 
$emp_allowance->Employee_ID = $data->Employee_ID; 
$emp_allowance->Allowance_ID = $data->Allowance_ID;
$emp_allowance->Status = $data->Status; 
$emp_allowance->Remarks = $data->Remarks; 
$emp_allowance->Created_By = $data->Created_By; 
$emp_allowance->Date_Created = $data->Date_Created; 
$emp_allowance->Modified_By = $data->Modified_By; 
$emp_allowance->Date_Modified = $data->Date_Modified; 
// update the emp_allowance 
if($emp_allowance->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp allowance was updated.")); 
} 
// if unable to update the emp_allowance, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update emp allowance.")); 
} 
?> 
