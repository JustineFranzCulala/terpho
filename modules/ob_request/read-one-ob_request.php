<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ob_request.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare ob request object 
$ob_request = new Ob_request($db); 

// set ID property of record to read 
$ob_request->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of ob request to be edited 
$ob_request->readOne();

if($ob_request->OB_ID!=null){ 
 // create array 
 $ob_request_arr = array( 
"id" => $ob_request->id,
"OB_ID" => $ob_request->OB_ID,
"Employee_ID" => $ob_request->Employee_ID,
"Destination" => $ob_request->Destination,
"Purpose" => $ob_request->Purpose,
"Contact_Person" => $ob_request->Contact_Person,
"Date_From" => $ob_request->Date_From,
"Date_To" => $ob_request->Date_To,
"Time_From" => $ob_request->Time_From,
"Time_To" => $ob_request->Time_To,
"No_Of_Days" => $ob_request->No_Of_Days,
"No_Of_Hours" => $ob_request->No_Of_Hours,
"Approved_1" => $ob_request->Approved_1,
"Approved_2" => $ob_request->Approved_2,
"Status" => $ob_request->Status,
"Remarks" => $ob_request->Remarks,
"Created_By" => $ob_request->Created_By,
"Date_Created" => $ob_request->Date_Created,
"Modified_By" => $ob_request->Modified_By,
"Date_Modified" => $ob_request->Date_Modified
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($ob_request_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user ob request does not exist 
 echo json_encode(array("message" => "OB request does not exist.")); 
} 
?>
