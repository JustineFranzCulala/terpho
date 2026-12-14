<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate training object 
include_once __DIR__.'/../../backend/models/traning.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$training = new Training($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Training_ID) && 
 !empty($data->Training_Name) && 
 !empty($data->Training_Desc) && 
 !empty($data->Training_Duration) && 
 !empty($data->Department_ID) && 
 !empty($data->Status) && 
 !empty($data->Remarks) && 
 !empty($data->Created_By) && 
 !empty($data->Date_Created) && 
 !empty($data->Modified_By) && 
 !empty($data->Date_Modified) 
){ 
 // set training property values 
 $training->id = $data->id; 
 $training->Training_ID = $data->Training_ID; 
 $training->Training_Name = $data->Training_Name; 
 $training->Training_Desc = $data->Training_Desc; 
 $training->Training_Duration = $data->Training_Duration; 
 $training->Department_ID = $data->Department_ID; 
 $training->Status = $data->Status; 
 $training->Remarks = $data->Remarks; 
 $training->Created_By = $data->Created_By; 
 $training->Date_Created = $data->Date_Created; 
 $training->Modified_By = $data->Modified_By; 
 $training->Date_Modified = $data->Date_Modified; 

 // create the training 
 if($training->create()){ 
 // set response code - 201 created 
 http_response_code(201); 

 // tell the user 
 echo json_encode(array("message" => "Traning was created.")); 
 } 

 // if unable to create the training, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create training.")); 
 } 
} 

// tell the user data is incomplete 
else{ 
 // set response code - 400 bad request 
 http_response_code(400); 

 // tell the user 
 echo json_encode(array("message" => "Unable to create training. Data is incomplete.")); 
} 
?>