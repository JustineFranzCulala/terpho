<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_break.php'; 
// instantiate database and emp_break object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$emp_break = new Emp_break($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query emp_breaks 
$stmt = $emp_break->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // emp_breaks array 
 $emp_break_arr=array(); 
 $emp_break_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $emp_break_item=array( 
"id" => $id, 
"Employee_ID" => $Employee_ID, 
"Attendance_Date_In" => $Attendance_Date_In,  
"Break_Date_Out" => $Break_Date_Out,  
"Break_Out_Time" => $Break_Out_Time,  
"Break_Date_In" => $Break_Date_In,  
"Break_In_Time" => $Break_In_Time,  
"Total_Hours" => $Total_Hours,  
"Remarks" => $Remarks
 ); 
 array_push($emp_break_arr["records"], $emp_break_item); 
 } 
 // set response code - 200 OK 
 http_response_code(200); 
 // show emp_breaks data 
 echo json_encode($emp_break_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No emp break found.") 
 ); 
} 
?> 
