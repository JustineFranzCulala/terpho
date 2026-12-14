<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_attend.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare emp_attend object 
$emp_attend = new Emp_attend($db); 

// set ID property of record to read 
$emp_attend->Employee_ID = isset($_GET['Employee_ID']) ? $_GET['Employee_ID'] : die(); 

// read the details of emp_attend to be edited 
$emp_attend->readOne();

if($emp_attend->Employee_ID!=null){ 
 // create array 
 $emp_attend = array( 
"Employee_ID" =>  $emp_attend->Employee_ID,
"Log_In_Day" => $emp_attend->Log_In_Day,
"Log_In_Date" => $emp_attend->Log_In_Date,
"Log_In_Time" => $emp_attend->Log_In_Time,
"Log_Out_Date" => $emp_attend->Log_Out_Date,
"Log_Out_Time" => $emp_attend->Log_Out_Time,
"No_Hours_Late" => $emp_attend->No_Hours_Late,
"No_Hours_UT" => $emp_attend->No_Hours_UT,
"No_Hours_Work" => $emp_attend->No_Hours_Work,
"Log_Status" => $emp_attend->Log_Status,
"Work_Hour" => $emp_attend->Work_Hour,
"Work_Hour_Remarks" => $emp_attend->Work_Hour_Remarks,
"In_Remarks" => $emp_attend->In_Remarks,
"Out_Remarks" => $emp_attend->Out_Remarks
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($emp_attend_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user emp_attend does not exist 
 echo json_encode(array("message" => "Emp attend does not exist.")); 
} 
?> 
