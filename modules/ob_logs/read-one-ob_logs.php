<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Credentials: true");
header('Content-Type: application/json');

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/ob_logs.php';

// get database connection
$database = new Database();
$db = $database->getConnection();

// prepare ob logs object
$ob_logs = new Ob_logs($db);

// set ID property of record to read
$ob_logs->id = isset($_GET['id']) ? $_GET['id'] : die();

// read details of ob log record
$ob_logs->readOne();

if($ob_logs->OB_ID!=null){
// create array
$ob_logs_arr = array(
"id" => $ob_logs->id,
"OB_ID" => $ob_logs->OB_ID,
"Employee_ID" => $ob_logs->Employee_ID,
"Attendance_Date_In" => $ob_logs->Attendance_Date_In,
"Log_In_Date" => $ob_logs->Log_In_Date,
"Log_In_Time" => $ob_logs->Log_In_Time,
"Log_Out_Date" => $ob_logs->Log_Out_Date,
"Log_Out_Time" => $ob_logs->Log_Out_Time,
"Log_In_Remarks" => $ob_logs->Log_In_Remarks,
"Log_Out_Remarks" => $ob_logs->Log_Out_Remarks,
"Status" => $ob_logs->Status,
"Remarks" => $ob_logs->Remarks
);

// set response code - 200 OK
http_response_code(200);

// make it json format
echo json_encode($ob_logs_arr);
}

else{
// set response code - 404 Not found
http_response_code(404);

// tell the user record does not exist
echo json_encode(array("message" => "OB log record does not exist."));
}
?>