<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/eval_criteria.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare eval_criteria object 
$eval_criteria = new Eval_criteria($db); 
// get eval_criteria Criteria_ID 
$data = json_decode(file_get_contents("php://input")); 
// set eval_criteria Criteria_ID to be deleted 
$eval_criteria->Criteria_ID = $data->Criteria_ID; 
// delete the eval_criteria 
if($eval_criteria->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Eval criteria was deleted.")); 
} 
// if unable to delete the eval_criteria 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete eval criteria.")); 
} 
?>
