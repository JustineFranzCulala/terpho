<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate services object 
include_once __DIR__.'/../../backend/models/services.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$services = new Services($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Services_ID) && 
 !empty($data->Services_Title) && 
 !empty($data->Services_Date) && 
 !empty($data->Services_Related_1) && 
 !empty($data->Services_Related_2) && 
 !empty($data->Services_Related_3) && 
 !empty($data->Services_Related_4) && 
 !empty($data->Deliver_Title_1) && 
 !empty($data->Deliver_Description_1) && 
 !empty($data->Deliver_Title_2) && 
 !empty($data->Deliver_Description_2) && 
 !empty($data->Deliver_Title_3) && 
 !empty($data->Deliver_Description_3) && 
 !empty($data->Services_Description) && 
 !empty($data->Services_Posted) && 
 !empty($data->Services_Icon) && 
 !empty($data->Services_Photo) && 
 !empty($data->Status) 
){ 
 // set services property values 
 $services->id = $data->id; 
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

 // create the services record 
 if($services->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Services record was created.")); 
 } 

 // if unable to create, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Services record.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create Services record. Data is incomplete.")); 
} 
?>