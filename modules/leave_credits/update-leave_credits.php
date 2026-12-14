<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_credits.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare leave_credits object 
$leave_credits = new Leave_credits($db); 
// get id of leave_credits to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of leave_credits to be edited 
$leave_credits->id = $data->id; 
// set leave_credits property values 
$leave_credits->Employee_ID = $data->Employee_ID;
$leave_credits->Paid_Time_Off = $data->Paid_Time_Off;
$leave_credits->Sick_Leave = $data->Sick_Leave;
$leave_credits->Maternity_Leave = $data->Maternity_Leave;
$leave_credits->Paternity_Leave = $data->Paternity_Leave;
$leave_credits->Parental_Leave = $data->Parental_Leave;
$leave_credits->Rehabilitation_Leave = $data->Rehabilitation_Leave;
$leave_credits->Status = $data->Status;
$leave_credits->Remarks = $data->Remarks;
$leave_credits->Created_By = $data->Created_By;
$leave_credits->Date_Created = $data->Date_Created;
$leave_credits->Modified_By = $data->Modified_By;
$leave_credits->Date_Modified = $data->Date_Modified;
// update the leave_credits 
if($leave_credits->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Leave credits was updated.")); 
} 
// if unable to update the leave_credits, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update leave credits.")); 
} 
?> 
