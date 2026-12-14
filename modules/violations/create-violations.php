<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate violations object 
include_once __DIR__.'/../../backend/models/violations.php'; 

$database = new Database(); 
$db = $database->getConnection(); 
$violations = new Violations($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
    !empty($data->id) && 
    !empty($data->Violation_ID) && 
    !empty($data->Violation_Name) &&
    !empty($data->Description) &&
    !empty($data->Points) &&
    !empty($data->Offense_Class_ID) &&
    !empty($data->Remarks) &&
    !empty($data->Created_By) &&
    !empty($data->Date_Created) &&
    !empty($data->Modified_By) &&
    !empty($data->Date_Modified)
){ 
    // set violations property values 
    $violations->id = $data->id; 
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

    // create the violations 
    if($violations->create()){ 
        // set response code - 201 created 
        http_response_code(201); 
        // tell the user 
        echo json_encode(array("message" => "Violation was created.")); 
    } 
    // if unable to create the violations, tell the user 
    else{ 
        // set response code - 503 service unavailable 
        http_response_code(503); 
        // tell the user 
        echo json_encode(array("message" => "Unable to create violations.")); 
    } 
} 
// tell the user data is incomplete 
else{
    // set response code - 400 bad request 
    http_response_code(400); 
    // tell the user 
    echo json_encode(array("message" => "Unable to create violations. Data is incomplete.")); 
} 
?>