<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/memo.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare memo object 
$memo = new Memo($db); 

// set ID property of record to read 
$memo->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of memo to be edited 
$memo->readOne();

if($memo->Memo_ID!=null){ 
 // create array 
 $memo_arr = array( 
 "id" => $id,
"Memo_ID" => $Memo_ID,
"Memo_Date_Issue" => $Memo_Date_Issue,
"Employee_ID" => $Employee_ID,
"Violation_ID" => $Violation_ID,
"Points" => $Points,
"Status" => $Status,
"Remarks" => $Remarks,
"Created_By" => $Created_By,
"Date_Created" => $Date_Created,
"Modified_By" => $Modified_By,
"Date_Modified" => $Date_Modified,
"Memo_Attachment" => $Memo_Attachment
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($memo_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user memo does not exist 
 echo json_encode(array("message" => "Memo does not exist.")); 
} 
?> 
