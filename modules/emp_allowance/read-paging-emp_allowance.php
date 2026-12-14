<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_allowance.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and emp_allowance object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$emp_allowance = new Emp_allowance($db); 
// query emp_allowance 
$stmt = $emp_allowance->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // emp_allowance array 
 $emp_allowance_arr=array(); 
 $emp_allowance_arr["records"]=array(); 
 $emp_allowance_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $emp_allowance=array( 
"id" => $id, 
"Employee_ID" => $Employee_ID, 
"Allowance_ID" => $Allowance_ID,
"Status" => $Status, 
"Remarks" => $Remarks, 
"Created_By" => $Created_By, 
"Date_Created" => $Date_Created, 
"Modified_By" => $Modified_By, 
"Date_Modified" => $Date_Modified
 );
 array_push($emp_allowance_arr["records"], $emp_allowance_item); 
 } 
 // include paging 
 $total_rows=$emp_allowance->count(); 
 $page_url="{$home_url}emp_allowance/read-paging-emp_allowance.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $emp_allowance_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($emp_allowance_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user emp_allowance does not exist 
 echo json_encode( 
 array("message" => "No emp_allowance found.") 
 ); 
} 
?> 
