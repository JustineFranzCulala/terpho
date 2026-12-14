<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_type.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and leave_type object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$leave_type = new Leave_type($db); 
// query leave_types 
$stmt = $leave_type->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // leave_type array 
 $leave_type_arr=array(); 
 $leave_type_arr["records"]=array(); 
 $leave_type_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $leave_type=array( 
"id" => $id,
"Leave_ID" => $Leave_ID,
"Leave_Name" => $Leave_Name,
"Leave_Description" => $Leave_Description,
"Employee_Status" => $Employee_Status,
"Status" => $Status,
"Remarks" => $Remarks,
"Created_By" => $Created_By,
"Date_Created" => $Date_Created,
"Modified_By" => $Modified_By,
"Date_Modified" => $Date_Modified
 );
 array_push($leave_type_arr["records"], $leave_type_item); 
 } 
 // include paging 
 $total_rows=$leave_type->count(); 
 $page_url="{$home_url}leave_type/read-paging-leave_type.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $leave_type_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($leave_type_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user leave_types does not exist 
 echo json_encode( 
 array("message" => "No leave type found.") 
 ); 
} 
?> 
