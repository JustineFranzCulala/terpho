<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/sss.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and sss object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$sss = new Sss($db); 

// query records 
$stmt = $sss->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $sss_arr=array(); 
 $sss_arr["records"]=array(); 
 $sss_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $sss_item=array( 
 "id" => $id, 
 "SSS_ID" => $SSS_ID, 
 "Salary_From" => $Salary_From, 
 "Salary_To" => $Salary_To, 
 "Employer_Reg_SSS" => $Employer_Reg_SSS, 
 "Employer_Provident" => $Employer_Provident, 
 "Employer_Compensation" => $Employer_Compensation, 
 "Employee_Reg_SSS" => $Employee_Reg_SSS, 
 "Employee_Provident" => $Employee_Provident, 
 "Employee_Compensation" => $Employee_Compensation 
 ); 

 array_push($sss_arr["records"], $sss_item); 
 } 

 // include paging 
 $total_rows=$sss->count(); 
 $page_url="{$home_url}sss/read-paging-sss.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $sss_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($sss_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No SSS records found.")); 
} 
?>