<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/ob_logs.php';

// instantiate database and ob logs object
$database = new Database();
$db = $database->getConnection();

// initialize object
$ob_logs = new Ob_logs($db);

// query ob logs
$stmt = $ob_logs->readall();
$num = $stmt->rowCount();

// check if more than 0 record found
if($num>0){

// ob logs array
$ob_logs_arr=array();
$ob_logs_arr["records"]=array();

// retrieve our table contents
// fetch() is faster than fetchAll()
// http://stackoverflow.com/questions/2770630/pdofetchall-vs-fetch-in-a-loop
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
// extract row
// this will make $row['name'] to
// just $name only
extract($row);

$ob_logs_item=array(
"id" => $id,
"OB_ID" => $OB_ID,
"Employee_ID" => $Employee_ID,
"Attendance_Date_In" => $Attendance_Date_In,
"Log_In_Date" => $Log_In_Date,
"Log_In_Time" => $Log_In_Time,
"Log_Out_Date" => $Log_Out_Date,
"Log_Out_Time" => $Log_Out_Time,
"Log_In_Remarks" => $Log_In_Remarks,
"Log_Out_Remarks" => $Log_Out_Remarks,
"Status" => $Status,
"Remarks" => $Remarks
);

array_push($ob_logs_arr["records"], $ob_logs_item);
}

// set response code - 200 OK
http_response_code(200);

// show ob logs data in json format
echo json_encode($ob_logs_arr);
}

else{

// set response code - 404 Not found
http_response_code(404);

// tell no ob logs found
echo json_encode(
array("message" => "No OB log records found.")
);
}

?>