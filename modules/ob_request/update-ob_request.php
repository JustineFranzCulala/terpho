<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ob_request.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare ob request object 
$ob_request = new Ob_request($db); 

// get id of ob request to be edited 
$data = json_decode(file_get_contents("php://input")); 

// set ID property of ob request to be edited 
$ob_request->id = $data->id; 

// set ob request property values 
$ob_request->OB_ID = $data->OB_ID; 
$ob_request->Employee_ID = $data->Employee_ID; 
$ob_request->Destination = $data->Destination;
$ob_request->Purpose = $data->Purpose;
$ob_request->Contact_Person = $data->Contact_Person;
$ob_request->Date_From = $data->Date_From;
$ob_request->Date_To = $data->Date_To;
$ob_request->Time_From = $data->Time_From;
$ob_request->Time_To = $data->Time_To;
$ob_request->No_Of_Days = $data->No_Of_Days;
$ob_request->No_Of_Hours = $data->No_Of_Hours;
$ob_request->Approved_1 = $data->Approved_1;
$ob_request->Approved_2 = $data->Approved_2;
$ob_request->Status = $data->Status;
$ob_request->Remarks = $data->Remarks;
$ob_request->Created_By = $data->Created_By;
$ob_request->Date_Created = $data->Date_Created;
$ob_request->Modified_By = $data->Modified_By;
$ob_request->Date_Modified = $data->Date_Modified;

// update the ob request 
if($ob_request->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 
 // tell the user 
 echo json_encode(array("message" => "OB request was updated.")); 
} 

// if unable to update the ob request, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 
 // tell the user 
 echo json_encode(array("message" => "Unable to update OB request.")); 
} 
?>
