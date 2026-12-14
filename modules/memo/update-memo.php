<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/memo.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare memo object 
$memo = new Memo($db); 
// get id of memo to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of memo to be edited 
$memo->id = $data->id; 
// set memo property values 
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
// update the memo 
if($memo->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Memo was updated.")); 
} 
// if unable to update the memo, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update memo.")); 
} 
?> 
