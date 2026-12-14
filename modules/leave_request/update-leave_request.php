<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_request.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare leave_request object 
$leave_request = new Leave_request($db); 
// get id of leave_request to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of leave_request to be edited 
$leave_request->id = $data->id; 
// set leave_request property values 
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
// update the leave_request 
if($leave_request->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Leave request was updated.")); 
} 
// if unable to update the leave_request, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update leave request.")); 
} 
?> 
