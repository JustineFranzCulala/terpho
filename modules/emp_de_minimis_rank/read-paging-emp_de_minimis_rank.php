<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_de_minimis_rank.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and emp_de_minimis_rank object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$emp_de_minimis_rank = new Emp_de_minimis_rank($db); 
// query emp_de_minimis_rank 
$stmt = $emp_de_minimis_rank->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // emp_de_minimis_rank array 
 $emp_de_minimis_rank_arr=array(); 
 $emp_de_minimis_rank_arr["records"]=array(); 
 $emp_de_minimis_rank_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $emp_de_minimis_rank=array( 
"id" => $id, 
"Emp_De_Minimis_ID" => $Emp_De_Minimis_ID, 
"Salary_From" => $Salary_From,
"Salary_To" => $Salary_To,
"Rice_Subsidy" => $Rice_Subsidy,  
"Clothing_Allowance" => $Clothing_Allowance, 
"Laundry_Allowance" => $Laundry_Allowance, 
"Medical_Allowance" => $Medical_Allowance, 
"Gross_Benefits" => $Gross_Benefits, 
"Non_Taxable_Benefits" => $Non_Taxable_Benefits
 );
 array_push($emp_de_minimis_rank_arr["records"], $emp_de_minimis_rank_item); 
 } 
 // include paging 
 $total_rows=$emp_de_minimis_rank->count(); 
 $page_url="{$home_url}emp_de_minimis_rank/read-paging-emp_de_minimis_rank.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $emp_de_minimis_rank_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($emp_de_minimis_rank_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user emp_de_minimis_rank does not exist 
 echo json_encode( 
 array("message" => "No emp de minimis rank found.") 
 ); 
} 
?> 
