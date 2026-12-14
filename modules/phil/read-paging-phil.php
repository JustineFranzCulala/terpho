<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/phil.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and phil object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$phil = new Phil($db); 

// query records 
$stmt = $phil->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $phil_arr=array(); 
 $phil_arr["records"]=array(); 
 $phil_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $phil_item=array( 
 "id" => $id, 
 "PhilHealth_ID" => $PhilHealth_ID, 
 "Salary_From" => $Salary_From, 
 "Salary_To" => $Salary_To, 
 "Employer_Share_Rate" => $Employer_Share_Rate, 
 "Employee_Share_Rate" => $Employee_Share_Rate, 
 "Status" => $Status, 
 "Remarks" => $Remarks, 
 "Created_By" => $Created_By, 
 "Date_Created" => $Date_Created, 
 "Modified_By" => $Modified_By, 
 "Date_Modified" => $Date_Modified 
 ); 

 array_push($phil_arr["records"], $phil_item); 
 } 

 // include paging 
 $total_rows=$phil->count(); 
 $page_url="{$home_url}phil/read-paging-phil.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $phil_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($phil_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Phil records found.")); 
} 
?>