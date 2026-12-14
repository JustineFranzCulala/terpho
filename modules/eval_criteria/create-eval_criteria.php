<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate eval_criteria object 
include_once __DIR__.'/../../backend/models/eval_criteria.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$eval_criteria = new Eval_criteria($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->Criteria_ID) && 
 !empty($data->Criteria_Name) && 
 !empty($data->Criteria_Description) && 
 !empty($data->Criteria_Score)
){ 
 // set eval_criteria property values 
 $eval_criteria->Criteria_ID = $data->Criteria_ID; 
 $eval_criteria->Criteria_Name = $data->Criteria_Name; 
 $eval_criteria->Criteria_Description = $data->Criteria_Description; 
 $eval_criteria->Criteria_Score = $data->Criteria_Score; 
 // create the eval_criteria 
 if($eval_criteria->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Eval criteria was created.")); 
 } 
 // if unable to create the eval_criteria, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create eval criteria.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create eval criteria. Data is incomplete.")); } 
?>
