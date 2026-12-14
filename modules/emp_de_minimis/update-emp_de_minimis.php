<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_de_minimis.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_de_minimis object 
$emp_de_minimis = new Emp_de_minimis($db); 
// get id of emp_de_minimis to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of emp_de_minimis to be edited 
$emp_de_minimis->id = $data->id; 
// set emp_de_minimis property values 
$emp_de_minimis->id = $data->id; 
$emp_de_minimis->Emp_De_Minimis_ID = $data->Emp_De_Minimis_ID; 
$emp_de_minimis->Position_ID = $data->Position_ID; 
$emp_de_minimis->Rice_Subsidy = $data->Rice_Subsidy;
$emp_de_minimis->Clothing_Allowance = $data->Clothing_Allowance; 
$emp_de_minimis->Laundry_Allowance = $data->Laundry_Allowance; 
$emp_de_minimis->Medical_Allowance = $data->Medical_Allowance; 
$emp_de_minimis->Gross_Benefits = $data->Gross_Benefits; 
$emp_de_minimis->Non_Taxable_Benefits = $data->Non_Taxable_Benefits;
// update the emp_de_minimis 
if($emp_de_minimis->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp de minimis was updated.")); 
} 
// if unable to update the emp_de_minimis, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update emp de minimis.")); 
} 
?> 
