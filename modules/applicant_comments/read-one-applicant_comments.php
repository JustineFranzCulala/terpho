<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/applicant_comments.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare applicant_comments object 
$applicant_comments = new Applicant_comments($db); 

// set ID property of record to read 
$applicant_comments->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of applicant_comments to be edited 
$applicant_comments->readOne();

if($applicant_comments->Application_ID!=null){ 
 // create array 
 $applicant_comments_arr = array( 
"id" =>  $applicant_comments->id,
"Application_ID" => $applicant_comments->Application_ID,
"Comment_ID" => $applicant_comments->Comment_ID,
"Application_Stage" => $applicant_comments->Application_Stage,
"Stage_Comment" => $applicant_comments->Stage_Comment
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($applicant_comments_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user applicant_comments does not exist 
 echo json_encode(array("message" => "Applicant comment does not exist.")); 
} 
?> 
