<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payroll_adjustment.php'; 

// instantiate database and payroll_adjustment object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$payroll_adjustment = new Payroll_adjustment($db); 

// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 

// query records 
$stmt = $payroll_adjustment->search($keywords); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $payroll_adjustment_arr=array(); 
 $payroll_adjustment_arr["records"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $payroll_adjustment_item=array( 
 "id" => $id, 
 "Adjustment_ID" => $Adjustment_ID, 
 "Employee_ID" => $Employee_ID, 
 "Type_of_Adjustment" => $Type_of_Adjustment, 
 "Adjustment_Descriptio" => $Adjustment_Descriptio, 
 "Amount" => $Amount, 
 "Remarks" => $Remarks, 
 "Status" => $Status 
 ); 

 array_push($payroll_adjustment_arr["records"], $payroll_adjustment_item); 
 } 

 // set response code - 200 OK 
 http_response_code(200); 

 // show data 
 echo json_encode($payroll_adjustment_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Payroll Adjustment records found.")); 
} 
?>