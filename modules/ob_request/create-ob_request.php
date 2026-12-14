<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 

// get database connection 
include_once __DIR__.'/../../config/database.php'; 

// instantiate ob request object 
include_once __DIR__.'/../../backend/models/ob_request.php'; 

$database = new Database(); 
$db = $database->getConnection(); 

$ob_request = new Ob_request($db); 

// get posted data 
$data = json_decode(file_get_contents("php://input")); 

// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->OB_ID) && 
 !empty($data->Employee_ID) && 
 !empty($data->Destination) &&
 !empty($data->Purpose) &&
 !empty($data->Contact_Person) &&
 !empty($data->Date_From) &&
 !empty($data->Date_To) &&
 !empty($data->Time_From) &&
 !empty($data->Time_To) &&
 !empty($data->No_Of_Days) &&
 !empty($data->No_Of_Hours) &&
 !empty($data->Approved_1) &&
 !empty($data->Approved_2) &&
 !empty($data->Status) &&
 !empty($data->Remarks) &&
 !empty($data->Created_By) &&
 !empty($data->Date_Created) &&
 !empty($data->Modified_By) &&
 !empty($data->Date_Modified)
){ 
 // set ob request property values 
 $ob_request->id = $data->id; 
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
 
 // create the ob request 
 if($ob_request->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 
 // tell the user 
 echo json_encode(array("message" => "OB request was created.")); 
 } 
 
 // if unable to create the ob request, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 
 // tell the user 
 echo json_encode(array("message" => "Unable to create OB request.")); 
 } 
} 

// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 
 // tell the user 
 echo json_encode(array("message" => "Unable to create OB request. Data is incomplete.")); 
} 
?>
