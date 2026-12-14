<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ot_hrs.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare ot_hrs object 
$ot_hrs = new Ot_hrs($db); 

// set ID property of record to read 
$ot_hrs->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of ot_hrs to be edited 
$ot_hrs->readOne();

if($ot_hrs->num!=null){ 
 // create array 
 $ot_hrs_arr = array( 
"id" =>  $ot_hrs->id,
"num" => $ot_hrs->num
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($ot_hrs_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user ot_hrs does not exist 
 echo json_encode(array("message" => "OT hours does not exist.")); 
} 
?>
