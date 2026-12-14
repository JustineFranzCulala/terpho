<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payroll_period.php'; 

// instantiate database and payroll_period object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$payroll_period = new Payroll_period($db); 

// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 

// query records 
$stmt = $payroll_period->search($keywords); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $payroll_period_arr=array(); 
 $payroll_period_arr["records"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $payroll_period_item=array( 
 "id" => $id, 
 "Payroll_ID" => $Payroll_ID, 
 "Payroll_Month" => $Payroll_Month, 
 "Payroll_Year" => $Payroll_Year, 
 "Cut_Off_Period" => $Cut_Off_Period, 
 "Credit_Date" => $Credit_Date, 
 "Date_From" => $Date_From, 
 "Date_To" => $Date_To, 
 "Status" => $Status 
 ); 

 array_push($payroll_period_arr["records"], $payroll_period_item); 
 } 

 // set response code - 200 OK 
 http_response_code(200); 

 // show data 
 echo json_encode($payroll_period_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Payroll Period records found.")); 
} 
?>