<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/overtime.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare overtime object 
$overtime = new Overtime($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$overtime->id = $data->id; 

// set property values 
$overtime->Type_Of_OT = $data->Type_Of_OT; 
$overtime->Overtime_ID = $data->Overtime_ID; 
$overtime->Employee_ID = $data->Employee_ID; 
$overtime->Date_Requested = $data->Date_Requested; 
$overtime->Log_In_Date = $data->Log_In_Date; 
$overtime->Time_In = $data->Time_In; 
$overtime->Log_Out_Date = $data->Log_Out_Date; 
$overtime->Time_Out = $data->Time_Out; 
$overtime->Total_Hours = $data->Total_Hours; 
$overtime->Overtime_Pay = $data->Overtime_Pay; 
$overtime->Overtime_Status = $data->Overtime_Status; 
$overtime->Remarks = $data->Remarks; 
$overtime->Attachment = $data->Attachment; 
$overtime->Approval_1 = $data->Approval_1; 
$overtime->Approval_2 = $data->Approval_2; 
$overtime->Ordinary = $data->Ordinary; 
$overtime->Restday = $data->Restday; 
$overtime->Special_Holiday = $data->Special_Holiday; 
$overtime->Regular_Holiday = $data->Regular_Holiday; 

// update the record 
if($overtime->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Overtime record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update Overtime record.")); 
} 
?>