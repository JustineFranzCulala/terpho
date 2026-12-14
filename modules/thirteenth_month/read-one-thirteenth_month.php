<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/thirteenth_month.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare thirteenth month object 
$thirteenth_month = new Thirteenth_month($db); 

// set ID property of record to read 
$thirteenth_month->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$thirteenth_month->readOne(); 

if($thirteenth_month->Employee_ID!=null){ 
 // create array 
 $thirteenth_month_arr = array( 
 "id" => $thirteenth_month->id, 
 "Employee_ID" => $thirteenth_month->Employee_ID, 
 "Date_Released" => $thirteenth_month->Date_Released, 
 "Date_From" => $thirteenth_month->Date_From, 
 "Date_To" => $thirteenth_month->Date_To, 
 "Total_Amount" => $thirteenth_month->Total_Amount, 
 "Credit_Year" => $thirteenth_month->Credit_Year, 
 "Status" => $thirteenth_month->Status 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($thirteenth_month_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Thirteenth month record does not exist.")); 
} 
?>