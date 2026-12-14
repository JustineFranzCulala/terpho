<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With");
// get database connection
include_once __DIR__.'/../../config/database.php';
// instantiate start object
include_once __DIR__.'/../../backend/models/tblstart.php';
$database = new Database();
$db = $database->getConnection();
$start = new Start($db);
// get posted data
$data = json_decode(file_get_contents("php://input"));
// make sure data is not empty
if(
 !empty($data->ID) &&
 !empty($data->Status)
){
 // set start property values
 $start->ID = $data->ID;
 $start->Status = $data->Status;
 // create the start
 if($start->create()){
 // set response code - 201 created
 http_response_code(201);
 // tell the user
 echo json_encode(array("message" => "Start record was created."));
 }
 // if unable to create the start, tell the user
 else{
 // set response code - 503 service unavailable
 http_response_code(503);
 // tell the user
 echo json_encode(array("message" => "Unable to create start record."));
 }
}
// tell the user data is incomplete
else{
 // set response code - 400 bad request
 http_response_code(400);
 // tell the user
 echo json_encode(array("message" => "Unable to create start record. Data is incomplete.")); }
?>