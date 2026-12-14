<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/pag_loan.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare pag_loan object 
$pag_loan = new Pag_loan($db); 

// set ID property of record to read 
$pag_loan->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$pag_loan->readOne(); 

if($pag_loan->PagIbig_Loan_ID!=null){ 
 // create array 
 $pag_loan_arr = array( 
 "id" => $pag_loan->id, 
 "PagIbig_Loan_ID" => $pag_loan->PagIbig_Loan_ID, 
 "Employee_ID" => $pag_loan->Employee_ID, 
 "Loan_App_No" => $pag_loan->Loan_App_No, 
 "Loan_Amount" => $pag_loan->Loan_Amount, 
 "Loan_Value" => $pag_loan->Loan_Value, 
 "Date_From" => $pag_loan->Date_From, 
 "Date_To" => $pag_loan->Date_To, 
 "Monthly_Amortization" => $pag_loan->Monthly_Amortization, 
 "Status" => $pag_loan->Status 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($pag_loan_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "PagIbig Loan record does not exist.")); 
} 
?>