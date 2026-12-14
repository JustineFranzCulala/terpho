<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/traning.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare training object 
$training = new Training($db); 

// set ID property of record to read 
$training->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of training to be edited 
$training->readOne(); 

if($training->Training_ID!=null){ 
 // create array 
 $training_arr = array( 
 "id" => $training->id, 
 "Training_ID" => $training->Training_ID, 
 "Training_Name" => $training->Training_Name, 
 "Training_Desc" => $training->Training_Desc, 
 "Training_Duration" => $training->Training_Duration, 
 "Department_ID" => $training->Department_ID, 
 "Status" => $training->Status, 
 "Remarks" => $training->Remarks, 
 "Created_By" => $training->Created_By, 
 "Date_Created" => $training->Date_Created, 
 "Modified_By" => $training->Modified_By, 
 "Date_Modified" => $training->Date_Modified 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($training_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user training does not exist 
 echo json_encode(array("message" => "Traning does not exist.")); 
} 
?> 