<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/user.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and user object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$user = new User($db); 
// query users 
$stmt = $user->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // user array 
 $user_arr=array(); 
 $user_arr["records"]=array(); 
 $user_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $user_item=array( 
 "id" => $id, 
 "User_ID" => $User_ID, 
 "Last_Name" => $Last_Name, 
 "First_Name" => $First_Name, 
 "Middle_Name" => $Middle_Name, 
 "Gender" => $Gender, 
 "Email_Address" => $Email_Address, 
 "User_Name" => $User_Name, 
  "Type_ID" => $Type_ID, 
 "User_Type_ID" => $User_Type_ID, 
 "PicPath" => $PicPath, 
 "EmpPicture" => $EmpPicture
 );
 array_push($user_arr["records"], $user_item); 
 } 
 // include paging 
 $total_rows=$user->count(); 
 $page_url="{$home_url}user/read-paging-user.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $user_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($user_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user users does not exist 
 echo json_encode( 
 array("message" => "No users found.") 
 ); 
} 
?>