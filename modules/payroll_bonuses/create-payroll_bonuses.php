<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate payroll_bonuses object 
include_once __DIR__.'/../../backend/models/payroll_bonuses.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$payroll_bonuses = new Payroll_bonuses($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
!empty($data->id) && 
!empty($data->Bonus_ID) && 
!empty($data->Employee_ID) && 
!empty($data->Amount) &&
!empty($data->Type_of_Bonus) &&
!empty($data->Bonus_Description) &&
!empty($data->Remarks) &&
!empty($data->Status)

){ 
 // set payroll_bonuses property values 
 $payroll_bonuses->id = $data->id; 
 $payroll_bonuses->Bonus_ID = $data->Bonus_ID; 
 $payroll_bonuses->Employee_ID = $data->Employee_ID; 
 $payroll_bonuses->Type_of_Bonus = $data->Type_of_Bonus; 
 $payroll_bonuses->Bonus_Description = $data->Bonus_Description; 
 $payroll_bonuses->Amount = $data->Amount; 
 $payroll_bonuses->Remarks = $data->Remarks; 
 $payroll_bonuses->Status = $data->Status; 

 // create the payroll_bonuses record 
 if($payroll_bonuses->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Payroll Bonus record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Payroll Bonus record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Payroll Bonus record. Data is incomplete.")); 
} 
?>