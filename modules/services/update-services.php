<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/services.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare services object 
$services = new Services($db); 

// get id of record to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property 
$services->id = $data->id; 

// set property values 
$services->Services_ID = $data->Services_ID; 
$services->Services_Title = $data->Services_Title; 
$services->Services_Date = $data->Services_Date; 
$services->Services_Related_1 = $data->Services_Related_1; 
$services->Services_Related_2 = $data->Services_Related_2; 
$services->Services_Related_3 = $data->Services_Related_3; 
$services->Services_Related_4 = $data->Services_Related_4; 
$services->Deliver_Title_1 = $data->Deliver_Title_1; 
$services->Deliver_Description_1 = $data->Deliver_Description_1; 
$services->Deliver_Title_2 = $data->Deliver_Title_2; 
$services->Deliver_Description_2 = $data->Deliver_Description_2; 
$services->Deliver_Title_3 = $data->Deliver_Title_3; 
$services->Deliver_Description_3 = $data->Deliver_Description_3; 
$services->Services_Description = $data->Services_Description; 
$services->Services_Posted = $data->Services_Posted; 
$services->Services_Icon = $data->Services_Icon; 
$services->Services_Photo = $data->Services_Photo; 
$services->Status = $data->Status; 

// update the record 
if($services->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Services record was updated.")); 
} 

// if unable to update, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update Services record.")); 
} 
?>