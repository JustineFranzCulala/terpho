<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/job_offering.php'; 
// instantiate database and job_offering object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$job_offering = new Job_offering($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query job_offerings 
$stmt = $job_offering->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // job_offerings array 
 $job_offering_arr=array(); 
 $job_offering_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $job_offering_item=array( 
"id" => $id,
"Offer_ID" => $Offer_ID,
"Category_ID" => $Category_ID,
"Offer_Name" => $Offer_Name,
"Offer_Desc" => $Offer_Desc,
"Offer_Qty" => $Offer_Qty,
"Offer_Respon" => $Offer_Respon,
"Offer_Req" => $Offer_Req,
"Status" => $Status,
"Remarks" => $Remarks,
"Created_By" => $Created_By,
"Date_Created" => $Date_Created,
"Modified_By" => $Modified_By,
"Date_Modified" => $Date_Modified
 ); 
 array_push($job_offering_arr["records"], $job_offering_item); 
 } 
 // set response code - 200 OK 
 http_response_code(200); 
 // show job_offerings data 
 echo json_encode($job_offering_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No job offering found.") 
 ); 
} 
?> 
