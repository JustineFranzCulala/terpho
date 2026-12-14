<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/department.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and department object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$department = new Department($db); 
// query department 
$stmt = $department->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // accodepartmentunt array 
 $department_arr=array(); 
 $department_arr["records"]=array(); 
 $department_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $department=array( 
"id" => $id, 
 "Department_ID" => $Department_ID, 
 "Department_Name" => $Department_Name,  
 "Department_Description" => $Department_Description
 );
 array_push($department_arr["records"], $department_item); 
 } 
 // include paging 
 $total_rows=$department->count(); 
 $page_url="{$home_url}department/read-paging-department.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $department_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($department_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user department does not exist 
 echo json_encode( 
 array("message" => "No department found.") 
 ); 
} 
?> 
