<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/categories.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and categories object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$categories = new Categories($db); 
// query categories 
$stmt = $categories->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // categories array 
 $categories_arr=array(); 
 $categories_arr["records"]=array(); 
 $categories_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $categories=array( 
 "id" => $id, 
 "category" => $category
 );
 array_push($categories_arr["records"], $categories_item); 
 } 
 // include paging 
 $total_rows=$categories->count(); 
 $page_url="{$home_url}categories/read-paging-categories.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $categories_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($categories_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user categories does not exist 
 echo json_encode( 
 array("message" => "No categories found.") 
 ); 
} 
?> 
