<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ot_hrs.php'; 

// instantiate database and ot_hrs object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$ot_hrs = new Ot_hrs($db); 

// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 

// query ot_hrs 
$stmt = $ot_hrs->search($keywords); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // ot_hrs array 
 $ot_hrs_arr=array(); 
 $ot_hrs_arr["records"]=array(); 
 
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
 
 // set response code - 200 OK 
 http_response_code(200); 
 
 // show ot_hrs data 
 echo json_encode($ot_hrs_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 
 // tell the user no ot_hrs found 
 echo json_encode( 
 array("message" => "No OT hours found.") 
 ); 
} 
?>
