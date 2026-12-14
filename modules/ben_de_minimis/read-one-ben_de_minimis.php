<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ben_de_minimis.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare ben_de_minimis object 
$ben_de_minimis = new Ben_de_minimis($db); 

// set ID property of record to read 
$ben_de_minimis->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of ben_de_minimis to be edited 
$ben_de_minimis->readOne();

if($ben_de_minimis->De_Minimis_ID!=null){ 
 // create array 
 $ben_de_minimis_arr = array( 
"id" =>  $ben_de_minimis->id,
"De_Minimis_ID" => $ben_de_minimis->De_Minimis_ID,
"Rice_Subsidy" => $ben_de_minimis->Rice_Subsidy,
"Clothing_Allowance" => $ben_de_minimis->Clothing_Allowance,
"Laundry_Allowance" => $ben_de_minimis->Laundry_Allowance,
"Medical_Allowance" => $ben_de_minimis->Medical_Allowance,
"Maximum_Benefits" => $ben_de_minimis->Maximum_Benefits
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($ben_de_minimist_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user accouben_de_minimisnt does not exist 
 echo json_encode(array("message" => "Ben de minimis does not exist.")); 
} 
?> 
