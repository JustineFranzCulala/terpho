<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/provinces.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and provinces object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$provinces = new Provinces($db); 

// query records 
$stmt = $provinces->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $provinces_arr=array(); 
 $provinces_arr["records"]=array(); 
 $provinces_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $provinces_item=array( 
 "id" => $id, 
 "Prov_Code" => $Prov_Code, 
 "Prov_Desc" => $Prov_Desc 
 ); 

 array_push($provinces_arr["records"], $provinces_item); 
 } 

 // include paging 
 $total_rows=$provinces->count(); 
 $page_url="{$home_url}provinces/read-paging-provinces.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $provinces_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($provinces_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Provinces records found.")); 
} 
?>