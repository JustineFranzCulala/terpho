<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/payroll_bonuses.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare payroll_bonuses object 
$payroll_bonuses = new Payroll_bonuses($db); 

// set ID property of record to read 
$payroll_bonuses->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$payroll_bonuses->readOne(); 

if($payroll_bonuses->Bonus_ID!=null){ 
 // create array 
 $payroll_bonuses_arr = array( 
 "id" => $payroll_bonuses->id, 
 "Bonus_ID" => $payroll_bonuses->Bonus_ID, 
 "Employee_ID" => $payroll_bonuses->Employee_ID, 
 "Type_of_Bonus" => $payroll_bonuses->Type_of_Bonus, 
 "Bonus_Description" => $payroll_bonuses->Bonus_Description, 
 "Amount" => $payroll_bonuses->Amount, 
 "Remarks" => $payroll_bonuses->Remarks, 
 "Status" => $payroll_bonuses->Status 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($payroll_bonuses_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Payroll Bonus record does not exist.")); 
} 
?>