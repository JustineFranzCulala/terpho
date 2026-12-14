<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/interview_ksa.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare interview_ksa object 
$interview_ksa = new Interview_ksa($db); 

// set ID property of record to read 
$interview_ksa->Employee_ID = isset($_GET['Employee_ID']) ? $_GET['Employee_ID'] : die(); 

// read the details of interview_ksa to be edited 
$interview_ksa->readOne();

if($interview_ksa->Employee_ID!=null){ 
 // create array 
 $interview_ksa = array( 
"Employee_ID" =>  $interview_ksa->Employee_ID,
"Log_In_Day" => $interview_ksa->Log_In_Day,
"Log_In_Date" => $interview_ksa->Log_In_Date,
"Log_In_Time" => $interview_ksa->Log_In_Time,
"Log_Out_Date" => $interview_ksa->Log_Out_Date,
"Log_Out_Time" => $interview_ksa->Log_Out_Time,
"No_Hours_Late" => $interview_ksa->No_Hours_Late,
"No_Hours_UT" => $interview_ksa->No_Hours_UT,
"No_Hours_Work" => $interview_ksa->No_Hours_Work,
"Log_Status" => $interview_ksa->Log_Status,
"Work_Hour" => $interview_ksa->Work_Hour,
"Work_Hour_Remarks" => $interview_ksa->Work_Hour_Remarks,
"In_Remarks" => $interview_ksa->In_Remarks,
"Out_Remarks" => $interview_ksa->Out_Remarks
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($interview_ksa_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user interview_ksa does not exist 
 echo json_encode(array("message" => "Interview ksa does not exist.")); 
} 
?> 
