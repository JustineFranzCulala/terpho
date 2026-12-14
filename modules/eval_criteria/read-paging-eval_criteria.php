<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/eval_criteria.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and eval_criteria object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$eval_criteria = new Eval_criteria($db); 
// query eval_criterias 
$stmt = $eval_criteria->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // eval_criteria array 
 $eval_criteria_arr=array(); 
 $eval_criteria_arr["records"]=array(); 
 $eval_criteria_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $eval_criteria=array( 
"Criteria_ID" => $Criteria_ID, 
 "Criteria_Name" => $Criteria_Name, 
 "Criteria_Description" => $Criteria_Description,  
 "Criteria_Score" => $Criteria_Score
 );
 array_push($eval_criteria_arr["records"], $eval_criteria_item); 
 } 
 // include paging 
 $total_rows=$eval_criteria->count(); 
 $page_url="{$home_url}eval_criteria/read-paging-eval_criteria.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $eval_criteria_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($eval_criteria_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user eval_criterias does not exist 
 echo json_encode( 
 array("message" => "No eval criteria found.") 
 ); 
} 
?> 
