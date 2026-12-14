<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/provinces.php'; 

// instantiate database and provinces object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$provinces = new Provinces($db); 

// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 

// query records 
$stmt = $provinces->search($keywords); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $provinces_arr=array(); 
 $provinces_arr["records"]=array(); 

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

 // set response code - 200 OK 
 http_response_code(200); 

 // show data 
 echo json_encode($provinces_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Provinces records found.")); 
} 
?>