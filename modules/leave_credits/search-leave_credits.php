<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_credits.php'; 
// instantiate database and leave_credits object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$leave_credits = new Leave_credits($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query leave_creditss 
$stmt = $leave_credits->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // leave_creditss array 
 $leave_credits_arr=array(); 
 $leave_credits_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $leave_credits_item=array( 
"id" => $id,
"Employee_ID" => $Employee_ID,
"Paid_Time_Off" => $Paid_Time_Off,
"Sick_Leave" => $Sick_Leave,
"Maternity_Leave" => $Maternity_Leave,
"Paternity_Leave" => $Paternity_Leave,
"Parental_Leave" => $Parental_Leave,
"Rehabilitation_Leave" => $Rehabilitation_Leave,
"Status" => $Status,
"Remarks" => $Remarks,
"Created_By" => $Created_By,
"Date_Created" => $Date_Created,
"Modified_By" => $Modified_By,
"Date_Modified" => $Date_Modified
 ); 
 array_push($leave_credits_arr["records"], $leave_credits_item); 
 } 
 // set response code - 200 OK 
 http_response_code(200); 
 // show leave_creditss data 
 echo json_encode($leave_credits_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No leave credits found.") 
 ); 
} 
?> 
