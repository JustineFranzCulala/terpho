<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With");
// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/tblstart.php';
// get database connection
$database = new Database();
$db = $database->getConnection();
// prepare start object
$start = new Start($db);
// get data to be edited
$data = json_decode(file_get_contents("php://input"));
// set ID property of start to be edited
$start->ID = $data->ID;
// set start property values
$start->Status = $data->Status;
// update the start
if($start->update()){
 // set response code - 200 ok
 http_response_code(200);
 // tell the user
 echo json_encode(array("message" => "Start record was updated."));
}
// if unable to update the start, tell the user
else{
 // set response code - 503 service unavailable
 http_response_code(503);
 // tell the user
 echo json_encode(array("message" => "Unable to update start record."));
}
?>