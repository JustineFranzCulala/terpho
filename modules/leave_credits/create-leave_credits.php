<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate leave_credits object 
include_once __DIR__.'/../../backend/models/leave_credits.php'; 
$database = new Database();
$db = $database->getConnection(); 
$leave_credits = new Leave_credits($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Employee_ID) && 
 !empty($data->Paid_Time_Off) && 
 !empty($data->Sick_Leave) && 
 !empty($data->Maternity_Leave) && 
 !empty($data->Paternity_Leave) && 
 !empty($data->Parental_Leave) && 
 !empty($data->Rehabilitation_Leave) && 
 !empty($data->Status) && 
 !empty($data->Remarks) && 
 !empty($data->Created_By) && 
 !empty($data->Date_Created) && 
 !empty($data->Modified_By) && 
 !empty($data->Date_Modified)
){ 
 // set leave_credits property values 
$leave_credits->id = $data->id;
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
 // create the leave_credits 
 if($leave_credits->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Leave credits was created.")); 
 } 
 // if unable to create the leave_credits, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create leave credits.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create leave_credits. Data is incomplete.")); } 
?>
