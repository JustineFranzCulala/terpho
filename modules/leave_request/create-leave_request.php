<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate leave_request object 
include_once __DIR__.'/../../backend/models/leave_request.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$leave_request = new leave_request($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->LeaveReq_ID) && 
 !empty($data->Employee_ID) && 
 !empty($data->Leave_ID) && 
 !empty($data->Date_Requested) && 
 !empty($data->Date_From) && 
 !empty($data->Date_To) && 
 !empty($data->Time_From) && 
 !empty($data->Time_To) && 
 !empty($data->No_Of_Days) && 
 !empty($data->No_Of_Hours) && 
 !empty($data->Approved_1) && 
 !empty($data->Approved_2) && 
 !empty($data->Status) && 
 !empty($data->Remarks) && 
 !empty($data->Created_By) && 
 !empty($data->Date_Created) && 
 !empty($data->Modified_By) && 
 !empty($data->Date_Modified)
){ 
 // set leave_request property values 
$leave_request->id = $data->id;
$leave_request->LeaveReq_ID = $data->LeaveReq_ID;
$leave_request->Employee_ID = $data->Employee_ID;
$leave_request->Leave_ID = $data->Leave_ID;
$leave_request->Date_Requested = $data->Date_Requested;
$leave_request->Date_From = $data->Date_From;
$leave_request->Date_To = $data->Date_To;
$leave_request->Time_From = $data->Time_From;
$leave_request->Time_To = $data->Time_To;
$leave_request->No_Of_Days = $data->No_Of_Days;
$leave_request->No_Of_Hours = $data->No_Of_Hours;
$leave_request->Approved_1 = $data->Approved_1;
$leave_request->Approved_2 = $data->Approved_2;
$leave_request->Status = $data->Status;
$leave_request->Remarks = $data->Remarks;
$leave_request->Created_By = $data->Created_By;
$leave_request->Date_Created = $data->Date_Created;
$leave_request->Modified_By = $data->Modified_By;
$leave_request->Date_Modified = $data->Date_Modified;
 // create the leave_request 
 if($leave_request->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Leave request was created.")); 
 } 
 // if unable to create the leave_request, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create leave request.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create leave request. Data is incomplete.")); } 
?>
