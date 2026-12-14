<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_request.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and leave_request object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$leave_request = new Leave_request($db); 
// query leave_requests 
$stmt = $leave_request->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // leave_request array 
 $leave_request_arr=array(); 
 $leave_request_arr["records"]=array(); 
 $leave_request_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $leave_request=array( 
"id" => $id,
"LeaveReq_ID" => $LeaveReq_ID,
"Employee_ID" => $Employee_ID,
"Leave_ID" => $Leave_ID,
"Date_Requested" => $Date_Requested,
"Date_From" => $Date_From,
"Date_To" => $Date_To,
"Time_From" => $Time_From,
"Time_To" => $Time_To,
"No_Of_Days" => $No_Of_Days,
"No_Of_Hours" => $No_Of_Hours,
"Approved_1" => $Approved_1,
"Approved_2" => $Approved_2,
"Status" => $Status,
"Remarks" => $Remarks,
"Created_By" => $Created_By,
"Date_Created" => $Date_Created,
"Modified_By" => $Modified_By,
"Date_Modified" => $Date_Modified
 );
 array_push($leave_request_arr["records"], $leave_request_item); 
 } 
 // include paging 
 $total_rows=$leave_request->count(); 
 $page_url="{$home_url}leave_request/read-paging-leave_request.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $leave_request_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($leave_request_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user leave_requests does not exist 
 echo json_encode( 
 array("message" => "No leave request found.") 
 ); 
} 
?> 
