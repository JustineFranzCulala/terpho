<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate ot_hrs object 
include_once __DIR__.'/../../backend/models/ot_hrs.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$ot_hrs = new Ot_hrs($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->num)
){ 
 // set ot_hrs property values 
 $ot_hrs->id = $data->id; 
 $ot_hrs->num = $data->num; 
 
 // create the ot_hrs 
 if($ot_hrs->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 
 // tell the user 
 echo json_encode(array("message" => "OT hours was created.")); 
 } 
 
 // if unable to create the ot_hrs, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 
 // tell the user 
 echo json_encode(array("message" => "Unable to create OT hours.")); 
 } 
} 

// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 
 // tell the user 
 echo json_encode(array("message" => "Unable to create OT hours. Data is incomplete.")); 
} 
?>
