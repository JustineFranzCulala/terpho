<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/tax.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare tax object 
$tax = new Tax($db); 

// set ID property of record to read 
$tax->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$tax->readOne(); 

if($tax->Tax_ID!=null){ 
 // create array 
 $tax_arr = array( 
 "id" => $tax->id, 
 "Tax_ID" => $tax->Tax_ID, 
 "Salary_From" => $tax->Salary_From, 
 "Salary_To" => $tax->Salary_To, 
 "Tax_Rate" => $tax->Tax_Rate, 
 "Fix_Tax" => $tax->Fix_Tax, 
 "Status" => $tax->Status, 
 "Remarks" => $tax->Remarks, 
 "Created_By" => $tax->Created_By, 
 "Date_Created" => $tax->Date_Created, 
 "Modified_By" => $tax->Modified_By, 
 "Date_Modified" => $tax->Date_Modified 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($tax_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Tax record does not exist.")); 
} 
?>