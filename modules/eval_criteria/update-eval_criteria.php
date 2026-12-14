<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/eval_criteria.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare eval_criteria object 
$eval_criteria = new Eval_criteria($db); 
// get id of eval_criteria to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of eval_criteria to be edited 
 $eval_criteria->Criteria_ID = $data->Criteria_ID; 
// set eval_criteria property values 
$eval_criteria->Criteria_Name = $data->Criteria_Name; 
$eval_criteria->Criteria_Description = $data->Criteria_Description; 
$eval_criteria->Criteria_Score = $data->Criteria_Score; 
// update the eval_criteria 
if($eval_criteria->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Eval criteria was updated.")); 
} 
// if unable to update the eval_criteria, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update eval criteria.")); 
} 
?> 
