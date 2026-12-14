<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate thirteenth month object 
include_once __DIR__.'/../../backend/models/thirteenth_month.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$thirteenth_month = new Thirteenth_month($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Employee_ID) && 
 !empty($data->Date_Released) && 
 !empty($data->Date_From) && 
 !empty($data->Date_To) && 
 !empty($data->Total_Amount) && 
 !empty($data->Credit_Year) && 
 !empty($data->Status) 
){ 
 // set thirteenth month property values 
 $thirteenth_month->id = $data->id; 
 $thirteenth_month->Employee_ID = $data->Employee_ID; 
 $thirteenth_month->Date_Released = $data->Date_Released; 
 $thirteenth_month->Date_From = $data->Date_From; 
 $thirteenth_month->Date_To = $data->Date_To; 
 $thirteenth_month->Total_Amount = $data->Total_Amount; 
 $thirteenth_month->Credit_Year = $data->Credit_Year; 
 $thirteenth_month->Status = $data->Status; 

 // create the thirteenth month record 
 if($thirteenth_month->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Thirteenth month record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create thirteenth month record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create thirteenth month record. Data is incomplete.")); 
} 
?>