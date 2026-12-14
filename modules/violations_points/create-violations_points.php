<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate violations_points object 
include_once __DIR__.'/../../backend/models/violations_points.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$violations_points = new Violations_points($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
    !empty($data->id) && 
    !empty($data->Offense_Points_ID) && 
    !empty($data->Offense_Points) && 
    !empty($data->Offense_Action) 
){ 
    // set violations_points property values 
    $violations_points->id = $data->id; 
    $violations_points->Offense_Points_ID = $data->Offense_Points_ID; 
    $violations_points->Offense_Points = $data->Offense_Points; 
    $violations_points->Offense_Action = $data->Offense_Action; 

    // create the violations_points 
    if($violations_points->create()){ 
        // set response code - 201 created 
        http_response_code(201); 

        // tell the user 
        echo json_encode(array("message" => "Violation points was created.")); 
    } 

    // if unable to create the violations_points, tell the user 
    else{ 
        // set response code - 503 service unavailable 
        http_response_code(503); 

        // tell the user 
        echo json_encode(array("message" => "Unable to create violation points.")); 
    } 
} 

// tell the user data is incomplete 
else{ 
    // set response code - 400 bad request 
    http_response_code(400); 

    // tell the user 
    echo json_encode(array("message" => "Unable to create violation points. Data is incomplete.")); 
} 
?>