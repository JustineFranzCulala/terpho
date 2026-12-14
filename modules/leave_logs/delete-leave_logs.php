<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/leave_logs.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare leave_logs object 
$leave_logs = new Leave_logs($db); 
// get leave_logs id 
$data = json_decode(file_get_contents("php://input")); 
// set leave_logs id to be deleted 
$leave_logs->id = $data->id; 
// delete the leave_logs 
if($leave_logs->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Leave logs was deleted.")); 
} 
// if unable to delete the leave_logs 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete leave logs.")); 
} 
?>
