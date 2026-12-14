<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
header("Access-Control-Allow-Methods: POST"); 
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers,  Authorization, X-Requested-With"); 
// get database connection 
include_once __DIR__.'/../../config/database.php'; 
// instantiate interview_ksa object 
include_once __DIR__.'/../../backend/models/interview_ksa.php'; 
$database = new Database(); 
$db = $database->getConnection(); 
$interview_ksa = new Interview_ksa($db); 
// get posted data 
$data = json_decode(file_get_contents("php://input")); 
// make sure data is not empty 
if( 
 !empty($data->Application_ID) && 
 !empty($data->English) && 
 !empty($data->Attention) && 
 !empty($data->Communication) && 
 !empty($data->Total_Score) && 
 !empty($data->Typing_Test) && 
 !empty($data->Initial_Inteview_Result) && 
 !empty($data->Initial_Inteview_Remarks) && 
 !empty($data->Final_Inteview_Result) && 
 !empty($data->Final_Inteview_Remarks) && 
 !empty($data->Initial_Interview_Date) && 
 !empty($data->Assessment_Date) && 
 !empty($data->Final_Interview_Date) && 
 !empty($data->Employee_ID)
){ 
 // set interview_ksa property values 
$interview_ksa->Application_ID = $data->Application_ID; 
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

 // create the interview_ksa 
 if($interview_ksa->create()){ 
 // set response code - 201 created 
 http_response_code(201); 
 // tell the user 
 echo json_encode(array("message" => "Interview ksa was created.")); 
 } 
 // if unable to create the interview_ksa, tell the user 
 else{ 
 // set response code - 503 service unavailable 
 http_response_code(503); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create interview ksa.")); 
 } 
} 
// tell the user data is incomplete 
else{
 // set response code - 400 bad request 
 http_response_code(400); 
 // tell the user 
 echo json_encode(array("message" => "Unable to create interview ksa. Data is incomplete.")); } 
?>
