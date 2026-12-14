<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/pagibig.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare pagibig object 
$pagibig = new Pagibig($db); 

// set ID property of record to read 
$pagibig->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$pagibig->readOne(); 

if($pagibig->PagIbig_ID!=null){ 
 // create array 
 $pagibig_arr = array( 
 "id" => $pagibig->id, 
 "PagIbig_ID" => $pagibig->PagIbig_ID, 
 "Salary_From" => $pagibig->Salary_From, 
 "Salary_To" => $pagibig->Salary_To, 
 "Employer_Share_Rate" => $pagibig->Employer_Share_Rate, 
 "Employee_Share_Rate" => $pagibig->Employee_Share_Rate, 
 "Maximum_Fund" => $pagibig->Maximum_Fund, 
 "Status" => $pagibig->Status, 
 "Remarks" => $pagibig->Remarks, 
 "Created_By" => $pagibig->Created_By, 
 "Date_Created" => $pagibig->Date_Created, 
 "Modified_By" => $pagibig->Modified_By, 
 "Date_Modified" => $pagibig->Date_Modified 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($pagibig_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "PagIbig record does not exist.")); 
} 
?>