<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/tax.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and tax object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$tax = new Tax($db); 

// query records 
$stmt = $tax->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $tax_arr=array(); 
 $tax_arr["records"]=array(); 
 $tax_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $tax_item=array( 
 "id" => $id, 
 "Tax_ID" => $Tax_ID, 
 "Salary_From" => $Salary_From, 
 "Salary_To" => $Salary_To, 
 "Tax_Rate" => $Tax_Rate, 
 "Fix_Tax" => $Fix_Tax, 
 "Status" => $Status, 
 "Remarks" => $Remarks, 
 "Created_By" => $Created_By, 
 "Date_Created" => $Date_Created, 
 "Modified_By" => $Modified_By, 
 "Date_Modified" => $Date_Modified 
 ); 

 array_push($tax_arr["records"], $tax_item); 
 } 

 // include paging 
 $total_rows=$tax->count(); 
 $page_url="{$home_url}tax/read-paging-tax.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $tax_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($tax_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No tax records found.")); 
} 
?>