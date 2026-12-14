<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_de_minimis.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare emp_de_minimis object 
$emp_de_minimis = new Emp_de_minimis($db); 

// set ID property of record to read 
$emp_de_minimis->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of emp_de_minimis to be edited 
$emp_de_minimis->readOne();

if($emp_de_minimis->De_Minimis_ID!=null){ 
 // create array 
 $emp_de_minimis_arr = array( 
"id" =>  $emp_de_minimis->id,
"De_Minimis_ID" => $emp_de_minimis->De_Minimis_ID,
"Position_ID" => $emp_de_minimis->Position_ID,
"Rice_Subsidy" => $emp_de_minimis->Rice_Subsidy,
"Clothing_Allowance" => $emp_de_minimis->Clothing_Allowance,
"Laundry_Allowance" => $emp_de_minimis->Laundry_Allowance,
"Medical_Allowance" => $emp_de_minimis->Medical_Allowance,
"Gross_Benefits" => $emp_de_minimis->Gross_Benefits,
"Non_Taxable_Benefits" => $emp_de_minimis->Non_Taxable_Benefits
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($emp_de_minimis_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user accouemp_de_minimisnt does not exist 
 echo json_encode(array("message" => "Emp de minimis does not exist.")); 
} 
?> 
