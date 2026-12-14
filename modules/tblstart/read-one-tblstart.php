<?php
// required headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Credentials: true");
header('Content-Type: application/json');
 
// include database and object files
include_once __DIR__.'/../../config/database.php';
include_once __DIR__.'/../../backend/models/tblstart.php';

// get database connection
$database = new Database();
$db = $database->getConnection();

// prepare start object
$start = new Start($db);

// set ID property of record to read
$start->ID = isset($_GET['ID']) ? $_GET['ID'] : die();

// read the details of start to be edited
$start->readOne();

if($start->Status!=null){
 // create array
 $start_arr = array(
"ID" => $start->ID,
"Status" => $start->Status
 );

 // set response code - 200 OK
 http_response_code(200);

 // make it json format
 echo json_encode($start_arr);
}

else{
 // set response code - 404 Not found
 http_response_code(404);

 // tell the user start does not exist
 echo json_encode(array("message" => "Start record does not exist."));
}
?>