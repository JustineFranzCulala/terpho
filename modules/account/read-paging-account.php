<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/account.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and account object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$account = new Account($db); 
// query accounts 
$stmt = $account->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // account array 
 $account_arr=array(); 
 $account_arr["records"]=array(); 
 $account_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $account_item=array( 
 "id" => $id, 
 "Account_ID" => $Account_ID, 
 "Department_ID" => $Department_ID
 );
 array_push($account_arr["records"], $account_item); 
 } 
 // include paging 
 $total_rows=$account->count(); 
 $page_url="{$home_url}account/read-paging-account.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $account_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($account_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user accounts does not exist 
 echo json_encode( 
 array("message" => "No accounts found.") 
 ); 
} 
?> 
