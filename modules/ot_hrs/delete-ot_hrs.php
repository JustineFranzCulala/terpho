<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: DELETE"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ot_hrs.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare ot_hrs object 
$ot_hrs = new Ot_hrs($db); 

// get id of ot_hrs to be deleted 
$data = json_decode(file_get_contents("php://input")); 

// set ID property of ot_hrs to be deleted 
$ot_hrs->id = $data->id; 

// delete the ot_hrs 
if($ot_hrs->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 
 // tell the user 
 echo json_encode(array("message" => "OT hours was deleted.")); 
} 

// if unable to delete the ot_hrs, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 
 // tell the user 
 echo json_encode(array("message" => "Unable to delete OT hours.")); 
} 
?>
