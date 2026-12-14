<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/services.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare services object 
$services = new Services($db); 

// set ID property of record to read 
$services->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$services->readOne(); 

if($services->Services_ID!=null){ 
 // create array 
 $services_arr = array( 
 "id" => $services->id, 
 "Services_ID" => $services->Services_ID, 
 "Services_Title" => $services->Services_Title, 
 "Services_Date" => $services->Services_Date, 
 "Services_Related_1" => $services->Services_Related_1, 
 "Services_Related_2" => $services->Services_Related_2, 
 "Services_Related_3" => $services->Services_Related_3, 
 "Services_Related_4" => $services->Services_Related_4, 
 "Deliver_Title_1" => $services->Deliver_Title_1, 
 "Deliver_Description_1" => $services->Deliver_Description_1, 
 "Deliver_Title_2" => $services->Deliver_Title_2, 
 "Deliver_Description_2" => $services->Deliver_Description_2, 
 "Deliver_Title_3" => $services->Deliver_Title_3, 
 "Deliver_Description_3" => $services->Deliver_Description_3, 
 "Services_Description" => $services->Services_Description, 
 "Services_Posted" => $services->Services_Posted, 
 "Services_Icon" => $services->Services_Icon, 
 "Services_Photo" => $services->Services_Photo, 
 "Status" => $services->Status 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($services_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Services record does not exist.")); 
} 
?>