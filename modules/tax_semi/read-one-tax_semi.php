<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/tax_semi.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare tax semi object 
$tax_semi = new Tax_semi($db); 

// set ID property of record to read 
$tax_semi->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$tax_semi->readOne(); 

if($tax_semi->Tax_ID!=null){ 
 // create array 
 $tax_semi_arr = array( 
 "id" => $tax_semi->id, 
 "Tax_ID" => $tax_semi->Tax_ID, 
 "Salary_From" => $tax_semi->Salary_From, 
 "Salary_To" => $tax_semi->Salary_To, 
 "Tax_Rate" => $tax_semi->Tax_Rate, 
 "Fix_Tax" => $tax_semi->Fix_Tax, 
 "Status" => $tax_semi->Status, 
 "Remarks" => $tax_semi->Remarks, 
 "Created_By" => $tax_semi->Created_By, 
 "Date_Created" => $tax_semi->Date_Created, 
 "Modified_By" => $tax_semi->Modified_By, 
 "Date_Modified" => $tax_semi->Date_Modified 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($tax_semi_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Tax semi record does not exist.")); 
} 
?>