<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: access"); 
header("Access-Control-Allow-Methods: GET"); 
header("Access-Control-Allow-Credentials: true"); 
header('Content-Type: application/json');
 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_info.php'; 

// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 

// prepare emp_info object 
$emp_info = new Emp_info($db); 

// set ID property of record to read 
$emp_info->id = isset($_GET['id']) ? $_GET['id'] : die(); 

// read the details of emp_info to be edited 
$emp_info->readOne();

if($emp_info->Employee_ID!=null){ 
 // create array 
 $emp_info_arr = array( 
"id" => $emp_info->id, 
"Employee_ID" => $emp_info->Employee_ID, 
"Last_Name" => $emp_info->Last_Name, 
"First_Name" => $emp_info->First_Name, 
"Middle_Name" => $emp_info->Middle_Name, 
"Gender" => $emp_info->Gender, 
"Birthday" => $emp_info->Birthday, 
"Civil_Status" => $emp_info->Civil_Status, 
"Highest_Educ_Attainment" => $emp_info->Highest_Educ_Attainment, 
"Course_Program" => $emp_info->Course_Program, 
"School_Attended" => $emp_info->School_Attended, 
"Year_Gradudated" => $emp_info->Year_Gradudated, 
"Date_Hired" => $emp_info->Date_Hired, 
"Position_ID" => $emp_info->Position_ID, 
"Department_ID" => $emp_info->Department_ID, 
"Monthly_Pay" => $emp_info->Monthly_Pay, 
"Hourly_Rate" => $emp_info->Hourly_Rate, 
"Company_Email" => $emp_info->Company_Email, 
"Employment_Status" => $emp_info->Employment_Status, 
"Employee_Type_ID" => $emp_info->Employee_Type_ID, 
"Mobile_No" => $emp_info->Mobile_No, 
"Paypal_Email" => $emp_info->Paypal_Email, 
"Personal_Email" => $emp_info->Personal_Email, 
"House_No_Street_Bldg" => $emp_info->House_No_Street_Bldg, 
"Barangay_Town" => $emp_info->Barangay_Town, 
"City_Municipality" => $emp_info->City_Municipality, 
"Province" => $emp_info->Province, 
"SSS_No" => $emp_info->SSS_No, 
"Pag_Ibig_No" => $emp_info->Pag_Ibig_No, 
"PhilHealth_No" => $emp_info->PhilHealth_No, 
"Tin_No" => $emp_info->Tin_No, 
"Tax_Code" => $emp_info->Tax_Code, 
"User_Name" => $emp_info->User_Name, 
"In_Case_Last_Name" => $emp_info->In_Case_Last_Name, 
"In_Case_First_Name" => $emp_info->In_Case_First_Name, 
"In_Case_Middle_Name" => $emp_info->In_Case_Middle_Name, 
"In_Case_Relationship" => $emp_info->In_Case_Relationship, 
"In_Case_Mobile_No" => $emp_info->In_Case_Mobile_No, 
"PicPath" => $emp_info->PicPath, 
"EmpPicture" => $emp_info->EmpPicture, 
"ResFile" => $emp_info->ResFile, 
"Resume" => $emp_info->Resume, 
"Employment_Type" => $emp_info->Employment_Type
 ); 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($emp_info_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user emp_info does not exist 
 echo json_encode(array("message" => "Emp info does not exist.")); 
} 
?> 
