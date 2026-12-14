<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/violations_points.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare violations_points object 
$violations_points = new Violations_points($db); 

// set ID property of record to read 
$violations_points->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of violations_points to be edited 
$violations_points->readOne(); 

if($violations_points->Offense_Points_ID!=null){ 
    // create array 
    $violations_points_arr = array( 
        "id" => $violations_points->id, 
        "Offense_Points_ID" => $violations_points->Offense_Points_ID, 
        "Offense_Points" => $violations_points->Offense_Points, 
        "Offense_Action" => $violations_points->Offense_Action 
    ); 

    // set response code - 200 OK 
    http_response_code(200); 

    // make it json format 
    echo json_encode($violations_points_arr); 
} 

else{ 
    // set response code - 404 Not found 
    http_response_code(404); 

    // tell the user violations_points does not exist 
    echo json_encode(array("message" => "Violation points does not exist.")); 
} 
?>