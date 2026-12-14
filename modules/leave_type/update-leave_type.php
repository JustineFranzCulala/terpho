<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_type.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare leave_type object 
$leave_type = new Leave_type($db); 
// get id of leave_type to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of leave_type to be edited 
$leave_type->id = $data->id; 
// set leave_type property values 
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
// update the leave_type 
if($leave_type->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Leave type was updated.")); 
} 
// if unable to update the leave_type, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update leave type.")); 
} 
?> 
