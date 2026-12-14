<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/thirteenth_month.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare thirteenth month object 
$thirteenth_month = new Thirteenth_month($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$thirteenth_month->id = $data->id; 

// set property values 
$thirteenth_month->Employee_ID = $data->Employee_ID; 
$thirteenth_month->Date_Released = $data->Date_Released; 
$thirteenth_month->Date_From = $data->Date_From; 
$thirteenth_month->Date_To = $data->Date_To; 
$thirteenth_month->Total_Amount = $data->Total_Amount; 
$thirteenth_month->Credit_Year = $data->Credit_Year; 
$thirteenth_month->Status = $data->Status; 

// update the record 
if($thirteenth_month->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Thirteenth month record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update thirteenth month record.")); 
} 
?>