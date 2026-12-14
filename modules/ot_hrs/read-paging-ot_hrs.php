<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ot_hrs.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and ot_hrs object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$ot_hrs = new Ot_hrs($db); 

// query ot_hrs 
$stmt = $ot_hrs->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // ot_hrs array 
 $ot_hrs_arr=array(); 
 $ot_hrs_arr["records"]=array(); 
 $ot_hrs_arr["paging"]=array(); 
 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to
 // just $name only 
 extract($row); 
 
 $ot_hrs_item=array( 
 "id" => $id, 
 "num" => $num
 );
 
 array_push($ot_hrs_arr["records"], $ot_hrs_item); 
 } 
 
 // include paging 
 $total_rows=$ot_hrs->count(); 
 $page_url="{$home_url}ot_hrs/read-paging-ot_hrs.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  
 $ot_hrs_arr["paging"]=$paging; 
 
 // set response code - 200 OK 
 http_response_code(200); 
 
 // make it json format 
 echo json_encode($ot_hrs_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 
 // tell the user ot_hrs does not exist 
 http_response_code(404); 
 
 echo json_encode( array("message" => "No OT hours found.") 
 ); 
} 
?>
