<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/phil.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare phil object 
$phil = new Phil($db); 

// set ID property of record to read 
$phil->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$phil->readOne(); 

if($phil->PhilHealth_ID!=null){ 
 // create array 
 $phil_arr = array( 
 "id" => $phil->id, 
 "PhilHealth_ID" => $phil->PhilHealth_ID, 
 "Salary_From" => $phil->Salary_From, 
 "Salary_To" => $phil->Salary_To, 
 "Employer_Share_Rate" => $phil->Employer_Share_Rate, 
 "Employee_Share_Rate" => $phil->Employee_Share_Rate, 
 "Status" => $phil->Status, 
 "Remarks" => $phil->Remarks, 
 "Created_By" => $phil->Created_By, 
 "Date_Created" => $phil->Date_Created, 
 "Modified_By" => $phil->Modified_By, 
 "Date_Modified" => $phil->Date_Modified 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($phil_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Phil record does not exist.")); 
} 
?>