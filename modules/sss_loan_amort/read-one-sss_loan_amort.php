<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/sss_loan_amort.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare sss loan amort object 
$sss_loan_amort = new Sss_loan_amort($db); 

// set ID property of record to read 
$sss_loan_amort->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$sss_loan_amort->readOne(); 

if($sss_loan_amort->SSS_Loan_ID!=null){ 
 // create array 
 $sss_loan_amort_arr = array( 
 "id" => $sss_loan_amort->id, 
 "SSS_Loan_ID" => $sss_loan_amort->SSS_Loan_ID, 
 "Employee_ID" => $sss_loan_amort->Employee_ID, 
 "Payment_Month" => $sss_loan_amort->Payment_Month, 
 "Payment_Year" => $sss_loan_amort->Payment_Year, 
 "Amount_Due" => $sss_loan_amort->Amount_Due, 
 "Due_Date" => $sss_loan_amort->Due_Date, 
 "Status" => $sss_loan_amort->Status 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($sss_loan_amort_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "SSS loan amortization record does not exist.")); 
} 
?>