<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate holiday object 
include_once __DIR__.'/../../backend/models/holiday.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$holiday = new Holiday($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Holiday_ID) && 
 !empty($data->Holiday_Date) && 
 !empty($data->Holiday_Name) && 
 !empty($data->Holiday_Description) && 
 !empty($data->Holiday_Rate)
){ 
 // set holiday property values 
$holiday->id = $data->id; 
$holiday->Holiday_ID = $data->Holiday_ID; 
$holiday->Module_Name = $data->Holiday_Date;
$holiday->Action_Taken = $data->Holiday_Name; 
$holiday->Date = $data->Holiday_Description; 
$holiday->Time = $data->Holiday_Rate;

 // create the holiday 
 if($holiday->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Holiday was created.")); 
 } 
 // if unable to create the holiday, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create holiday.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create holiday. Data is incomplete.")); } 
?>
