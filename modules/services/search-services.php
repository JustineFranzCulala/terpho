<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/services.php'; 

// instantiate database and services object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$services = new Services($db); 

// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 

// query records 
$stmt = $services->search($keywords); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $services_arr=array(); 
 $services_arr["records"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $services_item=array( 
 "id" => $id, 
 "Services_ID" => $Services_ID, 
 "Services_Title" => $Services_Title, 
 "Services_Date" => $Services_Date, 
 "Services_Related_1" => $Services_Related_1, 
 "Services_Related_2" => $Services_Related_2, 
 "Services_Related_3" => $Services_Related_3, 
 "Services_Related_4" => $Services_Related_4, 
 "Deliver_Title_1" => $Deliver_Title_1, 
 "Deliver_Description_1" => $Deliver_Description_1, 
 "Deliver_Title_2" => $Deliver_Title_2, 
 "Deliver_Description_2" => $Deliver_Description_2, 
 "Deliver_Title_3" => $Deliver_Title_3, 
 "Deliver_Description_3" => $Deliver_Description_3, 
 "Services_Description" => $Services_Description, 
 "Services_Posted" => $Services_Posted, 
 "Services_Icon" => $Services_Icon, 
 "Services_Photo" => $Services_Photo, 
 "Status" => $Status 
 ); 

 array_push($services_arr["records"], $services_item); 
 } 

 // set response code - 200 OK 
 http_response_code(200); 

 // show data 
 echo json_encode($services_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Services records found.")); 
} 
?>