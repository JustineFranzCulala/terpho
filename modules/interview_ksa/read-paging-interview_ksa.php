<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/interview_ksa.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and interview_ksa object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$interview_ksa = new Interview_ksa($db); 
// query interview_ksa 
$stmt = $interview_ksa->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // interview_ksa array 
 $interview_ksa_arr=array(); 
 $interview_ksa_arr["records"]=array(); 
 $interview_ksa_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $interview_ksa=array( 
"Application_ID" => $Application_ID,
"English" => $English,
"Attention" => $Attention,
"Communication" => $Communication,
"Total_Score" => $Total_Score,
"Typing_Test" => $Typing_Test,
"Initial_Inteview_Result" => $Initial_Inteview_Result,
"Initial_Inteview_Remarks" => $Initial_Inteview_Remarks,
"Final_Inteview_Result" => $Final_Inteview_Result,
"Final_Inteview_Remarks" => $Final_Inteview_Remarks,
"Initial_Interview_Date" => $Initial_Interview_Date,
"Assessment_Date" => $Assessment_Date,
"Final_Interview_Date" => $Final_Interview_Date,
"Employee_ID" => $Employee_ID,
 );
 array_push($interview_ksa_arr["records"], $interview_ksa_item); 
 } 
 // include paging 
 $total_rows=$interview_ksa->count(); 
 $page_url="{$home_url}interview_ksa/read-paging-interview_ksa.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $interview_ksa_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($interview_ksa_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user interview_ksa does not exist 
 echo json_encode( 
 array("message" => "No interview ksa found.") 
 ); 
} 
?> 
