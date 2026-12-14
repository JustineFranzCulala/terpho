<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate leave_type object 
include_once __DIR__.'/../../backend/models/leave_type.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$leave_type = new Leave_type($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Leave_ID) && 
 !empty($data->Leave_Name) && 
 !empty($data->Leave_Description) && 
 !empty($data->Employee_Status) && 
 !empty($data->Status) && 
 !empty($data->Remarks) && 
 !empty($data->Created_By) && 
 !empty($data->Date_Created) && 
 !empty($data->Modified_By) && 
 !empty($data->Date_Modified)
){ 
 // set leave_type property values 
 $leave_type->id = $data->id;
$leave_type->Leave_ID = $data->Leave_ID;
$leave_type->Leave_Name = $data->Leave_Name;
$leave_type->Leave_Description = $data->Leave_Description;
$leave_type->Employee_Status = $data->Employee_Status;
$leave_type->Status = $data->Status;
$leave_type->Remarks = $data->Remarks;
$leave_type->Created_By = $data->Created_By;
$leave_type->Date_Created = $data->Date_Created;
$leave_type->Modified_By = $data->Modified_By;
$leave_type->Date_Modified = $data->Date_Modified;
 // create the leave_type 
 if($leave_type->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Leave type was created.")); 
 } 
 // if unable to create the leave_type, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create leave type.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create leave_type. Data is incomplete.")); } 
?>
