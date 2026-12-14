<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/sss.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare sss object 
$sss = new Sss($db); 

// set ID property of record to read 
$sss->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$sss->readOne(); 

if($sss->SSS_ID!=null){ 
 // create array 
 $sss_arr = array( 
 "id" => $sss->id, 
 "SSS_ID" => $sss->SSS_ID, 
 "Salary_From" => $sss->Salary_From, 
 "Salary_To" => $sss->Salary_To, 
 "Employer_Reg_SSS" => $sss->Employer_Reg_SSS, 
 "Employer_Provident" => $sss->Employer_Provident, 
 "Employer_Compensation" => $sss->Employer_Compensation, 
 "Employee_Reg_SSS" => $sss->Employee_Reg_SSS, 
 "Employee_Provident" => $sss->Employee_Provident, 
 "Employee_Compensation" => $sss->Employee_Compensation 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($sss_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "SSS record does not exist.")); 
} 
?>