<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payroll_bonuses.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and payroll_bonuses object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$payroll_bonuses = new Payroll_bonuses($db); 

// query records 
$stmt = $payroll_bonuses->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $payroll_bonuses_arr=array(); 
 $payroll_bonuses_arr["records"]=array(); 
 $payroll_bonuses_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $payroll_bonuses_item=array( 
 "id" => $id, 
 "Bonus_ID" => $Bonus_ID, 
 "Employee_ID" => $Employee_ID, 
 "Type_of_Bonus" => $Type_of_Bonus, 
 "Bonus_Description" => $Bonus_Description, 
 "Amount" => $Amount, 
 "Remarks" => $Remarks, 
 "Status" => $Status 
 ); 

 array_push($payroll_bonuses_arr["records"], $payroll_bonuses_item); 
 } 

 // include paging 
 $total_rows=$payroll_bonuses->count(); 
 $page_url="{$home_url}payroll_bonuses/read-paging-payroll-bonuses.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $payroll_bonuses_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($payroll_bonuses_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Payroll Bonus records found.")); 
} 
?>