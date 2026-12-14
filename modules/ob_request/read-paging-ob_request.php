<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/ob_request.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and ob request object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$ob_request = new Ob_request($db); 

// query ob requests 
$stmt = $ob_request->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // ob request array 
 $ob_request_arr=array(); 
 $ob_request_arr["records"]=array(); 
 $ob_request_arr["paging"]=array(); 
 
 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 // extract row 
 // this will make $row['name'] to
 // just $name only 
 extract($row); 
 
 $ob_request_item=array( 
 "id" => $id, 
 "OB_ID" => $OB_ID,
 "Employee_ID" => $Employee_ID,
 "Destination" => $Destination,
 "Purpose" => $Purpose,
 "Contact_Person" => $Contact_Person,
 "Date_From" => $Date_From,
 "Date_To" => $Date_To,
 "Time_From" => $Time_From,
 "Time_To" => $Time_To,
 "No_Of_Days" => $No_Of_Days,
 "No_Of_Hours" => $No_Of_Hours,
 "Approved_1" => $Approved_1,
 "Approved_2" => $Approved_2,
 "Status" => $Status,
 "Remarks" => $Remarks,
 "Created_By" => $Created_By,
 "Date_Created" => $Date_Created,
 "Modified_By" => $Modified_By,
 "Date_Modified" => $Date_Modified
 );
 
 array_push($ob_request_arr["records"], $ob_request_item); 
 } 
 
 // include paging 
 $total_rows=$ob_request->count(); 
 $page_url="{$home_url}ob_request/read-paging-ob_request.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url);  
 $ob_request_arr["paging"]=$paging; 
 
 // set response code - 200 OK 
 http_response_code(200); 
 
 // make it json format 
 echo json_encode($ob_request_arr); 
} 
else{ 
 // set response code - 404 Not found 
 http_response_code(404); 
 
 // tell the user ob requests does not exist 
 echo json_encode( 
 array("message" => "No OB requests found.") 
 ); 
} 
?>
