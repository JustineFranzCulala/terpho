<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate payroll_adjustment object 
include_once __DIR__.'/../../backend/models/payroll_adjustment.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$payroll_adjustment = new Payroll_adjustment($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
!empty($data->id) && 
!empty($data->Adjustment_ID) && 
!empty($data->Employee_ID) && 
!empty($data->Amount) &&
!empty($data->Type_of_Adjustment) &&
!empty($data->Adjustment_Descriptio) &&
!empty($data->Remarks) &&
!empty($data->Status)
){ 
 // set payroll_adjustment property values 
 $payroll_adjustment->id = $data->id; 
 $payroll_adjustment->Adjustment_ID = $data->Adjustment_ID; 
 $payroll_adjustment->Employee_ID = $data->Employee_ID; 
 $payroll_adjustment->Type_of_Adjustment = $data->Type_of_Adjustment; 
 $payroll_adjustment->Adjustment_Descriptio = $data->Adjustment_Descriptio; 
 $payroll_adjustment->Amount = $data->Amount; 
 $payroll_adjustment->Remarks = $data->Remarks; 
 $payroll_adjustment->Status = $data->Status; 

 // create the payroll_adjustment record 
 if($payroll_adjustment->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Payroll Adjustment record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Payroll Adjustment record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Payroll Adjustment record. Data is incomplete.")); 
} 
?>