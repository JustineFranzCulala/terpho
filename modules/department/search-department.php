<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/department.php'; 
// instantiate database and department object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$department = new Department($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query department 
$stmt = $department->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // department array 
 $department_arr=array(); 
 $department_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $department_item=array( 
"id" => $id, 
 "Department_ID" => $Department_ID, 
 "Department_Name" => $Department_Name,  
 "Department_Description" => $Department_Description
 ); 
 array_push($department_arr["records"], $department_item); 
 } 
 // set response code - 200 OK 
 http_response_code(200); 
 // show department data 
 echo json_encode($department_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No department found.") 
 ); 
} 
?> 
