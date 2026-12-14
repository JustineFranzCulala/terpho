<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json'); 

// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/overtime.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare overtime object 
$overtime = new Overtime($db); 

// set ID property of record to read 
$overtime->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read details 
$overtime->readOne(); 

if($overtime->Overtime_ID!=null){ 
 // create array 
 $overtime_arr = array( 
 "id" => $overtime->id, 
 "Type_Of_OT" => $overtime->Type_Of_OT, 
 "Overtime_ID" => $overtime->Overtime_ID, 
 "Employee_ID" => $overtime->Employee_ID, 
 "Date_Requested" => $overtime->Date_Requested, 
 "Log_In_Date" => $overtime->Log_In_Date, 
 "Time_In" => $overtime->Time_In, 
 "Log_Out_Date" => $overtime->Log_Out_Date, 
 "Time_Out" => $overtime->Time_Out, 
 "Total_Hours" => $overtime->Total_Hours, 
 "Overtime_Pay" => $overtime->Overtime_Pay, 
 "Overtime_Status" => $overtime->Overtime_Status, 
 "Remarks" => $overtime->Remarks, 
 "Attachment" => $overtime->Attachment, 
 "Approval_1" => $overtime->Approval_1, 
 "Approval_2" => $overtime->Approval_2, 
 "Ordinary" => $overtime->Ordinary, 
 "Restday" => $overtime->Restday, 
 "Special_Holiday" => $overtime->Special_Holiday, 
 "Regular_Holiday" => $overtime->Regular_Holiday 
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($overtime_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user record does not exist 
 echo json_encode(array("message" => "Overtime record does not exist.")); 
} 
?>