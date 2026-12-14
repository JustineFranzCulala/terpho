<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_type.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and emp_type object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$emp_type = new Emp_type($db); 
// query emp_types 
$stmt = $emp_type->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // emp_type array 
 $emp_type_arr=array(); 
 $emp_type_arr["records"]=array(); 
 $emp_type_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $emp_type=array( 
"id" => $id, 
 "Employee_Type_ID" => $Employee_Type_ID, 
 "Employee_Type_Name" => $Employee_Type_Name, 
 "Employee_Type_Description" => $Employee_Type_Description
 );
 array_push($emp_type_arr["records"], $emp_type_item); 
 } 
 // include paging 
 $total_rows=$emp_type->count(); 
 $page_url="{$home_url}emp_type/read-paging-emp_type.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $emp_type_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($emp_type_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user emp_types does not exist 
 echo json_encode( 
 array("message" => "No emp type found.") 
 ); 
} 
?> 
