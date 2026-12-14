<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/violations_class.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare object 
$violation_class = new Violations_class($db); 

// get data 
$data = json_decode(file_get_contents("php://input")); 

// set ID property to be edited 
$violation_class->id = $data->id; 

// set property values 
$violation_class->Offense_Class_ID = $data->Offense_Class_ID; 
$violation_class->Offense_Class_Code = $data->Offense_Class_Code; 
$violation_class->Offense_Class_Description = $data->Offense_Class_Description; 
$violation_class->Offense_Class_Period = $data->Offense_Class_Period; 

// update the record 
if($violation_class->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Violation class was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update violation class.")); 
} 
?>