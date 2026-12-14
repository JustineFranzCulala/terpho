<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/eval_criteria.php'; 
// instantiate database and eval_criteria object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$eval_criteria = new Eval_criteria($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query eval_criterias 
$stmt = $eval_criteria->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // eval_criterias array 
 $eval_criteria_arr=array(); 
 $eval_criteria_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $eval_criteria_item=array( 
"Criteria_ID" => $Criteria_ID, 
 "Criteria_Name" => $Criteria_Name, 
 "Criteria_Description" => $Criteria_Description,  
 "Criteria_Score" => $Criteria_Score
 ); 
 array_push($eval_criteria_arr["records"], $eval_criteria_item); 
 } 
 // set response code - 200 OK 
 http_response_code(200); 
 // show eval_criterias data 
 echo json_encode($eval_criteria_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No eval criteria found.") 
 ); 
} 
?> 
