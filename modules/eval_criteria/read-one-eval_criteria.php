<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/eval_criteria.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare eval_criteria object 
$eval_criteria = new Eval_criteria($db); 

// set ID property of record to read 
$eval_criteria->Criteria_ID = isset($_GET['Criteria_ID']) ? $_GET['Criteria_ID'] : die(); 

// read the details of eval_criteria to be edited 
$eval_criteria->readOne();

if($eval_criteria->Criteria_Name!=null){ 
 // create array 
 $eval_criteria_arr = array( 
"Criteria_ID" => $eval_criteria->Criteria_ID, 
 "Criteria_Name" => $eval_criteria->Criteria_Name, 
 "Criteria_Description" => $eval_criteria->Criteria_Description,  
 "Criteria_Score" => $eval_criteria->Criteria_Score
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($eval_criteria_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user eval_criteria does not exist 
 echo json_encode(array("message" => "Eval criteria does not exist.")); 
} 
?> 
