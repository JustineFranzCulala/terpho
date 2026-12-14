<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/overtime.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and overtime object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$overtime = new Overtime($db); 

// query records 
$stmt = $overtime->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // records array 
 $overtime_arr=array(); 
 $overtime_arr["records"]=array(); 
 $overtime_arr["paging"]=array(); 

 // retrieve table contents 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $overtime_item=array( 
 "id" => $id, 
 "Type_Of_OT" => $Type_Of_OT, 
 "Overtime_ID" => $Overtime_ID, 
 "Employee_ID" => $Employee_ID, 
 "Date_Requested" => $Date_Requested, 
 "Log_In_Date" => $Log_In_Date, 
 "Time_In" => $Time_In, 
 "Log_Out_Date" => $Log_Out_Date, 
 "Time_Out" => $Time_Out, 
 "Total_Hours" => $Total_Hours, 
 "Overtime_Pay" => $Overtime_Pay, 
 "Overtime_Status" => $Overtime_Status, 
 "Remarks" => $Remarks, 
 "Attachment" => $Attachment, 
 "Approval_1" => $Approval_1, 
 "Approval_2" => $Approval_2, 
 "Ordinary" => $Ordinary, 
 "Restday" => $Restday, 
 "Special_Holiday" => $Special_Holiday, 
 "Regular_Holiday" => $Regular_Holiday 
 ); 

 array_push($overtime_arr["records"], $overtime_item); 
 } 

 // include paging 
 $total_rows=$overtime->count(); 
 $page_url="{$home_url}overtime/read-paging-overtime.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $overtime_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($overtime_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user no records found 
 echo json_encode(array("message" => "No Overtime records found.")); 
} 
?>