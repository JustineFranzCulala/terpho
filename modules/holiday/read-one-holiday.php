<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/holiday.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare holiday object 
$holiday = new Holiday($db); 

// set ID property of record to read 
$holiday->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of holiday to be edited 
$holiday->readOne();

if($holiday->Holiday_ID!=null){ 
 // create array 
 $holiday_arr = array( 
"id" => $holiday->id, 
"Holiday_ID" => $holiday->Holiday_ID, 
"Holiday_Date" => $holiday->Holiday_Date,
"Holiday_Name" => $holiday->Holiday_Name, 
"Holiday_Description" => $holiday->Holiday_Description, 
"Holiday_Rate" => $holiday->Holiday_Rate
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($holiday_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user holiday does not exist 
 echo json_encode(array("message" => "Holiday does not exist.")); 
} 
?> 
