<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 
// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/memo.php'; 
// utilities 
$utilities = new Utilities(); 
// instantiate database and memo object 
$database = new Database(); 
$db = $database->getConnection(); 
// initialize object 
$memo = new Memo($db); 
// query memos 
$stmt = $memo->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 
// check if more than 0 record found 
if($num>0){ 
 // memo array 
 $memo_arr=array(); 
 $memo_arr["records"]=array(); 
 $memo_arr["paging"]=array(); 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to 
 // just $name only 
 extract($row); 
 $memo=array( 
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
 // include paging 
 $total_rows=$memo->count(); 
 $page_url="{$home_url}memo/read-paging-memo.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  $memo_arr["paging"]=$paging; 
 // set response code - 200 OK 
 http_response_code(200); 
 // make it json format 
 echo json_encode($memo_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 // tell the user memos does not exist 
 echo json_encode( 
 array("message" => "No memo found.") 
 ); 
} 
?> 
