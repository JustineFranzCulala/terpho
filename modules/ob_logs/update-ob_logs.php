<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/ob_logs.php';

// get database connection
$database = new Database();
$db = $database->getConnection();

// prepare ob logs object
$ob_logs = new Ob_logs($db);

// get id of record to be edited
$data = json_decode(file_get_contents("php://input"));

// set ID property of record to be edited
$ob_logs->id = $data->id;

// set property values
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

// update the record
if($ob_logs->update()){
// set response code - 200 ok
http_response_code(200);

// tell the user
echo json_encode(array("message" => "OB log record was updated."));
}

// if unable to update, tell the user
else{
// set response code - 503 service unavailable
http_response_code(503);

// tell the user
echo json_encode(array("message" => "Unable to update OB log record."));
}
?>