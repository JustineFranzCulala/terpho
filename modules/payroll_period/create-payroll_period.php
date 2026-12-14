<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate payroll_period object 
include_once __DIR__.'/../../backend/models/payroll_period.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$payroll_period = new Payroll_period($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
!empty($data->id) && 
!empty($data->Payroll_ID) && 
!empty($data->Payroll_Month) && 
!empty($data->Payroll_Year) &&
!empty($data->Cut_Off_Period) && 
!empty($data->Credit_Date) &&  
!empty($data->Date_From) &&
!empty($data->Date_To) &&
!empty($data->Status)

){ 
 // set payroll_period property values 
 $payroll_period->id = $data->id; 
 $payroll_period->Payroll_ID = $data->Payroll_ID; 
 $payroll_period->Payroll_Month = $data->Payroll_Month; 
 $payroll_period->Payroll_Year = $data->Payroll_Year; 
 $payroll_period->Cut_Off_Period = $data->Cut_Off_Period; 
 $payroll_period->Credit_Date = $data->Credit_Date; 
 $payroll_period->Date_From = $data->Date_From; 
 $payroll_period->Date_To = $data->Date_To; 
 $payroll_period->Status = $data->Status; 

 // create the payroll_period record 
 if($payroll_period->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Payroll Period record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Payroll Period record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Payroll Period record. Data is incomplete.")); 
} 
?>