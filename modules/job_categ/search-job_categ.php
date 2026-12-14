<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/job_categ.php'; 
// instantiate database and job_categ object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$job_categ = new Job_categ($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query job_categs 
$stmt = $job_categ->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // job_categs array 
 $job_categ_arr=array(); 
 $job_categ_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $job_categ_item=array( 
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
 // set response code - 200 OK 
 http_response_code(200); 
 // show job_categs data 
 echo json_encode($job_categ_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No job categ found.") 
 ); 
} 
?> 
