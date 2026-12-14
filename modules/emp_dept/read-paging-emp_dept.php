<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_dept.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and emp_dept object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$emp_dept = new Emp_dept($db); 
// query emp_depts 
$stmt = $emp_dept->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // emp_dept array 
 $emp_dept_arr=array(); 
 $emp_dept_arr["records"]=array(); 
 $emp_dept_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $emp_dept=array( 
"id" => $id, 
 "Employee_ID" => $Employee_ID, 
 "Department_ID" => $Department_ID, 
 "Position_ID" => $Position_ID, 
 "Room_ID" => $Room_ID, 
 "Deployment_Date" => $Deployment_Date, 
 "Deployment_Status" => $Deployment_Status
 );
 array_push($emp_dept_arr["records"], $emp_dept_item); 
 } 
 // include paging 
 $total_rows=$emp_dept->count(); 
 $page_url="{$home_url}emp_dept/read-paging-emp_dept.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $emp_dept_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($emp_dept_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user emp_depts does not exist 
 echo json_encode( 
 array("message" => "No emp dept found.") 
 ); 
} 
?> 
