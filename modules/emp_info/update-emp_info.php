<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/emp_info.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare emp_info object 
$emp_info = new Emp_info($db); 
// get id of emp_info to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of emp_info to be edited 
$emp_info->id = $data->id; 
// set emp_info property values 
 $emp_info->Employee_ID = $data->Employee_ID; 
 $emp_info->Last_Name = $data->Last_Name; 
 $emp_info->First_Name = $data->First_Name; 
 $emp_info->Middle_Name = $data->Middle_Name; 
 $emp_info->Gender = $data->Gender; 
 $emp_info->Birthday = $data->Birthday; 
 $emp_info->Civil_Status = $data->Civil_Status; 
 $emp_info->Highest_Educ_Attainment = $data->Highest_Educ_Attainment; 
 $emp_info->Course_Program = $data->Course_Program; 
 $emp_info->School_Attended = $data->School_Attended; 
 $emp_info->Year_Gradudated = $data->Year_Gradudated; 
 $emp_info->Date_Hired = $data->Date_Hired; 
 $emp_info->Position_ID = $data->Position_ID; 
 $emp_info->Department_ID = $data->Department_ID; 
 $emp_info->Monthly_Pay = $data->Monthly_Pay; 
 $emp_info->Hourly_Rate = $data->Hourly_Rate; 
 $emp_info->Company_Email = $data->Company_Email; 
 $emp_info->Employment_Status = $data->Employment_Status; 
 $emp_info->Employee_Type_ID = $data->Employee_Type_ID; 
 $emp_info->Mobile_No = $data->Mobile_No; 
 $emp_info->Paypal_Email = $data->Paypal_Email; 
 $emp_info->Personal_Email = $data->Personal_Email; 
 $emp_info->House_No_Street_Bldg = $data->House_No_Street_Bldg; 
 $emp_info->Barangay_Town = $data->Barangay_Town; 
 $emp_info->City_Municipality = $data->City_Municipality; 
 $emp_info->Province = $data->Province; 
 $emp_info->SSS_No = $data->SSS_No; 
 $emp_info->Pag_Ibig_No = $data->Pag_Ibig_No; 
 $emp_info->PhilHealth_No = $data->PhilHealth_No; 
 $emp_info->Tin_No = $data->Tin_No; 
 $emp_info->Tax_Code = $data->Tax_Code; 
 $emp_info->User_Name = $data->User_Name; 
 $emp_info->Password = $data->Password; 
 $emp_info->In_Case_Last_Name = $data->In_Case_Last_Name; 
 $emp_info->In_Case_First_Name = $data->In_Case_First_Name; 
 $emp_info->In_Case_Middle_Name = $data->In_Case_Middle_Name; 
 $emp_info->In_Case_Relationship = $data->In_Case_Relationship; 
 $emp_info->In_Case_Mobile_No = $data->In_Case_Mobile_No; 
 $emp_info->PicPath = $data->PicPath; 
 $emp_info->EmpPicture = $data->EmpPicture; 
 $emp_info->ResFile = $data->ResFile; 
 $emp_info->Resume = $data->Resume; 
 $emp_info->Employment_Type = $data->Employment_Type; 
// update the emp_info 
if($emp_info->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Emp info was updated.")); 
} 
// if unable to update the emp_info, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update emp info.")); 
} 
?> 
