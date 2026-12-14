<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/pagibig.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and pagibig object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$pagibig = new Pagibig($db); 

// query records 
$stmt = $pagibig->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $pagibig_arr=array(); 
 $pagibig_arr["records"]=array(); 
 $pagibig_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $pagibig_item=array( 
 "id" => $id, 
 "PagIbig_ID" => $PagIbig_ID, 
 "Salary_From" => $Salary_From, 
 "Salary_To" => $Salary_To, 
 "Employer_Share_Rate" => $Employer_Share_Rate, 
 "Employee_Share_Rate" => $Employee_Share_Rate, 
 "Maximum_Fund" => $Maximum_Fund, 
 "Status" => $Status, 
 "Remarks" => $Remarks, 
 "Created_By" => $Created_By, 
 "Date_Created" => $Date_Created, 
 "Modified_By" => $Modified_By, 
 "Date_Modified" => $Date_Modified 
 ); 

 array_push($pagibig_arr["records"], $pagibig_item); 
 } 

 // include paging 
 $total_rows=$pagibig->count(); 
 $page_url="{$home_url}pagibig/read-paging-pagibig.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $pagibig_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($pagibig_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No PagIbig records found.")); 
} 
?>