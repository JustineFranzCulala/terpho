<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_allowance.php'; 
// instantiate database and emp_allowance object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$emp_allowance = new Emp_allowance($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query emp_allowance 
$stmt = $emp_allowance->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // emp_allowance array 
 $emp_allowance_arr=array(); 
 $emp_allowance_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $emp_allowance_item=array( 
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
 // set response code - 200 OK 
 http_response_code(200); 
 // show emp_allowance data 
 echo json_encode($emp_allowance_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No emp allowance found.") 
 ); 
} 
?> 
