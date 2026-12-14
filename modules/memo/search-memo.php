<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/memo.php'; 
// instantiate database and memo object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$memo = new Memo($db); 
// get keywords 
$keywords=isset($_GET["s"]) ? $_GET["s"] : ""; 
// query memos 
$stmt = $memo->search($keywords); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // memos array 
 $memo_arr=array(); 
 $memo_arr["records"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only
 extract($row); 
 $memo_item=array( 
 "id" => $id,
"Memo_ID" => $Memo_ID,
"Memo_Date_Issue" => $Memo_Date_Issue,
"Employee_ID" => $Employee_ID,
"Violation_ID" => $Violation_ID,
"Points" => $Points,
"Status" => $Status,
"Remarks" => $Remarks,
"Created_By" => $Created_By,
"Date_Created" => $Date_Created,
"Modified_By" => $Modified_By,
"Date_Modified" => $Date_Modified,
"Memo_Attachment" => $Memo_Attachment
 ); 
 array_push($memo_arr["records"], $memo_item); 
 } 
 // set response code - 200 OK 
 http_response_code(200); 
 // show memos data 
 echo json_encode($memo_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user no admnins found 
 echo json_encode( 
 array("message" => "No memo found.") 
 ); 
} 
?> 
