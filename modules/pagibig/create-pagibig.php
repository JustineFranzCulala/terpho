<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate pagibig object 
include_once __DIR__.'/../../backend/models/pagibig.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$pagibig = new Pagibig($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
!empty($data->id) && 
!empty($data->PagIbig_ID) && 
!empty($data->Salary_From) && 
!empty($data->Salary_To) &&
!empty($data->Employer_Share_Rate) &&
!empty($data->Employee_Share_Rate) &&
!empty($data->Maximum_Fund) &&
!empty($data->Status) &&
!empty($data->Remarks) &&
!empty($data->Created_By) &&
!empty($data->Date_Created) &&
!empty($data->Modified_By) &&
!empty($data->Date_Modified)

){ 
 // set pagibig property values 
 $pagibig->id = $data->id; 
 $pagibig->PagIbig_ID = $data->PagIbig_ID; 
 $pagibig->Salary_From = $data->Salary_From; 
 $pagibig->Salary_To = $data->Salary_To; 
 $pagibig->Employer_Share_Rate = $data->Employer_Share_Rate; 
 $pagibig->Employee_Share_Rate = $data->Employee_Share_Rate; 
 $pagibig->Maximum_Fund = $data->Maximum_Fund; 
 $pagibig->Status = $data->Status; 
 $pagibig->Remarks = $data->Remarks; 
 $pagibig->Created_By = $data->Created_By; 
 $pagibig->Date_Created = $data->Date_Created; 
 $pagibig->Modified_By = $data->Modified_By; 
 $pagibig->Date_Modified = $data->Date_Modified; 

 // create the pagibig record 
 if($pagibig->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "PagIbig record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create PagIbig record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create PagIbig record. Data is incomplete.")); 
} 
?>