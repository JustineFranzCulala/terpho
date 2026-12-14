<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/violations.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare violations object 
$violations = new Violations($db); 

// get id of violations to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property of violations to be edited 
$violations->id = $data->id; 

// set violations property values 
$violations->Violation_ID = $data->Violation_ID; 
$violations->Violation_Name = $data->Violation_Name; 
$violations->Description = $data->Description; 
$violations->Points = $data->Points; 
$violations->Offense_Class_ID = $data->Offense_Class_ID; 
$violations->Remarks = $data->Remarks; 
$violations->Created_By = $data->Created_By; 
$violations->Date_Created = $data->Date_Created; 
$violations->Modified_By = $data->Modified_By; 
$violations->Date_Modified = $data->Date_Modified; 

// update the violations 
if($violations->update()){ 
    // set response code - 200 ok 
    http_response_code(200); 
    // tell the user 
    echo json_encode(array("message" => "Violation was updated.")); 
} 
// if unable to update the violations, tell the user
else{ 
    // set response code - 503 service unavailable 
    http_response_code(503); 
    // tell the user 
    echo json_encode(array("message" => "Unable to update violations.")); 
} 
?>