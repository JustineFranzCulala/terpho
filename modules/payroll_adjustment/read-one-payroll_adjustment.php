<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payroll_adjustment.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare payroll_adjustment object 
$payroll_adjustment = new Payroll_adjustment($db); 

// set ID property of record to read 
$payroll_adjustment->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$payroll_adjustment->readOne(); 

if($payroll_adjustment->Adjustment_ID!=null){ 
 // create array 
 $payroll_adjustment_arr = array( 
 "id" => $payroll_adjustment->id, 
 "Adjustment_ID" => $payroll_adjustment->Adjustment_ID, 
 "Employee_ID" => $payroll_adjustment->Employee_ID, 
 "Type_of_Adjustment" => $payroll_adjustment->Type_of_Adjustment, 
 "Adjustment_Descriptio" => $payroll_adjustment->Adjustment_Descriptio, 
 "Amount" => $payroll_adjustment->Amount, 
 "Remarks" => $payroll_adjustment->Remarks, 
 "Status" => $payroll_adjustment->Status 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($payroll_adjustment_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Payroll Adjustment record does not exist.")); 
} 
?>