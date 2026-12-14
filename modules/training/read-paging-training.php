<?php 
// required headers 
header("Access-Control-Allow-Origin: *"); 
header("Content-Type: application/json; charset=UTF-8"); 

// include database and object files 
include_once __DIR__.'/../../config/core.php'; 
include_once __DIR__.'/../../backend/shared/utilities.php'; 
include_once __DIR__.'/../../config/database.php'; 
include_once __DIR__.'/../../backend/models/traning.php'; 

// utilities 
$utilities = new Utilities(); 

// instantiate database and training object 
$database = new Database(); 
$db = $database->getConnection(); 

// initialize object 
$training = new Training($db); 

// query trainings 
$stmt = $training->readPaging($from_record_num, $records_per_page); 
$num = $stmt->rowCount(); 

// check if more than 0 record found 
if($num>0){ 
 // training array 
 $training_arr=array(); 
 $training_arr["records"]=array(); 
 $training_arr["paging"]=array(); 

 // retrieve our table contents 
 // fetch() is faster than fetchAll() 
 while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){ 
 extract($row); 

 $training_item=array( 
 "id" => $id, 
 "Training_ID" => $Training_ID, 
 "Training_Name" => $Training_Name, 
 "Training_Desc" => $Training_Desc, 
 "Training_Duration" => $Training_Duration, 
 "Department_ID" => $Department_ID, 
 "Status" => $Status, 
 "Remarks" => $Remarks, 
 "Created_By" => $Created_By, 
 "Date_Created" => $Date_Created, 
 "Modified_By" => $Modified_By, 
 "Date_Modified" => $Date_Modified 
 ); 

 array_push($training_arr["records"], $training_item); 
 } 

 // include paging 
 $total_rows=$training->count(); 
 $page_url="{$home_url}training/read-paging-training.php?"; 
 $paging=$utilities->getPaging($page, $total_rows, $records_per_page, $page_url); 
 $training_arr["paging"]=$paging; 

 // set response code - 200 OK 
 http_response_code(200); 

 // make it json format 
 echo json_encode($training_arr); 
} 

else{ 
 // set response code - 404 Not found 
 http_response_code(404); 

 // tell the user trainings does not exist 
 echo json_encode(array("message" => "No trainings found.")); 
} 
?>