<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/violations.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare violations object 
$violations = new Violations($db); 

// set ID property of record to read 
$violations->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of violations to be edited 
$violations->readOne();

if($violations->Violation_ID!=null){ 
    // create array 
    $violations_arr = array( 
        "id" => $violations->id,
        "Violation_ID" => $violations->Violation_ID,
        "Violation_Name" => $violations->Violation_Name,
        "Description" => $violations->Description,
        "Points" => $violations->Points,
        "Offense_Class_ID" => $violations->Offense_Class_ID,
        "Remarks" => $violations->Remarks,
        "Created_By" => $violations->Created_By,
        "Date_Created" => $violations->Date_Created,
        "Modified_By" => $violations->Modified_By,
        "Date_Modified" => $violations->Date_Modified
    ); 

    // set response code - 200 OK 
    http_response_code(200); 

    // make it json format 
    echo json_encode($violations_arr); 
} 

else{ 
    // set response code - 404 Not found 
    http_response_code(404); 

    // tell the user violations does not exist 
    echo json_encode(array("message" => "Violation does not exist.")); 
} 
?>