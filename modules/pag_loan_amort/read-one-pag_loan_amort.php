<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/pag_loan_amort.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare pag_loan_amort object 
$pag_loan_amort = new Pag_loan_amort($db); 

// set ID property of record to read 
$pag_loan_amort->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$pag_loan_amort->readOne(); 

if($pag_loan_amort->PagIbig_Loan_ID!=null){ 
 // create array 
 $pag_loan_amort_arr = array( 
 "id" => $pag_loan_amort->id, 
 "PagIbig_Loan_ID" => $pag_loan_amort->PagIbig_Loan_ID, 
 "Employee_ID" => $pag_loan_amort->Employee_ID, 
 "Payment_Month" => $pag_loan_amort->Payment_Month, 
 "Payment_Year" => $pag_loan_amort->Payment_Year, 
 "Amount_Due" => $pag_loan_amort->Amount_Due, 
 "Due_Date" => $pag_loan_amort->Due_Date, 
 "Status" => $pag_loan_amort->Status 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($pag_loan_amort_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "PagIbig Loan Amortization record does not exist.")); 
} 
?>