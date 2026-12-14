<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/job_categ.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and job_categ object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$job_categ = new Job_categ($db); 
// query job_categs 
$stmt = $job_categ->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // job_categ array 
 $job_categ_arr=array(); 
 $job_categ_arr["records"]=array(); 
 $job_categ_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $job_categ=array( 
"id" => $id,
"Category_ID" => $Category_ID,
"Job_Name" => $Job_Name,
"Job_Description" => $Job_Description,
"Department_ID" => $Department_ID,
"Status" => $Status,
"Remarks" => $Remarks,
"Created_By" => $Created_By,
"Date_Created" => $Date_Created,
"Modified_By" => $Modified_By,
"Date_Modified" => $Date_Modified
 );
 array_push($job_categ_arr["records"], $job_categ_item); 
 } 
 // include paging 
 $total_rows=$job_categ->count(); 
 $page_url="{$home_url}job_categ/read-paging-job_categ.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $job_categ_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($job_categ_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user job_categs does not exist 
 echo json_encode( 
 array("message" => "No job categ found.") 
 ); 
} 
?> 
