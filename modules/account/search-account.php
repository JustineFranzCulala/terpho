<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/account.php'; 
// instantiate database and account object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$account = new Account($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query accounts 
$stmt = $account->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // accounts array 
 $account_arr=array(); 
 $account_arr["records"]=array(); 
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
 // set response code - 200 OK 
 http_response_code(200); 
 // show accounts data 
 echo json_encode($account_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No accounts found.") 
 ); 
} 
?> 
