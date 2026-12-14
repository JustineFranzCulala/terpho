<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/user_type.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and user_type object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$user_type = new User_type($db); 
// query user_types 
$stmt = $user_type->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // user_type array 
 $user_type_arr=array(); 
 $user_type_arr["records"]=array(); 
 $user_type_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $user_type_item=array( 
 "id" => $id, 
 "Type_ID" => $Type_ID, 
 "Type_Name" => $Type_Name, 
 "Type_Description" => $Type_Description
 );
 array_push($user_type_arr["records"], $user_type_item); 
 } 
 // include paging 
 $total_rows=$user_type->count(); 
 $page_url="{$home_url}user_type/read-paging-user_type.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $user_type_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($user_type_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user user_types does not exist 
 echo json_encode( 
 array("message" => "No user types found.") 
 ); 
} 
?>