<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object file 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/schedule_plot.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare schedule_plot object 
$schedule_plot = new Schedule_plot($db); 

// get id 
$data = json_decode(file_get_contents("php://input")); 

// set id to be deleted 
$schedule_plot->id = $data->id; 

// delete the record 
if($schedule_plot->delete()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Schedule plot record was deleted.")); 
} 

// if unable to delete 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to delete Schedule plot record.")); 
} 
?>