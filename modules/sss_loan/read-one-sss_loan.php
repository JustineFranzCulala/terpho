<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/sss_loan.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare sss loan object 
$sss_loan = new Sss_loan($db); 

// set ID property of record to read 
$sss_loan->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$sss_loan->readOne(); 

if($sss_loan->SSS_Loan_ID!=null){ 
 // create array 
 $sss_loan_arr = array( 
 "id" => $sss_loan->id, 
 "SSS_Loan_ID" => $sss_loan->SSS_Loan_ID, 
 "Employee_ID" => $sss_loan->Employee_ID, 
 "Loan_App_No" => $sss_loan->Loan_App_No, 
 "Loan_Amount" => $sss_loan->Loan_Amount, 
 "Net_Proceeds" => $sss_loan->Net_Proceeds, 
 "Date_From" => $sss_loan->Date_From, 
 "Date_To" => $sss_loan->Date_To, 
 "Monthly_Amortization" => $sss_loan->Monthly_Amortization, 
 "Status" => $sss_loan->Status 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($sss_loan_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "SSS loan record does not exist.")); 
} 
?>