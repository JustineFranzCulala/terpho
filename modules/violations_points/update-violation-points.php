<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/violations_points.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare violations_points object 
$violations_points = new Violations_points($db); 

// get id of violations_points to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property of violations_points to be edited 
$violations_points->id = $data->id; 

// set violations_points property values 
$violations_points->Offense_Points_ID = $data->Offense_Points_ID; 
$violations_points->Offense_Points = $data->Offense_Points; 
$violations_points->Offense_Action = $data->Offense_Action; 

// update the violations_points 
if($violations_points->update()){ 
    // set response code - 200 ok 
    http_response_code(200); 

    // tell the user 
    echo json_encode(array("message" => "Violation points was updated.")); 
} 

// if unable to update the violations_points, tell the user 
else{ 
    // set response code - 503 service unavailable 
    http_response_code(503); 

    // tell the user 
    echo json_encode(array("message" => "Unable to update violation points.")); 
} 
?>