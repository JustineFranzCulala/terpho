<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate emp_allowance object 
include_once __DIR__.'/../../backend/models/emp_allowance.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$emp_allowance = new Emp_allowance($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Employee_ID) && 
 !empty($data->Allowance_ID) && 
 !empty($data->Status) && 
 !empty($data->Remarks) && 
 !empty($data->Created_By) && 
 !empty($data->Date_Created) && 
 !empty($data->Modified_By) && 
 !empty($data->Date_Modified)
){ 
 // set emp_allowance property values 
$emp_allowance->id = $data->id; 
$emp_allowance->Employee_ID = $data->Employee_ID; 
$emp_allowance->Allowance_ID = $data->Allowance_ID; 
$emp_allowance->Status = $data->Status; 
$emp_allowance->Remarks = $data->Remarks; 
$emp_allowance->Created_By = $data->Created_By; 
$emp_allowance->Date_Created = $data->Date_Created; 
$emp_allowance->Modified_By = $data->Modified_By; 
$emp_allowance->Date_Modified = $data->Date_Modified; 
 // create the emp_allowance 
 if($emp_allowance->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Emp allowance was created.")); 
 } 
 // if unable to create the emp_allowance, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp allowance.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp allowance. Data is incomplete.")); } 
?>
