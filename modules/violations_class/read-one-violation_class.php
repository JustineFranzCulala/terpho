<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/violations_class.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare object 
$violation_class = new Violations_class($db); 

// set ID property of record to read 
$violation_class->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details 
$violation_class->readOne(); 

if($violation_class->Offense_Class_ID!=null){ 
 // create array 
 $violation_class_arr = array( 
 "id" => $violation_class->id, 
 "Offense_Class_ID" => $violation_class->Offense_Class_ID, 
 "Offense_Class_Code" => $violation_class->Offense_Class_Code, 
 "Offense_Class_Description" => $violation_class->Offense_Class_Description, 
 "Offense_Class_Period" => $violation_class->Offense_Class_Period 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($violation_class_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user does not exist 
 echo json_encode(array("message" => "Violation class does not exist.")); 
} 
?>