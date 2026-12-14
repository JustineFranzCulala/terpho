<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/traning.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare training object 
$training = new Training($db); 

// get id of training to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property of training to be edited 
$training->id = $data->id; 

// set training property values 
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

// update the training 
if($training->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 

 // tell the user 
 echo json_encode(array("message" => "Traning was updated.")); 
} 

// if unable to update the training, tell the user 
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 

 // tell the user 
 echo json_encode(array("message" => "Unable to update training.")); 
} 
?>