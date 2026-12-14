<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_attend.php'; 
// instantiate database and emp_attend object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$emp_attend = new Emp_attend($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query emp_attend 
$stmt = $emp_attend->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // emp_attend array 
 $emp_attend_arr=array(); 
 $emp_attend_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $emp_attend_item=array( 
"Employee_ID" => $Employee_ID, 
 "Log_In_Day" => $Log_In_Day, 
 "Log_In_Date" => $Log_In_Date, 
 "Log_In_Time" => $Log_In_Time, 
 "Log_Out_Date" => $Log_Out_Date, 
 "Log_Out_Time" => $Log_Out_Time, 
 "No_Hours_Late" => $No_Hours_Late, 
 "No_Hours_UT" => $No_Hours_UT, 
 "No_Hours_Work" => $No_Hours_Work, 
 "Log_Status" => $Log_Status, 
 "Work_Hour" => $Work_Hour, 
 "Work_Hour_Remarks" => $Work_Hour_Remarks, 
 "In_Remarks" => $In_Remarks, 
 "Out_Remarks" => $Out_Remarks
 ); 
 array_push($emp_attend_arr["records"], $emp_attend_item); 
 } 
 // set response code - 200 OK 
 http_response_code(200); 
 // show emp_attend data 
 echo json_encode($emp_attend_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No emp attend found.") 
 ); 
} 
?> 
