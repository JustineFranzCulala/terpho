<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate memo object 
include_once __DIR__.'/../../backend/models/memo.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$memo = new Memo($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->id) && 
 !empty($data->Memo_ID) && 
 !empty($data->Memo_Date_Issue) && 
 !empty($data->Employee_ID) && 
 !empty($data->Violation_ID) && 
 !empty($data->Points) && 
 !empty($data->Status) && 
 !empty($data->Remarks) && 
 !empty($data->Created_By) && 
 !empty($data->Date_Created) && 
 !empty($data->Modified_By) && 
 !empty($data->Date_Modified) && 
 !empty($data->Memo_Attachment)
){ 
 // set memo property values 
$memo->id = $data->id;
$memo->Memo_ID = $data->Memo_ID;
$memo->Memo_Date_Issue = $data->Memo_Date_Issue;
$memo->Employee_ID = $data->Employee_ID;
$memo->Violation_ID = $data->Violation_ID;
$memo->Points = $data->Points;
$memo->Status = $data->Status;
$memo->Remarks = $data->Remarks;
$memo->Created_By = $data->Created_By;
$memo->Date_Created = $data->Date_Created;
$memo->Modified_By = $data->Modified_By;
$memo->Date_Modified = $data->Date_Modified;
$memo->Memo_Attachment = $data->Memo_Attachment;
 // create the memo 
 if($memo->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Memo was created.")); 
 } 
 // if unable to create the memo, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create memo.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create memo. Data is incomplete.")); } 
?>
