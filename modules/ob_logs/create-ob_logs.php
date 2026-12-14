<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// get database connection
include_once __DIR__.'/../../config/database.php';

// instantiate ob logs object
include_once __DIR__.'/../../backend/models/ob_logs.php';

$database = new Database();
$db = $database->getConnection();

$ob_logs = new Ob_logs($db);

// get posted data
$data = json_decode(file_get_contents("php://input"));

// make sure data is not empty
if(
!empty($data->id) &&
!empty($data->OB_ID) &&
!empty($data->Employee_ID) &&
!empty($data->Attendance_Date_In) &&
!empty($data->Log_In_Date) &&
!empty($data->Log_In_Time) &&
!empty($data->Log_Out_Date) && 
!empty($data->Log_Out_Time) &&
!empty($data->Log_In_Remarks) &&
!empty($data->Log_Out_Remarks) &&
!empty($data->Status) &&
!empty($data->Remarks)
){

// set ob logs property values
$ob_logs->id = $data->id;
$ob_logs->OB_ID = $data->OB_ID;
$ob_logs->Employee_ID = $data->Employee_ID;
$ob_logs->Attendance_Date_In = $data->Attendance_Date_In;
$ob_logs->Log_In_Date = $data->Log_In_Date;
$ob_logs->Log_In_Time = $data->Log_In_Time;
$ob_logs->Log_Out_Date = $data->Log_Out_Date;
$ob_logs->Log_Out_Time = $data->Log_Out_Time;
$ob_logs->Log_In_Remarks = $data->Log_In_Remarks;
$ob_logs->Log_Out_Remarks = $data->Log_Out_Remarks;
$ob_logs->Status = $data->Status;
$ob_logs->Remarks = $data->Remarks;

// create the ob log record
if($ob_logs->create()){
// set response code - 201 created
http_response_code(201);

// tell the user
echo json_encode(array("message" => "OB log record was created."));
}

// if unable to create, tell the user
else{
// set response code - 503 service unavailable
http_response_code(503);

// tell the user
echo json_encode(array("message" => "Unable to create OB log record."));
}
}

// tell the user data is incomplete
else{
// set response code - 400 bad request
http_response_code(400);

// tell the user
echo json_encode(array("message" => "Unable to create OB log record. Data is incomplete."));
}
?>