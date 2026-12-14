<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ben_de_minimis.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and ben_de_minimis object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$ben_de_minimis = new Ben_de_minimis($db); 
// query ben_de_minimis 
$stmt = $ben_de_minimis->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // ben_de_minimis array 
 $ben_de_minimis_arr=array(); 
 $ben_de_minimis_arr["records"]=array(); 
 $ben_de_minimis_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $ben_de_minimis=array( 
"id" => $id, 
 "De_Minimis_ID" => $De_Minimis_ID, 
 "Rice_Subsidy" => $Rice_Subsidy,  
 "Clothing_Allowance" => $Clothing_Allowance, 
 "Laundry_Allowance" => $Laundry_Allowance, 
 "Medical_Allowance" => $Medical_Allowance, 
 "Maximum_Benefits" => $Maximum_Benefits
 );
 array_push($ben_de_minimis_arr["records"], $ben_de_minimis_item); 
 } 
 // include paging 
 $total_rows=$ben_de_minimis->count(); 
 $page_url="{$home_url}ben_de_minimis/read-paging-ben_de_minimis.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $ben_de_minimis_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($ben_de_minimis_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user ben_de_minimis does not exist 
 echo json_encode( 
 array("message" => "No ben de minimis found.") 
 ); 
} 
?> 
