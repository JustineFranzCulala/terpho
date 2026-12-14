<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/applicant_comments.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and applicant_comments object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$applicant_comments = new Applicant_comments($db); 
// query applicant_comments 
$stmt = $applicant_comments->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // applicant_comments array 
 $applicant_comments_arr=array(); 
 $applicant_comments_arr["records"]=array(); 
 $applicant_comments_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $applicant_comments=array( 
"id" => $id, 
"Application_ID" => $Application_ID, 
"Comment_ID" => $Comment_ID,
"Application_Stage" => $Application_Stage, 
"Stage_Comment" => $Stage_Comment
 );
 array_push($applicant_comments_arr["records"], $applicant_comments_item); 
 } 
 // include paging 
 $total_rows=$applicant_comments->count(); 
 $page_url="{$home_url}applicant_comments/read-paging-applicant_comments.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $applicant_comments_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($applicant_comments_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user applicant_comments does not exist 
 echo json_encode( 
 array("message" => "No applicant comments found.") 
 ); 
} 
?> 
