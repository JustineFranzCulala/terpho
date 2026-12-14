<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payroll_period.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare payroll_period object 
$payroll_period = new Payroll_period($db); 

// set ID property of record to read 
$payroll_period->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$payroll_period->readOne(); 

if($payroll_period->Payroll_ID!=null){ 
 // create array 
 $payroll_period_arr = array( 
 "id" => $payroll_period->id, 
 "Payroll_ID" => $payroll_period->Payroll_ID, 
 "Payroll_Month" => $payroll_period->Payroll_Month, 
 "Payroll_Year" => $payroll_period->Payroll_Year, 
 "Cut_Off_Period" => $payroll_period->Cut_Off_Period, 
 "Credit_Date" => $payroll_period->Credit_Date, 
 "Date_From" => $payroll_period->Date_From, 
 "Date_To" => $payroll_period->Date_To, 
 "Status" => $payroll_period->Status 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($payroll_period_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Payroll Period record does not exist.")); 
} 
?>
