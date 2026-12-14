<?php

// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");



// get database connection
include_once __DIR__.'/../../config/database.php';
// instantiate overtime object
include_once __DIR__.'/../../backend/models/overtime.php';

$database = new Database();
$db = $database->getConnection();
$overtime = new Overtime($db);
// get posted data
$data = json_decode(file_get_contents("php://input"));
// make sure data is not empty
if(
!empty($data->id) &&
!empty($data->Overtime_ID) &&
!empty($data->Employee_ID) &&
!empty($data->Type_Of_OT) &&
!empty($data->Date_Requested) &&
!empty($data->Log_In_Date) &&
!empty($data->Time_In) &&       
!empty($data->Log_Out_Date) &&
!empty($data->Time_Out) &&
!empty($data->Total_Hours) &&
!empty($data->Overtime_Pay) &&
!empty($data->Overtime_Status) &&
!empty($data->Remarks) &&
!empty($data->Attachment) &&
!empty($data->Approval_1) &&
!empty($data->Approval_2) &&
!empty($data->Ordinary) &&
!empty($data->Restday) &&
!empty($data->Special_Holiday) &&
!empty($data->Regular_Holiday)
){
// set overtime property values
$overtime->id = $data->id;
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

// create the overtime record
if($overtime->create()){
// set response code - 201 created
http_response_code(201);

// tell the user
echo json_encode(array("message" => "Overtime record was created."));
}

// if unable to create, tell the user
else{

// set response code - 503 service unavailable
http_response_code(503);

// tell the user
echo json_encode(array("message" => "Unable to create Overtime record."));
}
}

// tell the user data is incomplete
else{
// set response code - 400 bad request
http_response_code(400);
// tell the user
echo json_encode(array("message" => "Unable to create Overtime record. Data is incomplete."));
}
?> 