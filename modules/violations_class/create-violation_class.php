<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate violation class object 
include_once __DIR__.'/../../backend/models/violations_class.php'; 

$database = new Database(); 
$db = $database->getConnection(); 
$violation_class = new Violations_class($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
    !empty($data->id) && 
    !empty($data->Offense_Class_ID) && 
    !empty($data->Offense_Class_Code) && 
    !empty($data->Offense_Class_Description) && 
    !empty($data->Offense_Class_Period) 
){ 
    // set violation class property values 
    $violation_class->id = $data->id; 
    $violation_class->Offense_Class_ID = $data->Offense_Class_ID; 
    $violation_class->Offense_Class_Code = $data->Offense_Class_Code; 
    $violation_class->Offense_Class_Description = $data->Offense_Class_Description; 
    $violation_class->Offense_Class_Period = $data->Offense_Class_Period; 

    // create the violation class 
    if($violation_class->create()){ 
        // set response code - 201 created 
        http_response_code(201); 
        // tell the user 
        echo json_encode(array("message" => "Violation class was created.")); 
    } 
    // if unable to create the violation class, tell the user 
    else{ 
        // set response code - 503 service unavailable 
        http_response_code(503); 
        // tell the user 
        echo json_encode(array("message" => "Unable to create violation class.")); 
    } 
} 
// tell the user data is incomplete 
else{ 
    // set response code - 400 bad request 
    http_response_code(400); 
    // tell the user 
    echo json_encode(array("message" => "Unable to create violation class. Data is incomplete.")); 
} 
?>