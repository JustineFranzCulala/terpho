<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/holiday.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare holiday object 
$holiday = new Holiday($db); 
// get id of holiday to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of holiday to be edited 
$holiday->id = $data->id; 
// set holiday property values 
$holiday->Holiday_ID = $data->Holiday_ID; 
$holiday->Module_Name = $data->Holiday_Date;
$holiday->Action_Taken = $data->Holiday_Name; 
$holiday->Date = $data->Holiday_Description; 
$holiday->Time = $data->Holiday_Rate;
// update the holiday 
if($holiday->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Holiday was updated.")); 
} 
// if unable to update the holiday, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update holiday.")); 
} 
?> 
