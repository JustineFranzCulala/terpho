<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// include database and object files 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/interview_ksa.php'; 
// get database connection 
$database = new Database(); 
$db = $database->getConnection(); 
// prepare interview_ksa object 
$interview_ksa = new Interview_ksa($db); 
// get id of interview_ksa to be edited 
$data = json_decode(file_get_contents("php://input")); 
// set ID property of interview_ksa to be edited 
$interview_ksa->Application_ID = $data->Application_ID; 
// set interview_ksa property values 
$interview_ksa->English = $data->English; 
$interview_ksa->Attention = $data->Attention; 
$interview_ksa->Communication = $data->Communication; 
$interview_ksa->Total_Score = $data->Total_Score; 
$interview_ksa->Typing_Test = $data->Typing_Test; 
$interview_ksa->Initial_Inteview_Result = $data->Initial_Inteview_Result; 
$interview_ksa->Initial_Inteview_Remarks = $data->Initial_Inteview_Remarks; 
$interview_ksa->Final_Inteview_Result = $data->Final_Inteview_Result; 
$interview_ksa->Final_Inteview_Remarks = $data->Final_Inteview_Remarks; 
$interview_ksa->Initial_Interview_Date = $data->Initial_Interview_Date; 
$interview_ksa->Assessment_Date = $data->Assessment_Date; 
$interview_ksa->Final_Interview_Date = $data->Final_Interview_Date; 
$interview_ksa->Employee_ID = $data->Employee_ID; 
// update the interview_ksa 
if($interview_ksa->update()){ 
 // set response code - 200 ok 
 http_response_code(200); 
 // tell the user 
 echo json_encode(array("message" => "Interview ksa was updated.")); 
} 
// if unable to update the interview_ksa, tell the user
else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to update interview ksa.")); 
} 
?> 
