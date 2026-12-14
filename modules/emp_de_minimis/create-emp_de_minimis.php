<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate emp_de_minimis object 
include_once __DIR__.'/../../backend/models/emp_de_minimis.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$emp_de_minimis = new Emp_de_minimis($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Emp_De_Minimis_ID) && 
 !empty($data->Position_ID) && 
 !empty($data->Rice_Subsidy) && 
 !empty($data->Clothing_Allowance) && 
 !empty($data->Laundry_Allowance) && 
 !empty($data->Medical_Allowance) && 
 !empty($data->Gross_Benefits) && 
 !empty($data->Non_Taxable_Benefits)
){ 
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

 // create the emp_de_minimis 
 if($emp_de_minimis->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Emp de minimis was created.")); 
 } 
 // if unable to create the emp_de_minimis, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp de minimis.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create emp de minimis. Data is incomplete.")); } 
?>
